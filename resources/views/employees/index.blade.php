@extends('layouts.promanage')

@section('title', 'Employees')
@section('heading', 'Employees')
@section('subtitle', 'Manage your workforce')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <form method="GET" action="{{ route('employees.index') }}" class="d-flex flex-wrap gap-2">
            <input
                type="search"
                name="search"
                value="{{ $search }}"
                class="form-control"
                placeholder="Search name, email, designation…"
                style="min-width: 240px;"
            >
            <select name="department_id" class="form-select" style="width: auto;">
                <option value="">All departments</option>
                @foreach ($departments as $department)
                    <option value="{{ $department->id }}" {{ $selectedDepartment === $department->id ? 'selected' : '' }}>
                        {{ $department->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-light border">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
            @if ($search !== '' || $selectedDepartment > 0)
                <a href="{{ route('employees.index') }}" class="btn btn-link text-secondary">Clear</a>
            @endif
        </form>

        @can('create', App\Models\Employee::class)
            <a href="{{ route('employees.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-user-plus me-2"></i>Add Employee
            </a>
        @endcan
    </div>

    <div class="pm-card">
        @if ($employees->isEmpty())
            <div class="pm-empty">
                <i class="fa-solid fa-users-slash"></i>
                No employees found.
                @can('create', App\Models\Employee::class)
                    <div class="mt-3">
                        <a href="{{ route('employees.create') }}" class="btn btn-primary btn-sm">Add the first employee</a>
                    </div>
                @endcan
            </div>
        @else
            <div class="table-responsive">
                <table class="table pm-table mb-0">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Department</th>
                            <th>Designation</th>
                            <th>Phone</th>
                            <th>Joining date</th>
                            <th class="text-end">Salary</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($employees as $employee)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="pm-avatar">
                                            @if ($employee->hasImage())
                                                <img src="{{ $employee->imageUrl() }}" alt="{{ $employee->name }}">
                                            @else
                                                {{ strtoupper(substr($employee->name, 0, 1)) }}
                                            @endif
                                        </span>
                                        <span>
                                            <a href="{{ route('employees.show', $employee) }}" class="fw-semibold text-dark d-block">
                                                {{ $employee->name }}
                                            </a>
                                            <small class="text-secondary">{{ $employee->email }}</small>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge text-bg-light border">{{ $employee->department->name }}</span>
                                </td>
                                <td class="text-secondary">{{ $employee->designation }}</td>
                                <td class="text-secondary">{{ $employee->phone ?? '—' }}</td>
                                <td class="text-secondary">{{ $employee->joining_date->format('d M Y') }}</td>
                                <td class="text-end">₹{{ number_format($employee->salary, 2) }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('employees.show', $employee) }}" class="btn btn-sm btn-light border" title="View">
                                        <i class="fa-regular fa-eye"></i>
                                    </a>
                                    @can('update', $employee)
                                        <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-warning-subtle text-warning-emphasis border" title="Edit">
                                            <i class="fa-regular fa-pen-to-square"></i>
                                        </a>
                                    @endcan
                                    @can('delete', $employee)
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-danger-subtle text-danger-emphasis border"
                                            title="Delete"
                                            data-confirm="Delete employee &quot;{{ $employee->name }}&quot;? This cannot be undone."
                                            data-url="{{ route('employees.destroy', $employee) }}"
                                        >
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pm-card-body border-top">
                {{ $employees->links() }}
            </div>
        @endif
    </div>
@endsection
