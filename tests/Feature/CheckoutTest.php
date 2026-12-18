<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use App\Services\CheckoutService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_checkout_product(): void
    {
        $user = User::factory()->create();

        $product = Product::create([
            'name' => 'Kaos Test',
            'price' => 75000,
            'stock' => 10,
        ]);

        $order = app(CheckoutService::class)->checkout(
            $user->id,
            $product->id,
            2,
            (string) Str::uuid()
        );

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'user_id' => $user->id,
            'status' => 'pending_payment',
            'total_amount' => 150000,
        ]);

        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'subtotal' => 150000,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 8,
        ]);
    }

    public function test_checkout_is_idempotent(): void
    {
        $user = User::factory()->create();

        $product = Product::create([
            'name' => 'Kaos Test',
            'price' => 75000,
            'stock' => 10,
        ]);

        $key = (string) Str::uuid();

        $service = app(CheckoutService::class);

        $firstOrder = $service->checkout(
            $user->id,
            $product->id,
            2,
            $key
        );

        $secondOrder = $service->checkout(
            $user->id,
            $product->id,
            2,
            $key
        );

        $this->assertSame($firstOrder->id, $secondOrder->id);
        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 8,
        ]);
    }

    public function test_checkout_rejects_insufficient_stock(): void
    {
        $user = User::factory()->create();

        $product = Product::create([
            'name' => 'Kaos Test',
            'price' => 75000,
            'stock' => 2,
        ]);

        try {
            app(CheckoutService::class)->checkout(
                $user->id,
                $product->id,
                3,
                (string) Str::uuid()
            );

            $this->fail('Checkout seharusnya ditolak karena stok tidak cukup.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('quantity', $exception->errors());
        }

        $this->assertDatabaseCount('orders', 0);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 2,
        ]);
    }


    public function test_checkout_rejects_same_key_with_different_product(): void
    {
        $user = User::factory()->create();

        $productA = Product::create([
            'name' => 'Produk A',
            'price' => 75000,
            'stock' => 10,
        ]);

        $productB = Product::create([
            'name' => 'Produk B',
            'price' => 100000,
            'stock' => 10,
        ]);

        $key = (string) Str::uuid();

        $service = app(CheckoutService::class);

        $service->checkout($user->id, $productA->id, 1, $key);

        try {
            $service->checkout($user->id, $productB->id, 1, $key);

            $this->fail('Checkout seharusnya ditolak karena produk berbeda.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('idempotency_key', $exception->errors());
        }

        $this->assertDatabaseCount('orders', 1);

        $this->assertDatabaseHas('products', [
            'id' => $productA->id,
            'stock' => 9,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $productB->id,
            'stock' => 10,
        ]);
    }

    public function test_checkout_rejects_same_key_with_different_quantity(): void
    {
        $user = User::factory()->create();

        $product = Product::create([
            'name' => 'Produk Test',
            'price' => 75000,
            'stock' => 10,
        ]);

        $key = (string) Str::uuid();

        $service = app(CheckoutService::class);

        $service->checkout($user->id, $product->id, 2, $key);

        try {
            $service->checkout($user->id, $product->id, 3, $key);

            $this->fail('Checkout seharusnya ditolak karena jumlah berbeda.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('idempotency_key', $exception->errors());
        }

        $this->assertDatabaseCount('orders', 1);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 8,
        ]);
    }
}
