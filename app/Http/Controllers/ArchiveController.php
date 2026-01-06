<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArchiveController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $projectsQuery = $user->isAdmin()
            ? Project::query()
            : $user->projects();

        $projects = $projectsQuery
            ->with(['monthlyReports' => fn ($q) => $q->orderByDesc('year')->orderByDesc('month')])
            ->orderBy('name')
            ->get();

        return view('archive.index', [
            'projects' => $projects,
        ]);
    }
}
