<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Assignments</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="GET" action="{{ route('admin.assignments.edit') }}" class="flex items-end gap-3">
                        <div class="flex-1">
                            <x-input-label for="user_id" value="Select user" />
                            <select id="user_id" name="user_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @foreach ($users as $u)
                                    <option value="{{ $u->id }}" @selected(($selectedUser?->id) === $u->id)>{{ $u->name }} ({{ $u->email }})</option>
                                @endforeach
                            </select>
                        </div>
                        <x-primary-button>Load</x-primary-button>
                    </form>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if (! $selectedUser)
                        <div class="text-sm text-gray-600">No user selected.</div>
                    @else
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-lg font-semibold text-gray-900">Assign projects</div>
                                <div class="text-sm text-gray-500">
                                    {{ $selectedUser->name }} · {{ $selectedUser->email }} · Role: {{ $selectedUser->role }}
                                </div>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('admin.assignments.update') }}" class="mt-4 space-y-4">
                            @csrf
                            <input type="hidden" name="user_id" value="{{ $selectedUser->id }}">

                            <x-input-error class="mt-2" :messages="$errors->get('user_id')" />
                            <x-input-error class="mt-2" :messages="$errors->get('project_ids')" />

                            <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                                @php
                                    $assigned = $selectedUser->projects->pluck('id')->all();
                                @endphp
                                @foreach ($projects as $p)
                                    <label class="flex items-center gap-2 rounded-md border border-gray-100 p-3">
                                        <input type="checkbox" name="project_ids[]" value="{{ $p->id }}" class="rounded border-gray-300"
                                               @checked(in_array($p->id, old('project_ids', $assigned), true))>
                                        <span class="text-sm text-gray-700">{{ $p->name }}</span>
                                    </label>
                                @endforeach
                            </div>

                            <div class="flex items-center justify-end">
                                <x-primary-button>Save assignments</x-primary-button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

