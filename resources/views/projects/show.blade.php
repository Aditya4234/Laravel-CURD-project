@extends('layouts.promanage')

@section('title', $project->name)
@section('heading', 'Projects')
@section('subtitle', 'Project details')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h4 mb-1 d-flex align-items-center gap-2">
                {{ $project->name }}
                <span class="badge {{ $project->status->badgeClass() }}">{{ $project->status->label() }}</span>
                @if ($project->isOverdue())
                    <span class="badge text-bg-danger">Overdue</span>
                @endif
            </h1>
            <span class="text-secondary small">
                {{ $project->start_date->format('d M Y') }} → {{ $project->deadline->format('d M Y') }}
            </span>
        </div>
        <div class="d-flex gap-2">
            @can('update', $project)
                <a href="{{ route('projects.edit', $project) }}" class="btn btn-warning-subtle text-warning-emphasis border">
                    <i class="fa-regular fa-pen-to-square me-2"></i>Edit
                </a>
            @endcan
            <a href="{{ route('projects.index') }}" class="btn btn-light border">Back to list</a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="pm-card mb-3">
                <div class="pm-card-header">Description</div>
                <div class="pm-card-body">
                    <p class="mb-0 {{ $project->description ? '' : 'text-secondary' }}">
                        {{ $project->description ?? 'No description provided.' }}
                    </p>
                </div>
            </div>

            <div class="pm-card">
                <div class="pm-card-header d-flex justify-content-between align-items-center">
                    <span>Tasks ({{ $project->tasks->count() }})</span>
                    @can('create', App\Models\Task::class)
                        <a href="{{ route('tasks.create', ['project_id' => $project->id]) }}" class="small text-primary">
                            <i class="fa-solid fa-plus me-1"></i>Add task
                        </a>
                    @endcan
                </div>
                @if ($project->tasks->isEmpty())
                    <div class="pm-empty py-4">
                        <i class="fa-regular fa-square-check"></i>
                        No tasks in this project yet.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table pm-table mb-0">
                            <thead>
                                <tr>
                                    <th>Task</th>
                                    <th>Assigned to</th>
                                    <th>Status</th>
                                    <th>Priority</th>
                                    <th>Due date</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($project->tasks as $task)
                                    <tr>
                                        <td class="fw-medium">{{ $task->title }}</td>
                                        <td class="text-secondary">
                                            {{ $task->employee?->name ?? 'Unassigned' }}
                                        </td>
                                        <td>
                                            <span class="badge {{ $task->status->badgeClass() }}">{{ $task->status->label() }}</span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $task->priority->badgeClass() }}">{{ $task->priority->label() }}</span>
                                        </td>
                                        <td class="text-secondary {{ $task->isOverdue() ? 'text-danger fw-semibold' : '' }}">
                                            {{ $task->due_date?->format('d M Y') ?? '—' }}
                                        </td>
                                        <td class="text-end text-nowrap">
                                            @can('update', $task)
                                                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-light border" title="Edit">
                                                    <i class="fa-regular fa-pen-to-square"></i>
                                                </a>
                                            @endcan
                                            @can('delete', $task)
                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-danger-subtle text-danger-emphasis border"
                                                    title="Delete"
                                                    data-confirm="Delete task &quot;{{ $task->title }}&quot;?"
                                                    data-url="{{ route('tasks.destroy', $task) }}"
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
                @endif
            </div>
        </div>

        <div class="col-lg-4">
            <div class="pm-card">
                <div class="pm-card-header">Team members ({{ $project->employees->count() }})</div>
                @if ($project->employees->isEmpty())
                    <div class="pm-empty py-4">
                        <i class="fa-solid fa-user-group"></i>
                        No employees assigned.
                    </div>
                @else
                    <div class="pm-card-body d-flex flex-column gap-3">
                        @foreach ($project->employees as $employee)
                            <a href="{{ route('employees.show', $employee) }}" class="d-flex align-items-center gap-3 text-decoration-none">
                                <span class="pm-avatar">
                                    @if ($employee->hasImage())
                                        <img src="{{ $employee->imageUrl() }}" alt="{{ $employee->name }}">
                                    @else
                                        {{ strtoupper(substr($employee->name, 0, 1)) }}
                                    @endif
                                </span>
                                <span class="text-truncate">
                                    <strong class="d-block text-dark text-truncate">{{ $employee->name }}</strong>
                                    <small class="text-secondary text-truncate d-block">
                                        {{ $employee->designation }} · {{ $employee->department->name }}
                                    </small>
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
