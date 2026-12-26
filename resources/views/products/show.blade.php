@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-bold">{{ $product->name }}</h1>
            <div class="flex gap-3 text-sm">
                <a href="{{ route('products.edit', $product) }}" class="rounded bg-amber-100 px-4 py-2 font-medium text-amber-700 hover:bg-amber-200">
                    Edit
                </a>
                <form
                    method="POST"
                    action="{{ route('products.destroy', $product) }}"
                    onsubmit="return confirm('Delete {{ $product->name }}?')"
                >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded bg-red-100 px-4 py-2 font-medium text-red-700 hover:bg-red-200">
                        Delete
                    </button>
                </form>
            </div>
        </div>

        <div class="rounded-lg bg-white p-6 shadow">
            @if ($product->hasImage())
                <img
                    src="{{ $product->imageUrl() }}"
                    alt="{{ $product->name }}"
                    class="mb-6 max-h-96 w-full rounded object-contain bg-gray-50"
                >
            @else
                <div class="mb-6 flex h-48 w-full items-center justify-center rounded bg-gray-100 text-sm text-gray-400">
                    No image uploaded
                </div>
            @endif

            <dl class="grid gap-4 text-sm sm:grid-cols-3">
                <div>
                    <dt class="font-medium text-gray-500">Price</dt>
                    <dd class="mt-1 text-lg font-semibold text-gray-900">₹{{ number_format($product->price, 2) }}</dd>
                </div>
                <div>
                    <dt class="font-medium text-gray-500">Quantity</dt>
                    <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $product->quantity }}</dd>
                </div>
                <div>
                    <dt class="font-medium text-gray-500">Last updated</dt>
                    <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $product->updated_at->format('d M Y') }}</dd>
                </div>
            </dl>

            <div class="mt-6 border-t border-gray-100 pt-4">
                <dt class="mb-1 font-medium text-gray-500">Description</dt>
                <dd class="whitespace-pre-line text-gray-700">
                    {{ $product->description ?? 'No description provided.' }}
                </dd>
            </div>
        </div>

        <a href="{{ route('products.index') }}" class="mt-6 inline-block text-sm text-indigo-600 hover:underline">
            ← Back to products
        </a>
    </div>
@endsection
