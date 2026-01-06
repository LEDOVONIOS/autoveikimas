<x-app-layout>
    <x-slot name="header">
        <div class="flex items-start justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $project->name }} — {{ $report->year }}-{{ str_pad((string) $report->month, 2, '0', STR_PAD_LEFT) }}
                </h2>
                <div class="mt-1 text-sm text-gray-500">
                    {{ $report->period_start }} → {{ $report->period_end }}
                </div>
            </div>
            <div class="text-right">
                @php
                    $badge = match($report->status) {
                        'READY' => 'bg-green-100 text-green-800',
                        'PARTIAL' => 'bg-yellow-100 text-yellow-800',
                        'GENERATING' => 'bg-blue-100 text-blue-800',
                        'ERROR' => 'bg-red-100 text-red-800',
                        default => 'bg-gray-100 text-gray-800',
                    };
                @endphp
                <div class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $badge }}">
                    {{ $report->status }}
                </div>
                @can('admin')
                    <div class="mt-2">
                        <form method="POST" action="{{ route('admin.reports.store') }}">
                            @csrf
                            <input type="hidden" name="project_id" value="{{ $project->id }}">
                            <input type="hidden" name="year" value="{{ $report->year }}">
                            <input type="hidden" name="month" value="{{ $report->month }}">
                            <input type="hidden" name="regenerate" value="1">
                            <button type="submit" class="text-sm text-indigo-600 hover:text-indigo-500">
                                Regenerate
                            </button>
                        </form>
                    </div>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if ($report->status === 'GENERATING')
                <div class="rounded-md bg-blue-50 p-4 text-sm text-blue-800">
                    This report is currently generating. Refresh in a few seconds.
                </div>
            @endif

            @if ($report->status === 'ERROR')
                <div class="rounded-md bg-red-50 p-4 text-sm text-red-800">
                    Report generation failed.
                    @if (!empty($report->error_json['message']))
                        <div class="mt-2 font-mono text-xs">{{ $report->error_json['message'] }}</div>
                    @endif
                </div>
            @endif

            @if ($report->status === 'PARTIAL' && !empty($report->data_json['errors']))
                <div class="rounded-md bg-yellow-50 p-4 text-sm text-yellow-900">
                    Some connectors failed. Report is partial:
                    <ul class="mt-2 list-disc pl-5 space-y-1">
                        @foreach (($report->data_json['errors'] ?? []) as $connector => $message)
                            <li><span class="font-medium">{{ $connector }}</span>: {{ $message }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($note)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-lg font-semibold text-gray-900">Monthly Notes</div>
                        <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-3">
                            <div class="md:col-span-2">
                                <div class="text-sm font-semibold text-gray-700">Work summary</div>
                                <div class="mt-1 text-sm text-gray-700 whitespace-pre-line">{{ $note->work_summary_text ?: '—' }}</div>
                            </div>
                            <div>
                                <div class="text-sm font-semibold text-gray-700">Indexed pages (manual)</div>
                                <div class="mt-1 text-sm text-gray-700">{{ $note->indexed_pages_manual ?? '—' }}</div>
                            </div>
                            <div class="md:col-span-3">
                                <div class="text-sm font-semibold text-gray-700">Tag Manager goal changes</div>
                                <div class="mt-1 text-sm text-gray-700 whitespace-pre-line">{{ $note->tag_manager_goal_changes_text ?: '—' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @php
                $data = $report->data_json ?? [];
                $visitors = $data['visitorsOverview'] ?? [];
                $channels = $data['channelsBreakdown'] ?? [];
                $behavior = $data['behavior'] ?? [];
                $goals = $data['goals'] ?? [];
                $seo = $data['seo'] ?? [];
                $keywordCom = $data['keywordCom'] ?? [];
                $demographics = $data['demographics'] ?? [];
                $sales = $data['sales'] ?? [];
            @endphp

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div class="text-lg font-semibold text-gray-900">Visitors overview</div>
                        <div class="text-sm text-gray-500">Mock data</div>
                    </div>

                    <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-5">
                        <div class="md:col-span-2">
                            <div class="grid grid-cols-2 gap-3">
                                @foreach (['users' => 'Users', 'sessions' => 'Sessions', 'pageviews' => 'Pageviews', 'bounceRatePct' => 'Bounce %'] as $k => $label)
                                    <div class="rounded-md border border-gray-100 p-3">
                                        <div class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ $label }}</div>
                                        <div class="mt-1 text-lg font-semibold text-gray-900">
                                            {{ data_get($visitors, "thisMonth.$k") ?? '—' }}
                                        </div>
                                        <div class="mt-1 text-xs text-gray-500">
                                            YoY: {{ data_get($visitors, "changePct.$k") !== null ? (data_get($visitors, "changePct.$k").'%') : '—' }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="md:col-span-3">
                            <div class="h-64">
                                <canvas id="dailyUsersChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="text-lg font-semibold text-gray-900">Channels breakdown</div>
                    <div class="mt-4 grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div class="rounded-md border border-gray-100 p-4">
                            <div class="text-sm font-semibold text-gray-700">Donut (placeholder)</div>
                            <div class="mt-2 text-sm text-gray-500">
                                Chart.js donut can be plugged in later. For Phase 1 we show a table below.
                            </div>
                        </div>
                        <div>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead>
                                        <tr class="text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                            <th class="px-3 py-2">Channel</th>
                                            <th class="px-3 py-2 text-right">Sessions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @forelse (data_get($channels, 'breakdowns.channels', []) as $row)
                                            <tr>
                                                <td class="px-3 py-2 text-sm text-gray-900">{{ $row['channel'] ?? '—' }}</td>
                                                <td class="px-3 py-2 text-sm text-gray-900 text-right">{{ $row['sessions'] ?? '—' }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="2" class="px-3 py-4 text-sm text-gray-500">No channel data.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="text-lg font-semibold text-gray-900">Behavior</div>
                    <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-3">
                        <div class="rounded-md border border-gray-100 p-4">
                            <div class="text-xs font-semibold uppercase tracking-wide text-gray-500">Pages / session</div>
                            <div class="mt-1 text-xl font-semibold text-gray-900">{{ data_get($behavior, 'thisMonth.pagesPerSession') ?? '—' }}</div>
                        </div>
                        <div class="rounded-md border border-gray-100 p-4">
                            <div class="text-xs font-semibold uppercase tracking-wide text-gray-500">Avg time on page (sec)</div>
                            <div class="mt-1 text-xl font-semibold text-gray-900">{{ data_get($behavior, 'thisMonth.avgTimeOnPageSec') ?? '—' }}</div>
                        </div>
                        <div class="rounded-md border border-gray-100 p-4">
                            <div class="text-xs font-semibold uppercase tracking-wide text-gray-500">YoY pages/session</div>
                            <div class="mt-1 text-xl font-semibold text-gray-900">
                                {{ data_get($behavior, 'changePct.pagesPerSession') !== null ? (data_get($behavior, 'changePct.pagesPerSession').'%') : '—' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if ($project->show_sales_section)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-lg font-semibold text-gray-900">Sales (Ads)</div>
                        <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-5">
                            @foreach (['adSpend' => 'Spend', 'adClicks' => 'Clicks', 'adConversions' => 'Conversions', 'adRevenue' => 'Revenue', 'adRoas' => 'ROAS'] as $k => $label)
                                <div class="rounded-md border border-gray-100 p-3">
                                    <div class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ $label }}</div>
                                    <div class="mt-1 text-lg font-semibold text-gray-900">{{ data_get($sales, "thisMonth.$k") ?? '—' }}</div>
                                    <div class="mt-1 text-xs text-gray-500">
                                        YoY: {{ data_get($sales, "changePct.$k") !== null ? (data_get($sales, "changePct.$k").'%') : '—' }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="text-lg font-semibold text-gray-900">Goals</div>
                    <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-3">
                        <div class="rounded-md border border-gray-100 p-4">
                            <div class="text-xs font-semibold uppercase tracking-wide text-gray-500">Conversions</div>
                            <div class="mt-1 text-xl font-semibold text-gray-900">{{ data_get($goals, 'thisMonth.conversions') ?? '—' }}</div>
                        </div>
                        <div class="rounded-md border border-gray-100 p-4">
                            <div class="text-xs font-semibold uppercase tracking-wide text-gray-500">Conversion rate %</div>
                            <div class="mt-1 text-xl font-semibold text-gray-900">{{ data_get($goals, 'thisMonth.conversionRatePct') ?? '—' }}</div>
                        </div>
                        <div class="rounded-md border border-gray-100 p-4">
                            <div class="text-xs font-semibold uppercase tracking-wide text-gray-500">YoY conversions</div>
                            <div class="mt-1 text-xl font-semibold text-gray-900">
                                {{ data_get($goals, 'changePct.conversions') !== null ? (data_get($goals, 'changePct.conversions').'%') : '—' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="text-lg font-semibold text-gray-900">SEO (Search Console)</div>
                    <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-4">
                        @foreach (['clicks' => 'Clicks', 'impressions' => 'Impressions', 'ctrPct' => 'CTR %', 'positionAvg' => 'Avg position'] as $k => $label)
                            <div class="rounded-md border border-gray-100 p-3">
                                <div class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ $label }}</div>
                                <div class="mt-1 text-lg font-semibold text-gray-900">{{ data_get($seo, "thisMonth.$k") ?? '—' }}</div>
                                <div class="mt-1 text-xs text-gray-500">
                                    YoY: {{ data_get($seo, "changePct.$k") !== null ? (data_get($seo, "changePct.$k").'%') : '—' }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            @if ($project->enable_keyword_com)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-lg font-semibold text-gray-900">Keyword.com</div>
                        <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-5">
                            @foreach (['trackedKeywords' => 'Tracked', 'top3' => 'Top 3', 'top10' => 'Top 10', 'top20' => 'Top 20', 'avgPosition' => 'Avg pos'] as $k => $label)
                                <div class="rounded-md border border-gray-100 p-3">
                                    <div class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ $label }}</div>
                                    <div class="mt-1 text-lg font-semibold text-gray-900">{{ data_get($keywordCom, "thisMonth.$k") ?? '—' }}</div>
                                    <div class="mt-1 text-xs text-gray-500">
                                        YoY: {{ data_get($keywordCom, "changePct.$k") !== null ? (data_get($keywordCom, "changePct.$k").'%') : '—' }}
                                    </div>
                                </div>
                            @endforeach

                            <div class="md:col-span-5">
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead>
                                            <tr class="text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                                <th class="px-3 py-2">Keyword</th>
                                                <th class="px-3 py-2 text-right">Pos</th>
                                                <th class="px-3 py-2 text-right">Last year</th>
                                                <th class="px-3 py-2 text-right">Volume</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100">
                                            @forelse (data_get($keywordCom, 'breakdowns.keywords', []) as $row)
                                                <tr>
                                                    <td class="px-3 py-2 text-sm text-gray-900">{{ $row['keyword'] ?? '—' }}</td>
                                                    <td class="px-3 py-2 text-sm text-gray-900 text-right">{{ $row['position'] ?? '—' }}</td>
                                                    <td class="px-3 py-2 text-sm text-gray-900 text-right">{{ $row['positionLastYear'] ?? '—' }}</td>
                                                    <td class="px-3 py-2 text-sm text-gray-900 text-right">{{ $row['searchVolume'] ?? '—' }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="px-3 py-4 text-sm text-gray-500">No keyword data.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="text-lg font-semibold text-gray-900">Demographics</div>
                    <div class="mt-2 text-sm text-gray-500">Countries breakdown (table placeholder)</div>
                    <div class="mt-4 overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr class="text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    <th class="px-3 py-2">Country</th>
                                    <th class="px-3 py-2 text-right">Users</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse (data_get($demographics, 'breakdowns.countries', []) as $row)
                                    <tr>
                                        <td class="px-3 py-2 text-sm text-gray-900">{{ $row['country'] ?? '—' }}</td>
                                        <td class="px-3 py-2 text-sm text-gray-900 text-right">{{ $row['users'] ?? '—' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="px-3 py-4 text-sm text-gray-500">No demographics data.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @php
        $dailyUsers = data_get($visitors, 'breakdowns.dailyUsers', []);
        $labels = array_map(fn($r) => $r['date'] ?? null, $dailyUsers);
        $values = array_map(fn($r) => $r['value'] ?? null, $dailyUsers);
    @endphp

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const ctx = document.getElementById('dailyUsersChart');
            if (!ctx) return;

            const labels = @json($labels);
            const values = @json($values);

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        label: 'Daily users',
                        data: values,
                        borderColor: 'rgb(79, 70, 229)',
                        backgroundColor: 'rgba(79, 70, 229, 0.12)',
                        tension: 0.25,
                        fill: true,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: { display: false },
                        y: { beginAtZero: true }
                    }
                }
            });
        });
    </script>
</x-app-layout>

