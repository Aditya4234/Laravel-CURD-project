@extends('layouts.promanage')

@section('title', 'Tasks')
@section('heading', 'Tasks')
@section('subtitle', 'Track and update work items')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <form method="GET" action="{{ route('tasks.index') }}" class="d-flex flex-wrap gap-2">
            <input
                type="search"
                name="search"
                value="{{ $filters['search'] }}"
                class="form-control"
                placeholder="Search tasks…"
                style="min-width: 200px;"
            >
            <select name="status" class="form-select" style="width: auto;">
                <option value="">All statuses</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" {{ $filters['status'] === $status->value ? 'selected' : '' }}>
                        {{ $status->label() }}
                    </option>
                @endforeach
            </select>
            <select name="priority" class="form-select" style="width: auto;">
                <option value="">All priorities</option>
                @foreach ($priorities as $priority)
                    <option value="{{ $priority->value }}" {{ $filters['priority'] === $priority->value ? 'selected' : '' }}>
                        {{ $priority->label() }}
                    </option>
                @endforeach
            </select>
            <select name="project_id" class="form-select" style="width: auto;">
                <option value="">All projects</option>
                @foreach ($projects as $project)
                    <option value="{{ $project->id }}" {{ $filters['projectId'] === $project->id ? 'selected' : '' }}>
                        {{ $project->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-light border">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
            @if ($filters['search'] !== '' || $filters['status'] !== '' || $filters['priority'] !== '' || $filters['projectId'] > 0)
                <a href="{{ route('tasks.index') }}" class="btn btn-link text-secondary">Clear</a>
            @endif
        </form>

        @can('create', App\Models\Task::class)
            <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus me-2"></i>Add Task
            </a>
        @endcan
    </div>

    <div class="pm-card">
        @if ($tasks->isEmpty())
            <div class="pm-empty">
                <i class="fa-regular fa-square-check"></i>
                No tasks found.
                @can('create', App\Models\Task::class)
                    <div class="mt-3">
                        <a href="{{ route('tasks.create') }}" class="btn btn-primary btn-sm">Create the first task</a>
                    </div>
                @endcan
            </div>
        @else
            <div class="table-responsive">
                <table class="table pm-table mb-0">
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Project</th>
                            <th>Assigned to</th>
                            <th>Priority</th>
                            <th>Due date</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tasks as $task)
                            <tr>
                                <td>
                                    <span class="fw-semibold">{{ $task->title }}</span>
                                    @if ($task->description)
                                        <div class="small text-secondary">
                                            {{ \Illuminate\Support\Str::limit($task->description, 60) }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('projects.show', $task->project) }}" class="text-secondary">
                                        {{ $task->project->name }}
                                    </a>
                                </td>
                                <td class="text-secondary">{{ $task->employee?->name ?? 'Unassigned' }}</td>
                                <td>
                                    <span class="badge {{ $task->priority->badgeClass() }}">{{ $task->priority->label() }}</span>
                                </td>
                                <td class="text-secondary {{ $task->isOverdue() ? 'text-danger fw-semibold' : '' }}">
                                    {{ $task->due_date?->format('d M Y') ?? '—' }}
                                    @if ($task->isOverdue())
                                        <i class="fa-solid fa-triangle-exclamation ms-1" title="Overdue"></i>
                                    @endif
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('tasks.status', $task) }}" class="d-flex">
                                        @csrf
                                        @method('PATCH')
                                        <select
                                            name="status"
                                            class="form-select form-select-sm"
                                            style="width: auto; min-width: 120px;"
                                            onchange="this.form.submit()"
                                            aria-label="Status for {{ $task->title }}"
                                        >
                                            @foreach ($statuses as $status)
                                                <option value="{{ $status->value }}" {{ $task->status === $status ? 'selected' : '' }}>
                                                    {{ $status->label() }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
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

            <div class="pm-card-body border-top">
                {{ $tasks->links() }}
            </div>
        @endif
    </div>
@endsection
