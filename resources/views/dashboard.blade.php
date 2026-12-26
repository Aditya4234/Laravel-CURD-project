@extends('layouts.promanage')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('subtitle', 'Overview of your organization')

@section('content')
    {{-- Statistics cards --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <x-stat-card icon="fa-users" label="Total Employees" :value="$totalEmployees" color="primary" />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-stat-card icon="fa-building" label="Total Departments" :value="$totalDepartments" color="success" />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-stat-card icon="fa-diagram-project" label="Total Projects" :value="$totalProjects" color="warning" />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-stat-card icon="fa-list-check" label="Total Tasks" :value="$totalTasks" color="danger" />
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="pm-card">
                <div class="pm-card-header d-flex justify-content-between align-items-center">
                    <span><i class="fa-solid fa-chart-simple me-2 text-primary"></i>Task breakdown</span>
                    <small class="text-secondary">{{ $totalTasks - $pendingTasks }} done · {{ $pendingTasks }} pending</small>
                </div>
                <div class="pm-card-body">
                    @if ($totalTasks === 0)
                        <div class="pm-empty">
                            <i class="fa-regular fa-circle-check"></i>
                            No tasks yet.
                        </div>
                    @else
                        @foreach (\App\Enums\TaskStatus::cases() as $status)
                            @php($count = $tasksByStatus[$status->value] ?? 0)
                            @php($percent = $totalTasks > 0 ? round(($count / $totalTasks) * 100) : 0)
                            <div class="mb-3">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="fw-medium">{{ $status->label() }}</span>
                                    <span class="text-secondary">{{ $count }} ({{ $percent }}%)</span>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div
                                        class="progress-bar"
                                        role="progressbar"
                                        style="width: {{ $percent }}%"
                                        aria-valuenow="{{ $percent }}"
                                        aria-valuemin="0"
                                        aria-valuemax="100"
                                    ></div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        {{-- Recent activities --}}
        <div class="col-lg-7">
            <div class="pm-card h-100">
                <div class="pm-card-header d-flex justify-content-between align-items-center">
                    <span><i class="fa-solid fa-clock-rotate-left me-2 text-primary"></i>Recent activities</span>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('activity-logs.index') }}" class="small text-primary">View all</a>
                    @endif
                </div>
                <div class="pm-card-body">
                    @if ($recentActivities->isEmpty())
                        <div class="pm-empty">
                            <i class="fa-regular fa-bell"></i>
                            No activity recorded yet.
                        </div>
                    @else
                        <ul class="list-unstyled mb-0">
                            @foreach ($recentActivities as $activity)
                                <li class="d-flex gap-3 {{ !$loop->last ? 'border-bottom pb-3 mb-3' : '' }}">
                                    <span class="pm-avatar" style="width:36px;height:36px;font-size:0.75rem;">
                                        {{ strtoupper(substr($activity->user?->name ?? '?', 0, 1)) }}
                                    </span>
                                    <div class="flex-grow-1">
                                        <div class="small">
                                            <strong>{{ $activity->user?->name ?? 'System' }}</strong>
                                            {{ $activity->description ?? $activity->action }}
                                        </div>
                                        <small class="text-secondary">{{ $activity->created_at->diffForHumans() }}</small>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>

        {{-- Recent projects --}}
        <div class="col-lg-5">
            <div class="pm-card h-100">
                <div class="pm-card-header d-flex justify-content-between align-items-center">
                    <span><i class="fa-solid fa-diagram-project me-2 text-primary"></i>Recent projects</span>
                    <a href="{{ route('projects.index') }}" class="small text-primary">View all</a>
                </div>
                <div class="pm-card-body">
                    @if ($recentProjects->isEmpty())
                        <div class="pm-empty">
                            <i class="fa-regular fa-folder-open"></i>
                            No projects yet.
                        </div>
                    @else
                        <ul class="list-unstyled mb-0">
                            @foreach ($recentProjects as $project)
                                <li class="d-flex justify-content-between align-items-center gap-2 {{ !$loop->last ? 'border-bottom pb-2 mb-2' : '' }}">
                                    <div class="text-truncate">
                                        <a href="{{ route('projects.show', $project) }}" class="fw-medium text-dark d-block text-truncate">
                                            {{ $project->name }}
                                        </a>
                                        <small class="text-secondary">Due {{ $project->deadline->format('d M Y') }}</small>
                                    </div>
                                    <span class="badge {{ $project->status->badgeClass() }} text-nowrap">
                                        {{ $project->status->label() }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Recent employees --}}
    <div class="row g-3 mt-1">
        <div class="col-12">
            <div class="pm-card">
                <div class="pm-card-header d-flex justify-content-between align-items-center">
                    <span><i class="fa-solid fa-users me-2 text-primary"></i>Newest employees</span>
                    <a href="{{ route('employees.index') }}" class="small text-primary">View all</a>
                </div>
                <div class="pm-card-body">
                    @if ($recentEmployees->isEmpty())
                        <div class="pm-empty">
                            <i class="fa-solid fa-user-plus"></i>
                            No employees added yet.
                        </div>
                    @else
                        <div class="row g-3">
                            @foreach ($recentEmployees as $employee)
                                <div class="col-md-6 col-xl-4">
                                    <a href="{{ route('employees.show', $employee) }}" class="d-flex align-items-center gap-3 p-2 rounded border text-decoration-none">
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
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
