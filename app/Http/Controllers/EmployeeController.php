<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the employees.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $departmentId = $request->integer('department_id');

        $employees = Employee::query()
            ->with('department')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('designation', 'like', "%{$search}%");
            })
            ->when($departmentId > 0, fn ($query) => $query->where('department_id', $departmentId))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('employees.index', [
            'employees' => $employees,
            'departments' => Department::orderBy('name')->get(),
            'search' => $search,
            'selectedDepartment' => $departmentId,
        ]);
    }

    /**
     * Show the form for creating a new employee.
     */
    public function create(): View
    {
        Gate::authorize('create', Employee::class);

        return view('employees.create', [
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created employee in storage.
     */
    public function store(StoreEmployeeRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['user_id'] = $request->user()->id;

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('employees', 'public');
        }

        $employee = Employee::create($validated);

        ActivityLog::record([
            'action' => 'employee.created',
            'description' => "Created employee \"{$employee->name}\" ({$employee->designation})",
            'subject' => $employee,
        ]);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee created successfully.');
    }

    /**
     * Display the specified employee.
     */
    public function show(Employee $employee): View
    {
        Gate::authorize('view', $employee);

        $employee->load(['department', 'tasks.project', 'projects']);

        return view('employees.show', [
            'employee' => $employee,
        ]);
    }

    /**
     * Show the form for editing the specified employee.
     */
    public function edit(Employee $employee): View
    {
        Gate::authorize('update', $employee);

        return view('employees.edit', [
            'employee' => $employee,
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified employee in storage.
     */
    public function update(UpdateEmployeeRequest $request, Employee $employee): RedirectResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $employee->deleteImage();
            $validated['image'] = $request->file('image')->store('employees', 'public');
        } elseif ($request->boolean('remove_image')) {
            $employee->deleteImage();
            $validated['image'] = null;
        }

        $employee->update($validated);

        ActivityLog::record([
            'action' => 'employee.updated',
            'description' => "Updated employee \"{$employee->name}\"",
            'subject' => $employee,
        ]);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee updated successfully.');
    }

    /**
     * Remove the specified employee from storage.
     */
    public function destroy(Employee $employee): RedirectResponse
    {
        Gate::authorize('delete', $employee);

        $name = $employee->name;

        $employee->deleteImage();
        $employee->delete();

        ActivityLog::record([
            'action' => 'employee.deleted',
            'description' => "Deleted employee \"{$name}\"",
        ]);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee deleted successfully.');
    }
}
