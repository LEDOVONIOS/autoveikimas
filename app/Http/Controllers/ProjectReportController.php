<?php

namespace App\Http\Controllers;

use App\Models\MonthlyNote;
use App\Models\MonthlyReport;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectReportController extends Controller
{
    public function show(Request $request, Project $project, int $year, int $month): View
    {
        $this->authorize('view', $project);

        $report = MonthlyReport::query()
            ->where('project_id', $project->id)
            ->where('year', $year)
            ->where('month', $month)
            ->firstOrFail();

        $note = MonthlyNote::query()
            ->where('project_id', $project->id)
            ->where('year', $year)
            ->where('month', $month)
            ->first();

        return view('reports.show', [
            'project' => $project,
            'report' => $report,
            'note' => $note,
        ]);
    }
}
