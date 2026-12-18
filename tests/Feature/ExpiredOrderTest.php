<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\CheckoutService;
use App\Services\ExpiredOrderService;
use App\Services\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ExpiredOrderTest extends TestCase
{
    use RefreshDatabase;

    private function createPendingOrder(User $user, int $quantity = 2): Order
    {
        $product = Product::create([
            'name' => 'Kaos Test',
            'price' => 75000,
            'stock' => 10,
        ]);

        return app(CheckoutService::class)->checkout(
            $user->id,
            $product->id,
            $quantity,
            (string) Str::uuid()
        );
    }

    public function test_expired_order_is_cancelled_and_stock_is_restored(): void
    {
        $user = User::factory()->create();
        $order = $this->createPendingOrder($user);

        $order->update([
            'expires_at' => now()->subMinute(),
        ]);

        $cancelledCount = app(ExpiredOrderService::class)
            ->cancelExpiredOrders();

        $this->assertSame(1, $cancelledCount);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'cancelled',
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $order->items()->first()->product_id,
            'stock' => 10,
        ]);
    }

    public function test_paid_order_is_not_cancelled(): void
    {
        $user = User::factory()->create();
        $order = $this->createPendingOrder($user);

        app(PaymentService::class)->pay($user->id, $order->id);

        $order->refresh()->update([
            'expires_at' => now()->subMinute(),
        ]);

        $cancelledCount = app(ExpiredOrderService::class)
            ->cancelExpiredOrders();

        $this->assertSame(0, $cancelledCount);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'paid',
        ]);
    }

    public function test_running_cancellation_twice_does_not_restore_stock_twice(): void
    {
        $user = User::factory()->create();
        $order = $this->createPendingOrder($user);

        $order->update([
            'expires_at' => now()->subMinute(),
        ]);

        $service = app(ExpiredOrderService::class);

        $firstCount = $service->cancelExpiredOrders();
        $secondCount = $service->cancelExpiredOrders();

        $this->assertSame(1, $firstCount);
        $this->assertSame(0, $secondCount);

        $product = Product::where('name', 'Kaos Test')->first();

        $this->assertSame(10, $product->fresh()->stock);
    }
}
