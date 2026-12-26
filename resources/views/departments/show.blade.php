@extends('layouts.promanage')

@section('title', $department->name)
@section('heading', 'Departments')
@section('subtitle', 'Department profile')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h4 mb-1">{{ $department->name }}</h1>
            <span class="text-secondary">{{ $department->employees->count() }} employee(s)</span>
        </div>
        <div class="d-flex gap-2">
            @can('update', $department)
                <a href="{{ route('departments.edit', $department) }}" class="btn btn-warning-subtle text-warning-emphasis border">
                    <i class="fa-regular fa-pen-to-square me-2"></i>Edit
                </a>
            @endcan
            <a href="{{ route('departments.index') }}" class="btn btn-light border">Back to list</a>
        </div>
    </div>

    <div class="pm-card mb-4">
        <div class="pm-card-header">About</div>
        <div class="pm-card-body">
            <p class="mb-0 {{ $department->description ? '' : 'text-secondary' }}">
                {{ $department->description ?? 'No description provided.' }}
            </p>
        </div>
    </div>

    <div class="pm-card">
        <div class="pm-card-header">Employees in this department</div>
        @if ($department->employees->isEmpty())
            <div class="pm-empty">
                <i class="fa-solid fa-user-slash"></i>
                No employees in this department yet.
            </div>
        @else
            <div class="table-responsive">
                <table class="table pm-table mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Designation</th>
                            <th>Email</th>
                            <th class="text-end">Salary</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($department->employees as $employee)
                            <tr>
                                <td>
                                    <a href="{{ route('employees.show', $employee) }}" class="fw-semibold text-dark">
                                        {{ $employee->name }}
                                    </a>
                                </td>
                                <td class="text-secondary">{{ $employee->designation }}</td>
                                <td class="text-secondary">{{ $employee->email }}</td>
                                <td class="text-end">₹{{ number_format($employee->salary, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
