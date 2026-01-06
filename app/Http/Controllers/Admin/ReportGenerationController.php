<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GenerateReportRequest;
use App\Models\MonthlyReport;
use App\Models\Project;
use App\Services\Reports\MonthlyReportGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportGenerationController extends Controller
{
    public function create(Request $request): View
    {
        $projects = Project::query()->orderBy('name')->get();

        $recent = MonthlyReport::query()
            ->with('project')
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->limit(20)
            ->get();

        return view('admin.reports.generate', [
            'projects' => $projects,
            'recentReports' => $recent,
            'prefill' => [
                'project_id' => $request->integer('project_id'),
                'year' => $request->integer('year') ?: (int) now()->format('Y'),
                'month' => $request->integer('month') ?: (int) now()->format('n'),
            ],
        ]);
    }

    public function store(GenerateReportRequest $request, MonthlyReportGenerator $generator): RedirectResponse
    {
        $data = $request->validated();

        /** @var Project $project */
        $project = Project::query()->findOrFail($data['project_id']);

        $report = $generator->generate(
            $project,
            (int) $data['year'],
            (int) $data['month'],
            (bool) ($data['regenerate'] ?? false),
        );

        return redirect()
            ->route('admin.reports.create', [
                'project_id' => $project->id,
                'year' => $report->year,
                'month' => $report->month,
            ])
            ->with('status', "Report {$report->year}-".str_pad((string) $report->month, 2, '0', STR_PAD_LEFT)." generated with status: {$report->status}.");
    }
}
