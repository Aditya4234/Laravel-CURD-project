<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in — ProManage</title>
    @vite(['resources/css/promanage.css', 'resources/js/promanage.js'])
</head>
<body>
    <div class="pm-auth">
        <div class="pm-auth-card">
            <div class="pm-auth-brand">
                <i class="fa-solid fa-layer-group"></i> ProManage
            </div>
            <p class="text-secondary mb-4">Sign in to your account to continue.</p>

            @if (session('success'))
                <div class="alert alert-success py-2">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger py-2">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="you@example.com"
                    >
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input
                        type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        required
                        placeholder="••••••••"
                    >
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <label class="d-flex align-items-center gap-2 text-secondary small">
                        <input type="checkbox" name="remember" value="1" class="form-check-input mt-0">
                        Remember me
                    </label>
                    <a href="{{ route('password.request') }}" class="small text-primary">Forgot password?</a>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="fa-solid fa-right-to-bracket me-2"></i>Log in
                </button>
            </form>

            <p class="text-center text-secondary small mt-4 mb-0">
                Don't have an account? <a href="{{ route('register') }}" class="fw-semibold">Sign up</a>
            </p>
        </div>
    </div>
</body>
</html>
