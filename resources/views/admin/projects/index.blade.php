<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Projects</h2>
            <a href="{{ route('admin.projects.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500">
                New project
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
                                    <th class="px-3 py-2">Name</th>
                                    <th class="px-3 py-2">GA4</th>
                                    <th class="px-3 py-2">GSC</th>
                                    <th class="px-3 py-2 text-right">Users</th>
                                    <th class="px-3 py-2 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($projects as $p)
                                    <tr>
                                        <td class="px-3 py-2 text-sm text-gray-900">{{ $p->name }}</td>
                                        <td class="px-3 py-2 text-sm text-gray-700">{{ $p->ga4_property_id ?? '—' }}</td>
                                        <td class="px-3 py-2 text-sm text-gray-700">{{ $p->gsc_site_url ?? '—' }}</td>
                                        <td class="px-3 py-2 text-sm text-gray-700 text-right">{{ $p->users_count }}</td>
                                        <td class="px-3 py-2 text-sm text-right space-x-3">
                                            <a href="{{ route('admin.projects.edit', $p) }}" class="text-indigo-600 hover:text-indigo-500">Edit</a>
                                            <form method="POST" action="{{ route('admin.projects.destroy', $p) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="text-red-600 hover:text-red-500" onclick="return confirm('Delete this project?')">Delete</button>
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

