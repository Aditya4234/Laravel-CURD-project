@extends('layouts.app')

@section('title', 'Edit '.$product->name)

@section('content')
    <div class="mx-auto max-w-2xl">
        <h1 class="mb-6 text-2xl font-bold">Edit Product</h1>

        <form
            method="POST"
            action="{{ route('products.update', $product) }}"
            enctype="multipart/form-data"
            class="rounded-lg bg-white p-6 shadow"
        >
            @csrf
            @method('PUT')

            @include('products._form')

            @if ($product->hasImage())
                <div class="mt-5 border-t border-gray-100 pt-4">
                    <p class="mb-2 text-sm font-medium text-gray-700">Current image</p>
                    <img
                        src="{{ $product->imageUrl() }}"
                        alt="{{ $product->name }}"
                        class="h-32 w-32 rounded object-cover"
                    >
                </div>
            @endif

            <div class="mt-6 flex gap-3">
                <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">
                    Update Product
                </button>
                <a href="{{ route('products.index') }}" class="rounded px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-900">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
