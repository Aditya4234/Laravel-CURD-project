<?php

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('public');
});

test('index lists products', function () {
    Product::factory()->count(3)->create();

    $this->get(route('products.index'))
        ->assertOk()
        ->assertSee(Product::first()->name);
});

test('index can be searched by name', function () {
    Product::factory()->create(['name' => 'Wireless Keyboard']);
    Product::factory()->create(['name' => 'Standing Desk']);

    $this->get(route('products.index', ['search' => 'Wireless']))
        ->assertOk()
        ->assertSee('Wireless Keyboard')
        ->assertDontSee('Standing Desk');
});

test('create form is displayed', function () {
    $this->get(route('products.create'))
        ->assertOk()
        ->assertSee('Add Product');
});

test('a product can be created with an uploaded image', function () {
    $image = UploadedFile::fake()->image('keyboard.jpg');

    $this->post(route('products.store'), [
        'name' => 'Wireless Keyboard',
        'description' => 'A comfortable wireless keyboard.',
        'price' => 2499.50,
        'quantity' => 10,
        'image' => $image,
    ])->assertRedirect(route('products.index'));

    $product = Product::sole();

    expect($product->name)->toBe('Wireless Keyboard')
        ->and($product->image)->not->toBeNull();

    Storage::disk('public')->assertExists($product->image);
});

test('product data is validated', function () {
    $this->from(route('products.create'))
        ->post(route('products.store'), [
            'name' => '',
            'price' => 'not-a-price',
            'quantity' => -1,
        ])
        ->assertRedirect(route('products.create'))
        ->assertSessionHasErrors(['name', 'price', 'quantity']);

    expect(Product::count())->toBe(0);
});

test('the product show page displays the product', function () {
    $product = Product::factory()->create();

    $this->get(route('products.show', $product))
        ->assertOk()
        ->assertSee($product->name)
        ->assertSee(number_format($product->price, 2));
});

test('a product can be updated', function () {
    $product = Product::factory()->create();

    $this->put(route('products.update', $product), [
        'name' => 'Updated Product',
        'description' => 'Updated description.',
        'price' => 99.99,
        'quantity' => 5,
    ])->assertRedirect(route('products.index'));

    expect($product->fresh()->name)->toBe('Updated Product');
});

test('updating with a new image replaces the old image', function () {
    Storage::disk('public')->put('products/old.jpg', 'old-image');
    $product = Product::factory()->create(['image' => 'products/old.jpg']);

    $this->put(route('products.update', $product), [
        'name' => $product->name,
        'price' => $product->price,
        'quantity' => $product->quantity,
        'image' => UploadedFile::fake()->image('new.jpg'),
    ])->assertRedirect(route('products.index'));

    $product->refresh();

    Storage::disk('public')->assertMissing('products/old.jpg');
    Storage::disk('public')->assertExists($product->image);
});

test('the current image can be removed on update', function () {
    Storage::disk('public')->put('products/old.jpg', 'old-image');
    $product = Product::factory()->create(['image' => 'products/old.jpg']);

    $this->put(route('products.update', $product), [
        'name' => $product->name,
        'price' => $product->price,
        'quantity' => $product->quantity,
        'remove_image' => 1,
    ])->assertRedirect(route('products.index'));

    expect($product->fresh()->image)->toBeNull();

    Storage::disk('public')->assertMissing('products/old.jpg');
});

test('a product and its image can be deleted', function () {
    Storage::disk('public')->put('products/product.jpg', 'image');
    $product = Product::factory()->create(['image' => 'products/product.jpg']);

    $this->delete(route('products.destroy', $product))
        ->assertRedirect(route('products.index'));

    expect(Product::find($product->id))->toBeNull();

    Storage::disk('public')->assertMissing('products/product.jpg');
});
