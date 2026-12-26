<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Requests\UpdateDepartmentRequest;
use App\Models\ActivityLog;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the departments.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $departments = Department::query()
            ->withCount('employees')
            ->when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('departments.index', [
            'departments' => $departments,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for creating a new department.
     */
    public function create(): View
    {
        Gate::authorize('create', Department::class);

        return view('departments.create');
    }

    /**
     * Store a newly created department in storage.
     */
    public function store(StoreDepartmentRequest $request): RedirectResponse
    {
        $department = Department::create([
            ...$request->validated(),
            'user_id' => $request->user()->id,
        ]);

        ActivityLog::record([
            'action' => 'department.created',
            'description' => "Created department \"{$department->name}\"",
            'subject' => $department,
        ]);

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department created successfully.');
    }

    /**
     * Display the specified department.
     */
    public function show(Department $department): View
    {
        Gate::authorize('view', $department);

        $department->load(['employees' => fn ($query) => $query->orderBy('name')]);

        return view('departments.show', [
            'department' => $department,
        ]);
    }

    /**
     * Show the form for editing the specified department.
     */
    public function edit(Department $department): View
    {
        Gate::authorize('update', $department);

        return view('departments.edit', [
            'department' => $department,
        ]);
    }

    /**
     * Update the specified department in storage.
     */
    public function update(UpdateDepartmentRequest $request, Department $department): RedirectResponse
    {
        $department->update($request->validated());

        ActivityLog::record([
            'action' => 'department.updated',
            'description' => "Updated department \"{$department->name}\"",
            'subject' => $department,
        ]);

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department updated successfully.');
    }

    /**
     * Remove the specified department from storage.
     */
    public function destroy(Department $department): RedirectResponse
    {
        Gate::authorize('delete', $department);

        if ($department->hasEmployees()) {
            return back()->withErrors([
                'department' => "Cannot delete \"{$department->name}\" — it still has {$department->employees()->count()} employee(s). Move them to another department first.",
            ]);
        }

        $name = $department->name;
        $department->delete();

        ActivityLog::record([
            'action' => 'department.deleted',
            'description' => "Deleted department \"{$name}\"",
        ]);

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department deleted successfully.');
    }
}
