<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductPriceTest extends TestCase
{
    use RefreshDatabase;

    public function test_price_requires_key_and_returns_the_price(): void
    {
        config(['services.api_key' => 'lab-key']);
        $product = Product::create(['name' => 'Monitor', 'price' => 19.95, 'quantity' => 2]);
        $path = '/api/products/'.$product->id.'/price';

        $this->getJson($path)->assertUnauthorized();
        $this->getJson($path, ['X-API-Key' => 'lab-key'])->assertOk()->assertJsonPath('price', '19.95');
    }
}
