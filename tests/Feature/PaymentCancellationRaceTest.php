<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\CheckoutService;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;
use Tests\TestCase;

class PaymentCancellationRaceTest extends TestCase
{
    use DatabaseMigrations;

    public function test_payment_and_cancellation_race_preserves_consistency(): void
    {
        $user = User::factory()->create();

        $product = Product::create([
            'name' => 'Produk Race Condition',
            'price' => 75000,
            'stock' => 5,
        ]);

        $order = app(CheckoutService::class)->checkout(
            $user->id,
            $product->id,
            1,
            (string) Str::uuid()
        );

        // Jadikan pesanan kedaluwarsa.
        $order->update([
            'expires_at' => now()->subMinute(),
        ]);

        $script = <<<'PHP'
        require getcwd().'/vendor/autoload.php';

        $app = require getcwd().'/bootstrap/app.php';
        $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

        $action = $argv[1];
        $userId = (int) $argv[2];
        $orderId = (int) $argv[3];

        try {
            if ($action === 'pay') {
                app(App\Services\PaymentService::class)->pay(
                    $userId,
                    $orderId
                );

                echo 'UNEXPECTED_PAYMENT_SUCCESS';
                exit(2);
            }

            if ($action === 'cancel') {
                $count = app(App\Services\ExpiredOrderService::class)
                    ->cancelExpiredOrders();

                echo 'CANCELLED:'.$count;
            }
        } catch (Illuminate\Validation\ValidationException $e) {
            echo 'PAYMENT_REJECTED';
        } catch (Throwable $e) {
            echo 'ERROR:'.get_class($e).':'.$e->getMessage();
            exit(2);
        }
        PHP;

        $testEnv = array_merge($_SERVER, $_ENV, [
            'APP_ENV' => 'testing',
            'DB_CONNECTION' => 'mysql',
            'DB_HOST' => '127.0.0.1',
            'DB_PORT' => '3306',
            'DB_DATABASE' => 'toko_bu_rina_test',
            'DB_USERNAME' => 'root',
            'DB_PASSWORD' => '',
            'DB_URL' => '',
        ]);

        $processPay = new Process([
            PHP_BINARY,
            '-r',
            $script,
            'pay',
            (string) $user->id,
            (string) $order->id,
        ], base_path(), $testEnv);

        $processCancel = new Process([
            PHP_BINARY,
            '-r',
            $script,
            'cancel',
            (string) $user->id,
            (string) $order->id,
        ], base_path(), $testEnv);

        $processPay->start();
        $processCancel->start();

        $processPay->wait();
        $processCancel->wait();

        $payResult = $processPay->getOutput();
        $cancelResult = $processCancel->getOutput();

        $this->assertSame(
            'PAYMENT_REJECTED',
            $payResult,
            'Pembayaran pesanan kedaluwarsa harus ditolak. Hasil: '.$payResult
        );

        $this->assertSame(
            'CANCELLED:1',
            $cancelResult,
            'Pesanan kedaluwarsa harus dibatalkan tepat satu kali. Hasil: '.$cancelResult
        );

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'cancelled',
        ]);

        $this->assertDatabaseCount('payments', 0);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 5,
        ]);
    }
}
