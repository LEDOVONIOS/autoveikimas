<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProjectRequest;
use App\Http\Requests\Admin\UpdateProjectRequest;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        $projects = Project::query()
            ->withCount('users')
            ->orderBy('name')
            ->get();

        return view('admin.projects.index', [
            'projects' => $projects,
        ]);
    }

    public function create(): View
    {
        return view('admin.projects.create');
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Project::create([
            'name' => $data['name'],
            'ga4_property_id' => $data['ga4_property_id'] ?? null,
            'gsc_site_url' => $data['gsc_site_url'] ?? null,
            'google_ads_customer_id' => $data['google_ads_customer_id'] ?? null,
            'keyword_com_report_url' => $data['keyword_com_report_url'] ?? null,
            'show_sales_section' => (bool) ($data['show_sales_section'] ?? false),
            'enable_google_ads' => (bool) ($data['enable_google_ads'] ?? false),
            'enable_keyword_com' => (bool) ($data['enable_keyword_com'] ?? false),
        ]);

        return redirect()->route('admin.projects.index')->with('status', 'Project created.');
    }

    public function edit(Project $project): View
    {
        return view('admin.projects.edit', [
            'project' => $project,
        ]);
    }

    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $data = $request->validated();

        $project->update([
            'name' => $data['name'],
            'ga4_property_id' => $data['ga4_property_id'] ?? null,
            'gsc_site_url' => $data['gsc_site_url'] ?? null,
            'google_ads_customer_id' => $data['google_ads_customer_id'] ?? null,
            'keyword_com_report_url' => $data['keyword_com_report_url'] ?? null,
            'show_sales_section' => (bool) ($data['show_sales_section'] ?? false),
            'enable_google_ads' => (bool) ($data['enable_google_ads'] ?? false),
            'enable_keyword_com' => (bool) ($data['enable_keyword_com'] ?? false),
        ]);

        return redirect()->route('admin.projects.index')->with('status', 'Project updated.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->users()->detach();
        $project->delete();

        return redirect()->route('admin.projects.index')->with('status', 'Project deleted.');
    }
}
