@extends('layouts.promanage')

@section('title', 'Projects')
@section('heading', 'Projects')
@section('subtitle', 'Plan, track and deliver work')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <form method="GET" action="{{ route('projects.index') }}" class="d-flex flex-wrap gap-2">
            <input
                type="search"
                name="search"
                value="{{ $search }}"
                class="form-control"
                placeholder="Search projects…"
                style="min-width: 220px;"
            >
            <select name="status" class="form-select" style="width: auto;">
                <option value="">All statuses</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" {{ $selectedStatus === $status->value ? 'selected' : '' }}>
                        {{ $status->label() }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-light border">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
            @if ($search !== '' || $selectedStatus !== '')
                <a href="{{ route('projects.index') }}" class="btn btn-link text-secondary">Clear</a>
            @endif
        </form>

        @can('create', App\Models\Project::class)
            <a href="{{ route('projects.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus me-2"></i>Add Project
            </a>
        @endcan
    </div>

    <div class="pm-card">
        @if ($projects->isEmpty())
            <div class="pm-empty">
                <i class="fa-regular fa-folder-open"></i>
                No projects found.
                @can('create', App\Models\Project::class)
                    <div class="mt-3">
                        <a href="{{ route('projects.create') }}" class="btn btn-primary btn-sm">Create the first project</a>
                    </div>
                @endcan
            </div>
        @else
            <div class="table-responsive">
                <table class="table pm-table mb-0">
                    <thead>
                        <tr>
                            <th>Project</th>
                            <th>Status</th>
                            <th>Timeline</th>
                            <th class="text-center">Team</th>
                            <th class="text-center">Tasks</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($projects as $project)
                            <tr>
                                <td>
                                    <a href="{{ route('projects.show', $project) }}" class="fw-semibold text-dark">
                                        {{ $project->name }}
                                    </a>
                                    <div class="small text-secondary">
                                        {{ \Illuminate\Support\Str::limit($project->description ?? '', 70) }}
                                    </div>
                                </td>
                                <td>
                                    <span class="badge {{ $project->status->badgeClass() }}">{{ $project->status->label() }}</span>
                                </td>
                                <td class="text-secondary small">
                                    {{ $project->start_date->format('d M Y') }} → {{ $project->deadline->format('d M Y') }}
                                    @if ($project->isOverdue())
                                        <span class="badge text-bg-danger ms-1">Overdue</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge text-bg-light border">{{ $project->employees_count }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge text-bg-light border">{{ $project->tasks_count }}</span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-light border" title="View">
                                        <i class="fa-regular fa-eye"></i>
                                    </a>
                                    @can('update', $project)
                                        <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-warning-subtle text-warning-emphasis border" title="Edit">
                                            <i class="fa-regular fa-pen-to-square"></i>
                                        </a>
                                    @endcan
                                    @can('delete', $project)
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-danger-subtle text-danger-emphasis border"
                                            title="Delete"
                                            data-confirm="Delete project &quot;{{ $project->name }}&quot;? Its tasks will be deleted too."
                                            data-url="{{ route('projects.destroy', $project) }}"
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
                {{ $projects->links() }}
            </div>
        @endif
    </div>
@endsection
