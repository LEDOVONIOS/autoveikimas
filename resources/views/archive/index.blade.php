<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Report Archive
            </h2>
            @can('admin')
                <a href="{{ route('admin.reports.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500">
                    Generate month report
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="space-y-6">
                @forelse ($projects as $project)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="text-lg font-semibold text-gray-900">{{ $project->name }}</div>
                                    <div class="text-sm text-gray-500">
                                        GA4: {{ $project->ga4_property_id ?? '—' }} ·
                                        GSC: {{ $project->gsc_site_url ?? '—' }}
                                    </div>
                                </div>
                                @can('admin')
                                    <a href="{{ route('admin.projects.edit', $project) }}" class="text-sm text-indigo-600 hover:text-indigo-500">Edit</a>
                                @endcan
                            </div>

                            <div class="mt-4">
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead>
                                            <tr class="text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                                <th class="px-3 py-2">Period</th>
                                                <th class="px-3 py-2">Status</th>
                                                <th class="px-3 py-2">Generated</th>
                                                <th class="px-3 py-2 text-right">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100">
                                            @forelse ($project->monthlyReports as $report)
                                                @php
                                                    $badge = match($report->status) {
                                                        'READY' => 'bg-green-100 text-green-800',
                                                        'PARTIAL' => 'bg-yellow-100 text-yellow-800',
                                                        'GENERATING' => 'bg-blue-100 text-blue-800',
                                                        'ERROR' => 'bg-red-100 text-red-800',
                                                        default => 'bg-gray-100 text-gray-800',
                                                    };
                                                @endphp
                                                <tr>
                                                    <td class="px-3 py-2 text-sm text-gray-900">
                                                        {{ $report->year }}-{{ str_pad((string) $report->month, 2, '0', STR_PAD_LEFT) }}
                                                        <span class="text-gray-500">({{ $report->period_start }} → {{ $report->period_end }})</span>
                                                    </td>
                                                    <td class="px-3 py-2 text-sm">
                                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $badge }}">
                                                            {{ $report->status }}
                                                        </span>
                                                    </td>
                                                    <td class="px-3 py-2 text-sm text-gray-500">
                                                        {{ $report->generated_at?->format('Y-m-d H:i') ?? '—' }}
                                                    </td>
                                                    <td class="px-3 py-2 text-sm text-right">
                                                        @if (in_array($report->status, ['READY', 'PARTIAL', 'GENERATING'], true))
                                                            <a href="{{ route('projects.reports.show', [$project, $report->year, $report->month]) }}"
                                                               class="text-indigo-600 hover:text-indigo-500">
                                                                View
                                                            </a>
                                                        @else
                                                            <span class="text-gray-400">View</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="px-3 py-6 text-sm text-gray-500">
                                                        No reports yet.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-600">
                            No projects assigned yet.
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>

