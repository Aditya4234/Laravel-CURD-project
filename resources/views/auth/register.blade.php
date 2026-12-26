<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign up — ProManage</title>
    @vite(['resources/css/promanage.css', 'resources/js/promanage.js'])
</head>
<body>
    <div class="pm-auth">
        <div class="pm-auth-card">
            <div class="pm-auth-brand">
                <i class="fa-solid fa-layer-group"></i> ProManage
            </div>
            <p class="text-secondary mb-4">Create your account to get started.</p>

            @if ($errors->any())
                <div class="alert alert-danger py-2">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Full name</label>
                    <input
                        type="text"
                        class="form-control"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        placeholder="John Doe"
                    >
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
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
                        placeholder="Minimum 8 characters"
                    >
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">Confirm password</label>
                    <input
                        type="password"
                        class="form-control"
                        id="password_confirmation"
                        name="password_confirmation"
                        required
                        placeholder="Repeat password"
                    >
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="fa-solid fa-user-plus me-2"></i>Create account
                </button>
            </form>

            <p class="text-center text-secondary small mt-4 mb-0">
                Already have an account? <a href="{{ route('login') }}" class="fw-semibold">Log in</a>
            </p>
        </div>
    </div>
</body>
</html>
