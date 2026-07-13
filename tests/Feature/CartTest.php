<?php

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('removes a product from the session cart', function () {
    $product = Product::create([
        'name' => 'Test Ürün',
        'description' => 'Test açıklama',
        'price' => 100,
        'width' => 10,
        'height' => 20,
    ]);

    session()->put('cart', [$product->id => true]);

    $this->post(route('cart.remove'), ['product_id' => $product->id])
        ->assertRedirect();

    expect(session('cart'))->toBeEmpty();
});
