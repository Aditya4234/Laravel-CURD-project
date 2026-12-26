@csrf

<div class="space-y-5">
    <div>
        <label for="name" class="mb-1 block text-sm font-medium text-gray-700">Name <span class="text-red-500">*</span></label>
        <input
            type="text"
            name="name"
            id="name"
            value="{{ old('name', $product->name ?? '') }}"
            required
            class="w-full rounded border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >
    </div>

    <div>
        <label for="description" class="mb-1 block text-sm font-medium text-gray-700">Description</label>
        <textarea
            name="description"
            id="description"
            rows="4"
            class="w-full rounded border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >{{ old('description', $product->description ?? '') }}</textarea>
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="price" class="mb-1 block text-sm font-medium text-gray-700">Price (₹) <span class="text-red-500">*</span></label>
            <input
                type="number"
                name="price"
                id="price"
                value="{{ old('price', $product->price ?? '') }}"
                min="0"
                step="0.01"
                required
                class="w-full rounded border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            >
        </div>

        <div>
            <label for="quantity" class="mb-1 block text-sm font-medium text-gray-700">Quantity <span class="text-red-500">*</span></label>
            <input
                type="number"
                name="quantity"
                id="quantity"
                value="{{ old('quantity', $product->quantity ?? 0) }}"
                min="0"
                step="1"
                required
                class="w-full rounded border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            >
        </div>
    </div>

    <div>
        <label for="image" class="mb-1 block text-sm font-medium text-gray-700">Image</label>
        <input
            type="file"
            name="image"
            id="image"
            accept="image/jpeg,image/png,image/webp"
            class="w-full rounded border-gray-300 text-sm shadow-sm file:mr-3 file:rounded file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-indigo-700 hover:file:bg-indigo-100"
        >
        <p class="mt-1 text-xs text-gray-500">JPG, PNG or WebP up to 4 MB.</p>

        @if (isset($product) && $product->hasImage())
            <label class="mt-3 flex items-center gap-2 text-sm text-gray-600">
                <input type="checkbox" name="remove_image" value="1" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                Remove current image
            </label>
        @endif
    </div>
</div>
