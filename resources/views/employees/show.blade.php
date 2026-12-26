@extends('layouts.promanage')

@section('title', $employee->name)
@section('heading', 'Employees')
@section('subtitle', 'Employee profile')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <h1 class="h4 mb-0">Employee Profile</h1>
        <div class="d-flex gap-2">
            @can('update', $employee)
                <a href="{{ route('employees.edit', $employee) }}" class="btn btn-warning-subtle text-warning-emphasis border">
                    <i class="fa-regular fa-pen-to-square me-2"></i>Edit
                </a>
            @endcan
            <a href="{{ route('employees.index') }}" class="btn btn-light border">Back to list</a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-4">
            <div class="pm-card">
                <div class="pm-card-body text-center">
                    <span class="pm-avatar mx-auto mb-3" style="width:96px;height:96px;font-size:2rem;">
                        @if ($employee->hasImage())
                            <img src="{{ $employee->imageUrl() }}" alt="{{ $employee->name }}">
                        @else
                            {{ strtoupper(substr($employee->name, 0, 1)) }}
                        @endif
                    </span>
                    <h2 class="h5 mb-1">{{ $employee->name }}</h2>
                    <p class="text-secondary mb-2">{{ $employee->designation }}</p>
                    <span class="badge text-bg-light border">{{ $employee->department->name }}</span>

                    <hr>

                    <div class="text-start small">
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span class="text-secondary">Email</span>
                            <span class="fw-medium text-truncate ms-2">{{ $employee->email }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span class="text-secondary">Phone</span>
                            <span class="fw-medium">{{ $employee->phone ?? '—' }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span class="text-secondary">Salary</span>
                            <span class="fw-medium">₹{{ number_format($employee->salary, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-1">
                            <span class="text-secondary">Joined</span>
                            <span class="fw-medium">{{ $employee->joining_date->format('d M Y') }}</span>
                        </div>
                    </div>

                    <div class="text-start small mt-3">
                        <span class="text-secondary d-block mb-1">Address</span>
                        <span>{{ $employee->address ?? 'No address on file.' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="pm-card mb-3">
                <div class="pm-card-header">Assigned projects ({{ $employee->projects->count() }})</div>
                @if ($employee->projects->isEmpty())
                    <div class="pm-empty py-4">
                        <i class="fa-regular fa-folder"></i>
                        Not assigned to any project yet.
                    </div>
                @else
                    <div class="pm-card-body d-flex flex-wrap gap-2">
                        @foreach ($employee->projects as $project)
                            <a href="{{ route('projects.show', $project) }}" class="badge text-bg-light border text-decoration-none p-2">
                                {{ $project->name }}
                                <span class="badge {{ $project->status->badgeClass() }} ms-1">{{ $project->status->label() }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="pm-card">
                <div class="pm-card-header">Assigned tasks ({{ $employee->tasks->count() }})</div>
                @if ($employee->tasks->isEmpty())
                    <div class="pm-empty py-4">
                        <i class="fa-regular fa-square-check"></i>
                        No tasks assigned yet.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table pm-table mb-0">
                            <thead>
                                <tr>
                                    <th>Task</th>
                                    <th>Project</th>
                                    <th>Status</th>
                                    <th>Priority</th>
                                    <th>Due</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($employee->tasks as $task)
                                    <tr>
                                        <td class="fw-medium">{{ $task->title }}</td>
                                        <td class="text-secondary">{{ $task->project->name }}</td>
                                        <td><span class="badge {{ $task->status->badgeClass() }}">{{ $task->status->label() }}</span></td>
                                        <td><span class="badge {{ $task->priority->badgeClass() }}">{{ $task->priority->label() }}</span></td>
                                        <td class="text-secondary {{ $task->isOverdue() ? 'text-danger fw-semibold' : '' }}">
                                            {{ $task->due_date?->format('d M Y') ?? '—' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
