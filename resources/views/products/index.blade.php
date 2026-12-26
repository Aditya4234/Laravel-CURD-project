@extends('layouts.app')

@section('title', 'Products')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-2xl font-bold">Products</h1>

        <form method="GET" action="{{ route('products.index') }}" class="flex gap-2">
            <input
                type="search"
                name="search"
                value="{{ $search }}"
                placeholder="Search products…"
                class="w-64 rounded border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            >
            <button type="submit" class="rounded bg-gray-200 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-300">
                Search
            </button>
            @if ($search !== '')
                <a href="{{ route('products.index') }}" class="rounded px-3 py-2 text-sm text-gray-500 hover:text-indigo-600">
                    Clear
                </a>
            @endif
        </form>
    </div>

    @if ($products->isEmpty())
        <div class="rounded border border-dashed border-gray-300 bg-white p-12 text-center">
            <p class="text-gray-500">No products found.</p>
            <a href="{{ route('products.create') }}" class="mt-4 inline-block rounded bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">
                Add your first product
            </a>
        </div>
    @else
        <div class="overflow-x-auto rounded-lg bg-white shadow">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="px-4 py-3">Image</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3 text-right">Price</th>
                        <th class="px-4 py-3 text-right">Qty</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($products as $product)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                @if ($product->hasImage())
                                    <img
                                        src="{{ $product->imageUrl() }}"
                                        alt="{{ $product->name }}"
                                        class="h-12 w-12 rounded object-cover"
                                    >
                                @else
                                    <div class="flex h-12 w-12 items-center justify-center rounded bg-gray-100 text-xs text-gray-400">
                                        N/A
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ route('products.show', $product) }}" class="font-medium text-gray-900 hover:text-indigo-600">
                                    {{ $product->name }}
                                </a>
                            </td>
                            <td class="px-4 py-3 text-right">₹{{ number_format($product->price, 2) }}</td>
                            <td class="px-4 py-3 text-right">{{ $product->quantity }}</td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('products.show', $product) }}" class="text-indigo-600 hover:underline">View</a>
                                    <a href="{{ route('products.edit', $product) }}" class="text-amber-600 hover:underline">Edit</a>
                                    <form
                                        method="POST"
                                        action="{{ route('products.destroy', $product) }}"
                                        onsubmit="return confirm('Delete {{ $product->name }}?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $products->links() }}
        </div>
    @endif
@endsection
