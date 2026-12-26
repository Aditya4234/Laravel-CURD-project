<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot password — ProManage</title>
    @vite(['resources/css/promanage.css', 'resources/js/promanage.js'])
</head>
<body>
    <div class="pm-auth">
        <div class="pm-auth-card">
            <div class="pm-auth-brand">
                <i class="fa-solid fa-layer-group"></i> ProManage
            </div>
            <p class="text-secondary mb-4">Enter your email and we'll send you a reset link.</p>

            @if (session('status'))
                <div class="alert alert-success py-2">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger py-2">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="mb-4">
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

                <button type="submit" class="btn btn-primary w-100">
                    <i class="fa-solid fa-paper-plane me-2"></i>Send reset link
                </button>
            </form>

            <p class="text-center text-secondary small mt-4 mb-0">
                Remembered it? <a href="{{ route('login') }}" class="fw-semibold">Log in</a>
            </p>
        </div>
    </div>
</body>
</html>
