<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMonthlyNoteRequest;
use App\Http\Requests\Admin\UpdateMonthlyNoteRequest;
use App\Models\MonthlyNote;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MonthlyNoteController extends Controller
{
    public function index(): View
    {
        $notes = MonthlyNote::query()
            ->with('project')
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->get();

        return view('admin.notes.index', [
            'notes' => $notes,
        ]);
    }

    public function create(): View
    {
        return view('admin.notes.create', [
            'projects' => Project::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreMonthlyNoteRequest $request): RedirectResponse
    {
        $data = $request->validated();

        MonthlyNote::query()->updateOrCreate(
            [
                'project_id' => $data['project_id'],
                'year' => $data['year'],
                'month' => $data['month'],
            ],
            [
                'work_summary_text' => $data['work_summary_text'] ?? null,
                'tag_manager_goal_changes_text' => $data['tag_manager_goal_changes_text'] ?? null,
                'indexed_pages_manual' => $data['indexed_pages_manual'] ?? null,
            ],
        );

        return redirect()->route('admin.notes.index')->with('status', 'Monthly note saved.');
    }

    public function edit(MonthlyNote $monthlyNote): View
    {
        return view('admin.notes.edit', [
            'note' => $monthlyNote,
            'projects' => Project::query()->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateMonthlyNoteRequest $request, MonthlyNote $monthlyNote): RedirectResponse
    {
        $data = $request->validated();

        $monthlyNote->update([
            'project_id' => $data['project_id'],
            'year' => $data['year'],
            'month' => $data['month'],
            'work_summary_text' => $data['work_summary_text'] ?? null,
            'tag_manager_goal_changes_text' => $data['tag_manager_goal_changes_text'] ?? null,
            'indexed_pages_manual' => $data['indexed_pages_manual'] ?? null,
        ]);

        return redirect()->route('admin.notes.index')->with('status', 'Monthly note updated.');
    }

    public function destroy(MonthlyNote $monthlyNote): RedirectResponse
    {
        $monthlyNote->delete();

        return redirect()->route('admin.notes.index')->with('status', 'Monthly note deleted.');
    }
}
