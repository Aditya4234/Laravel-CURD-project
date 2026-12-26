<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Products') — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 font-sans text-gray-900">
    <nav class="bg-white shadow">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
            <a href="{{ route('products.index') }}" class="text-lg font-bold text-indigo-600">
                {{ config('app.name') }}
            </a>
            <div class="flex items-center gap-4 text-sm">
                <a href="{{ route('products.index') }}" class="text-gray-600 hover:text-indigo-600">Products</a>
                <a href="{{ route('products.create') }}" class="rounded bg-indigo-600 px-3 py-2 font-medium text-white hover:bg-indigo-500">
                    Add Product
                </a>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-6xl px-4 py-8">
        @if (session('success'))
            <div class="mb-6 rounded border-l-4 border-green-500 bg-green-50 px-4 py-3 text-green-800" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded border-l-4 border-red-500 bg-red-50 px-4 py-3 text-red-800" role="alert">
                <p class="font-medium">Please fix the following errors:</p>
                <ul class="mt-1 list-inside list-disc text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
