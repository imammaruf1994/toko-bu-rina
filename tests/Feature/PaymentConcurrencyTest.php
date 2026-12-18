<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use App\Services\CheckoutService;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;
use Tests\TestCase;

class PaymentConcurrencyTest extends TestCase
{
    use DatabaseMigrations;

    public function test_two_simultaneous_payments_create_only_one_payment(): void
    {
        $user = User::factory()->create();

        $product = Product::create([
            'name' => 'Produk Pembayaran Bersamaan',
            'price' => 75000,
            'stock' => 5,
        ]);

        $order = app(CheckoutService::class)->checkout(
            $user->id,
            $product->id,
            1,
            (string) Str::uuid()
        );

        $script = <<<'PHP'
        require getcwd().'/vendor/autoload.php';

        $app = require getcwd().'/bootstrap/app.php';
        $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

        $userId = (int) $argv[1];
        $orderId = (int) $argv[2];

        try {
            $payment = app(App\Services\PaymentService::class)->pay(
                $userId,
                $orderId
            );

            echo 'SUCCESS:'.$payment->id;
        } catch (Throwable $e) {
            echo 'FAILED:'.get_class($e).':'.$e->getMessage();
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

        $processA = new Process([
            PHP_BINARY,
            '-r',
            $script,
            (string) $user->id,
            (string) $order->id,
        ], base_path(), $testEnv);

        $processB = new Process([
            PHP_BINARY,
            '-r',
            $script,
            (string) $user->id,
            (string) $order->id,
        ], base_path(), $testEnv);

        $processA->start();
        $processB->start();

        $processA->wait();
        $processB->wait();

        $results = [
            $processA->getOutput(),
            $processB->getOutput(),
        ];

        $successCount = collect($results)
            ->filter(fn ($result) => str_starts_with($result, 'SUCCESS:'))
            ->count();

        $this->assertSame(
            2,
            $successCount,
            'Kedua permintaan pembayaran harus memperoleh pembayaran yang sama. Hasil: '.json_encode($results)
        );

        $paymentIds = collect($results)
            ->map(fn ($result) => substr($result, strlen('SUCCESS:')))
            ->unique();

        $this->assertCount(1, $paymentIds);

        $this->assertDatabaseCount('payments', 1);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'paid',
        ]);
    }
}
