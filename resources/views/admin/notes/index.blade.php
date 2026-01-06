<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Monthly notes</h2>
            <a href="{{ route('admin.notes.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500">
                New note
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr class="text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    <th class="px-3 py-2">Project</th>
                                    <th class="px-3 py-2">Period</th>
                                    <th class="px-3 py-2">Indexed pages</th>
                                    <th class="px-3 py-2 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($notes as $n)
                                    <tr>
                                        <td class="px-3 py-2 text-sm text-gray-900">{{ $n->project?->name ?? '—' }}</td>
                                        <td class="px-3 py-2 text-sm text-gray-700">{{ $n->year }}-{{ str_pad((string) $n->month, 2, '0', STR_PAD_LEFT) }}</td>
                                        <td class="px-3 py-2 text-sm text-gray-700">{{ $n->indexed_pages_manual ?? '—' }}</td>
                                        <td class="px-3 py-2 text-sm text-right space-x-3">
                                            <a href="{{ route('admin.notes.edit', $n) }}" class="text-indigo-600 hover:text-indigo-500">Edit</a>
                                            <form method="POST" action="{{ route('admin.notes.destroy', $n) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="text-red-600 hover:text-red-500" onclick="return confirm('Delete this note?')">Delete</button>
                                            </form>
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

