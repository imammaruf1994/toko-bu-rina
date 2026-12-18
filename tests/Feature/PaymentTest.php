<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\CheckoutService;
use App\Services\PaymentService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    private function createPendingOrder(User $user): Order
    {
        $product = Product::create([
            'name' => 'Kaos Test',
            'price' => 75000,
            'stock' => 10,
        ]);

        return app(CheckoutService::class)->checkout(
            $user->id,
            $product->id,
            2,
            (string) Str::uuid()
        );
    }

    public function test_user_can_pay_pending_order(): void
    {
        $user = User::factory()->create();
        $order = $this->createPendingOrder($user);

        $payment = app(PaymentService::class)->pay(
            $user->id,
            $order->id
        );

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'order_id' => $order->id,
            'amount' => 150000,
            'status' => 'paid',
        ]);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'paid',
        ]);
    }

    public function test_payment_is_idempotent(): void
    {
        $user = User::factory()->create();
        $order = $this->createPendingOrder($user);

        $service = app(PaymentService::class);

        $firstPayment = $service->pay($user->id, $order->id);
        $secondPayment = $service->pay($user->id, $order->id);

        $this->assertSame($firstPayment->id, $secondPayment->id);
        $this->assertDatabaseCount('payments', 1);
    }

    public function test_other_user_cannot_pay_order(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $order = $this->createPendingOrder($owner);

        try {
            app(PaymentService::class)->pay(
                $otherUser->id,
                $order->id
            );

            $this->fail('Pengguna lain tidak boleh membayar pesanan ini.');
        } catch (AuthorizationException $exception) {
            $this->assertSame(
                'Anda tidak memiliki akses ke pesanan ini.',
                $exception->getMessage()
            );
        }

        $this->assertDatabaseCount('payments', 0);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'pending_payment',
        ]);
    }

    public function test_expired_order_cannot_be_paid(): void
    {
        $user = User::factory()->create();
        $order = $this->createPendingOrder($user);

        $order->update([
            'expires_at' => now()->subMinute(),
        ]);

        $this->expectException(ValidationException::class);

        app(PaymentService::class)->pay($user->id, $order->id);
    }
}
