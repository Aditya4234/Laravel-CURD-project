<?php

namespace App\Http\Controllers;

use App\Enums\ProjectStatus;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\ActivityLog;
use App\Models\Employee;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProjectController extends Controller
{
    /**
     * Display a listing of the projects.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $status = $request->string('status')->toString();

        $projects = Project::query()
            ->withCount('employees', 'tasks')
            ->when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('projects.index', [
            'projects' => $projects,
            'statuses' => ProjectStatus::cases(),
            'search' => $search,
            'selectedStatus' => $status,
        ]);
    }

    /**
     * Show the form for creating a new project.
     */
    public function create(): View
    {
        Gate::authorize('create', Project::class);

        return view('projects.create', [
            'employees' => Employee::orderBy('name')->get(),
            'statuses' => ProjectStatus::cases(),
        ]);
    }

    /**
     * Store a newly created project in storage.
     */
    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $employeeIds = $validated['employees'] ?? [];
        unset($validated['employees']);

        $validated['user_id'] = $request->user()->id;

        $project = Project::create($validated);
        $project->employees()->sync($employeeIds);

        ActivityLog::record([
            'action' => 'project.created',
            'description' => "Created project \"{$project->name}\"",
            'subject' => $project,
        ]);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project created successfully.');
    }

    /**
     * Display the specified project.
     */
    public function show(Project $project): View
    {
        Gate::authorize('view', $project);

        $project->load([
            'employees.department',
            'tasks' => fn ($query) => $query->with('employee')->orderBy('due_date'),
        ]);

        return view('projects.show', [
            'project' => $project,
        ]);
    }

    /**
     * Show the form for editing the specified project.
     */
    public function edit(Project $project): View
    {
        Gate::authorize('update', $project);

        $project->load('employees');

        return view('projects.edit', [
            'project' => $project,
            'employees' => Employee::orderBy('name')->get(),
            'statuses' => ProjectStatus::cases(),
        ]);
    }

    /**
     * Update the specified project in storage.
     */
    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $validated = $request->validated();
        $employeeIds = $validated['employees'] ?? [];
        unset($validated['employees']);

        $project->update($validated);
        $project->employees()->sync($employeeIds);

        ActivityLog::record([
            'action' => 'project.updated',
            'description' => "Updated project \"{$project->name}\"",
            'subject' => $project,
        ]);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project updated successfully.');
    }

    /**
     * Remove the specified project from storage.
     */
    public function destroy(Project $project): RedirectResponse
    {
        Gate::authorize('delete', $project);

        $name = $project->name;
        $project->delete();

        ActivityLog::record([
            'action' => 'project.deleted',
            'description' => "Deleted project \"{$name}\"",
        ]);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project deleted successfully.');
    }
}
