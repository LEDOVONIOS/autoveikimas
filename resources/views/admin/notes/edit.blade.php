<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit monthly note</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.notes.update', $note) }}" class="space-y-4">
                        @csrf

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                            <div class="md:col-span-2">
                                <x-input-label for="project_id" value="Project" />
                                <select id="project_id" name="project_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    @foreach ($projects as $p)
                                        <option value="{{ $p->id }}" @selected(old('project_id', $note->project_id) == $p->id)>{{ $p->name }}</option>
                                    @endforeach
                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('project_id')" />
                            </div>
                            <div>
                                <x-input-label for="year" value="Year" />
                                <x-text-input id="year" name="year" type="number" min="2000" max="2100" class="mt-1 block w-full" :value="old('year', $note->year)" required />
                                <x-input-error class="mt-2" :messages="$errors->get('year')" />
                            </div>
                            <div>
                                <x-input-label for="month" value="Month" />
                                <x-text-input id="month" name="month" type="number" min="1" max="12" class="mt-1 block w-full" :value="old('month', $note->month)" required />
                                <x-input-error class="mt-2" :messages="$errors->get('month')" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="work_summary_text" value="Work summary" />
                            <textarea id="work_summary_text" name="work_summary_text" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('work_summary_text', $note->work_summary_text) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('work_summary_text')" />
                        </div>

                        <div>
                            <x-input-label for="tag_manager_goal_changes_text" value="Tag Manager goal changes" />
                            <textarea id="tag_manager_goal_changes_text" name="tag_manager_goal_changes_text" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('tag_manager_goal_changes_text', $note->tag_manager_goal_changes_text) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('tag_manager_goal_changes_text')" />
                        </div>

                        <div>
                            <x-input-label for="indexed_pages_manual" value="Indexed pages (manual)" />
                            <x-text-input id="indexed_pages_manual" name="indexed_pages_manual" type="number" min="0" class="mt-1 block w-full" :value="old('indexed_pages_manual', $note->indexed_pages_manual)" />
                            <x-input-error class="mt-2" :messages="$errors->get('indexed_pages_manual')" />
                        </div>

                        <div class="flex items-center justify-between">
                            <a href="{{ route('admin.notes.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Back</a>
                            <x-primary-button>Save</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

