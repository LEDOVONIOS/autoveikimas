<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Generate month report</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.reports.store') }}" class="grid grid-cols-1 gap-4 md:grid-cols-4 items-end">
                        @csrf

                        <div class="md:col-span-2">
                            <x-input-label for="project_id" value="Project" />
                            <select id="project_id" name="project_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @foreach ($projects as $p)
                                    <option value="{{ $p->id }}" @selected(old('project_id', $prefill['project_id']) == $p->id)>{{ $p->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('project_id')" />
                        </div>

                        <div>
                            <x-input-label for="year" value="Year" />
                            <x-text-input id="year" name="year" type="number" min="2000" max="2100" class="mt-1 block w-full" :value="old('year', $prefill['year'])" required />
                            <x-input-error class="mt-2" :messages="$errors->get('year')" />
                        </div>

                        <div>
                            <x-input-label for="month" value="Month" />
                            <x-text-input id="month" name="month" type="number" min="1" max="12" class="mt-1 block w-full" :value="old('month', $prefill['month'])" required />
                            <x-input-error class="mt-2" :messages="$errors->get('month')" />
                        </div>

                        <div class="md:col-span-4 flex items-center justify-between">
                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="regenerate" value="1" class="rounded border-gray-300" @checked(old('regenerate', false))>
                                <span class="text-sm text-gray-700">Regenerate (overwrite existing)</span>
                            </label>
                            <x-primary-button>Generate</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="text-lg font-semibold text-gray-900">Recent reports</div>
                    <div class="mt-4 overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr class="text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    <th class="px-3 py-2">Project</th>
                                    <th class="px-3 py-2">Period</th>
                                    <th class="px-3 py-2">Status</th>
                                    <th class="px-3 py-2 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($recentReports as $r)
                                    @php
                                        $badge = match($r->status) {
                                            'READY' => 'bg-green-100 text-green-800',
                                            'PARTIAL' => 'bg-yellow-100 text-yellow-800',
                                            'GENERATING' => 'bg-blue-100 text-blue-800',
                                            'ERROR' => 'bg-red-100 text-red-800',
                                            default => 'bg-gray-100 text-gray-800',
                                        };
                                    @endphp
                                    <tr>
                                        <td class="px-3 py-2 text-sm text-gray-900">{{ $r->project?->name ?? '—' }}</td>
                                        <td class="px-3 py-2 text-sm text-gray-700">{{ $r->year }}-{{ str_pad((string) $r->month, 2, '0', STR_PAD_LEFT) }}</td>
                                        <td class="px-3 py-2 text-sm">
                                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $badge }}">{{ $r->status }}</span>
                                        </td>
                                        <td class="px-3 py-2 text-sm text-right">
                                            @if ($r->project)
                                                <a href="{{ route('projects.reports.show', [$r->project, $r->year, $r->month]) }}" class="text-indigo-600 hover:text-indigo-500">View</a>
                                            @else
                                                <span class="text-gray-400">View</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

