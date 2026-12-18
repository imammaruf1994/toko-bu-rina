<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;
use Tests\TestCase;

class CheckoutConcurrencyTest extends TestCase
{
    use DatabaseMigrations;

    public function test_two_users_cannot_checkout_the_last_stock_simultaneously(): void
    {
        $product = Product::create([
            'name' => 'Produk Stok Terbatas',
            'price' => 75000,
            'stock' => 1,
        ]);

        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $script = <<<'PHP'
        require getcwd().'/vendor/autoload.php';

        $app = require getcwd().'/bootstrap/app.php';
        $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

        $userId = (int) $argv[1];
        $productId = (int) $argv[2];
        $key = $argv[3];

        try {
            $order = app(App\Services\CheckoutService::class)->checkout(
                $userId,
                $productId,
                1,
                $key
            );

            echo 'SUCCESS:'.$order->id;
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
            (string) $userA->id,
            (string) $product->id,
            (string) Str::uuid(),
        ], base_path(), $testEnv);

        $processB = new Process([
            PHP_BINARY,
            '-r',
            $script,
            (string) $userB->id,
            (string) $product->id,
            (string) Str::uuid(),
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
            ->filter(fn($result) => str_starts_with($result, 'SUCCESS:'))
            ->count();

        $this->assertSame(
            1,
            $successCount,
            'Harus tepat satu checkout yang berhasil. Hasil: ' . json_encode($results)
        );

        $product->refresh();

        $this->assertSame(0, $product->stock);

        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseCount('order_items', 1);
    }
}
