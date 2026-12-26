@extends('layouts.app')

@section('title', 'Add Product')

@section('content')
    <div class="mx-auto max-w-2xl">
        <h1 class="mb-6 text-2xl font-bold">Add Product</h1>

        <form
            method="POST"
            action="{{ route('products.store') }}"
            enctype="multipart/form-data"
            class="rounded-lg bg-white p-6 shadow"
        >
            @include('products._form')

            <div class="mt-6 flex gap-3">
                <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">
                    Create Product
                </button>
                <a href="{{ route('products.index') }}" class="rounded px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-900">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
