<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — ProManage</title>
    @vite(['resources/css/promanage.css', 'resources/js/promanage.js'])
</head>
<body>
    <div class="pm-sidebar-backdrop d-none"></div>

    {{-- Sidebar --}}
    <aside class="pm-sidebar">
        <div class="pm-brand">
            <i class="fa-solid fa-layer-group"></i>
            ProManage
        </div>

        <nav class="flex-grow-1 pt-2 pb-3 overflow-auto">
            <div class="pm-nav-section">Main</div>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-gauge-high"></i> Dashboard
            </a>

            <div class="pm-nav-section">Management</div>
            <a href="{{ route('employees.index') }}" class="nav-link {{ request()->routeIs('employees.*') ? 'active' : '' }}">
                <i class="fa-solid fa-users"></i> Employees
            </a>
            <a href="{{ route('departments.index') }}" class="nav-link {{ request()->routeIs('departments.*') ? 'active' : '' }}">
                <i class="fa-solid fa-building"></i> Departments
            </a>
            <a href="{{ route('projects.index') }}" class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}">
                <i class="fa-solid fa-diagram-project"></i> Projects
            </a>
            <a href="{{ route('tasks.index') }}" class="nav-link {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
                <i class="fa-solid fa-list-check"></i> Tasks
            </a>

            @if (auth()->user()?->isAdmin())
                <div class="pm-nav-section">Administration</div>
                <a href="{{ route('activity-logs.index') }}" class="nav-link {{ request()->routeIs('activity-logs.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-clock-rotate-left"></i> Activity Logs
                </a>
            @endif
        </nav>

        <div class="pm-user d-flex align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2 text-truncate">
                <span class="pm-avatar" style="width:34px;height:34px;font-size:0.8rem;">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </span>
                <span class="text-truncate">
                    <strong class="d-block text-white text-truncate">{{ auth()->user()->name }}</strong>
                    <small class="text-secondary">{{ auth()->user()->role->label() }}</small>
                </span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-light py-1 px-2" title="Log out">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </button>
            </form>
        </div>
    </aside>

    {{-- Main --}}
    <div class="pm-main">
        <header class="pm-topbar d-flex align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-light d-lg-none" data-pm-toggle="sidebar" type="button">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div>
                    <div class="fw-semibold">@yield('heading', 'Dashboard')</div>
                    <small class="text-secondary">@yield('subtitle', 'Welcome to ProManage')</small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <span class="badge text-bg-light border">{{ now()->format('D, d M Y') }}</span>
            </div>
        </header>

        <main class="pm-content">
            @if (session('success'))
                <div class="toast-container position-fixed top-0 end-0 p-3">
                    <div class="toast align-items-center text-bg-success border-0" role="alert">
                        <div class="d-flex">
                            <div class="toast-body">
                                <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                            </div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                        </div>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger d-flex align-items-start gap-2" role="alert">
                    <i class="fa-solid fa-triangle-exclamation mt-1"></i>
                    <div>
                        <strong>Please fix the following:</strong>
                        <ul class="mb-0 mt-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    {{-- Confirmation modal --}}
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Are you sure?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="confirmMessage"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <form method="POST" id="confirmForm">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" id="confirmSubmit">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
