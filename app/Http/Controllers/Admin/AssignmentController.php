<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAssignmentRequest;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssignmentController extends Controller
{
    public function edit(Request $request): View
    {
        $users = User::query()->orderBy('name')->get();
        $projects = Project::query()->orderBy('name')->get();

        $selectedUserId = $request->integer('user_id') ?: $users->first()?->id;
        $selectedUser = $selectedUserId ? User::query()->with('projects')->find($selectedUserId) : null;

        return view('admin.assignments.edit', [
            'users' => $users,
            'projects' => $projects,
            'selectedUser' => $selectedUser,
        ]);
    }

    public function update(StoreAssignmentRequest $request): RedirectResponse
    {
        $data = $request->validated();

        /** @var User $user */
        $user = User::query()->findOrFail($data['user_id']);
        $projectIds = $data['project_ids'] ?? [];

        $user->projects()->sync($projectIds);

        return redirect()
            ->route('admin.assignments.edit', ['user_id' => $user->id])
            ->with('status', 'Assignments updated.');
    }
}
