@extends('layouts.promanage')

@section('title', 'Departments')
@section('heading', 'Departments')
@section('subtitle', 'Manage your organization structure')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <form method="GET" action="{{ route('departments.index') }}" class="d-flex gap-2">
            <input
                type="search"
                name="search"
                value="{{ $search }}"
                class="form-control"
                placeholder="Search departments…"
                style="min-width: 240px;"
            >
            <button type="submit" class="btn btn-light border">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
            @if ($search !== '')
                <a href="{{ route('departments.index') }}" class="btn btn-link text-secondary">Clear</a>
            @endif
        </form>

        @can('create', App\Models\Department::class)
            <a href="{{ route('departments.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus me-2"></i>Add Department
            </a>
        @endcan
    </div>

    <div class="pm-card">
        @if ($departments->isEmpty())
            <div class="pm-empty">
                <i class="fa-regular fa-building"></i>
                No departments found.
                @can('create', App\Models\Department::class)
                    <div class="mt-3">
                        <a href="{{ route('departments.create') }}" class="btn btn-primary btn-sm">Create the first department</a>
                    </div>
                @endcan
            </div>
        @else
            <div class="table-responsive">
                <table class="table pm-table mb-0">
                    <thead>
                        <tr>
                            <th>Department</th>
                            <th>Description</th>
                            <th class="text-center">Employees</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($departments as $department)
                            <tr>
                                <td>
                                    <a href="{{ route('departments.show', $department) }}" class="fw-semibold text-dark">
                                        {{ $department->name }}
                                    </a>
                                </td>
                                <td class="text-secondary">
                                    {{ $department->description ? \Illuminate\Support\Str::limit($department->description, 60) : '—' }}
                                </td>
                                <td class="text-center">
                                    <span class="badge text-bg-light border">{{ $department->employees_count }}</span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('departments.show', $department) }}" class="btn btn-sm btn-light border" title="View">
                                        <i class="fa-regular fa-eye"></i>
                                    </a>
                                    @can('update', $department)
                                        <a href="{{ route('departments.edit', $department) }}" class="btn btn-sm btn-warning-subtle text-warning-emphasis border" title="Edit">
                                            <i class="fa-regular fa-pen-to-square"></i>
                                        </a>
                                    @endcan
                                    @can('delete', $department)
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-danger-subtle text-danger-emphasis border"
                                            title="Delete"
                                            data-confirm="Delete department &quot;{{ $department->name }}&quot;? This cannot be undone."
                                            data-url="{{ route('departments.destroy', $department) }}"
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
                {{ $departments->links() }}
            </div>
        @endif
    </div>
@endsection
