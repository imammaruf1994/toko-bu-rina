<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class CheckoutService
{
    public function checkout(
        int $userId,
        int $productId,
        int $quantity,
        string $idempotencyKey
    ): Order {
        if ($quantity < 1) {
            throw ValidationException::withMessages([
                'quantity' => 'Jumlah pembelian minimal 1.',
            ]);
        }

        if (! Str::isUuid($idempotencyKey)) {
            throw ValidationException::withMessages([
                'idempotency_key' => 'Kunci checkout tidak valid.',
            ]);
        }

        return DB::transaction(function () use (
            $userId,
            $productId,
            $quantity,
            $idempotencyKey
        ) {

            // Serialisasi checkout untuk pembeli yang sama.
            User::whereKey($userId)
                ->lockForUpdate()
                ->firstOrFail();

            // Periksa apakah idempotency key sudah pernah digunakan.
            $existingOrder = Order::where('user_id', $userId)
                ->where('idempotency_key', $idempotencyKey)
                ->first();

            if ($existingOrder) {
                $existingItems = $existingOrder->items()->get();

                $sameRequest = $existingItems->count() === 1
                    && (int) $existingItems->first()->product_id === $productId
                    && (int) $existingItems->first()->quantity === $quantity;

                if (! $sameRequest) {
                    throw ValidationException::withMessages([
                        'idempotency_key' => 'Kunci checkout sudah digunakan untuk permintaan dengan detail berbeda.',
                    ]);
                }

                return $existingOrder;
            }

            // Kunci produk agar pembelian bersamaan tidak
            // menyebabkan stok terjual melebihi persediaan.
            $product = Product::whereKey($productId)
                ->lockForUpdate()
                ->first();

            if (! $product) {
                throw ValidationException::withMessages([
                    'product_id' => 'Produk tidak ditemukan.',
                ]);
            }

            if ($product->stock < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok {$product->name} tidak mencukupi. Stok tersedia: {$product->stock}.",
                ]);
            }

            $totalAmount = $product->price * $quantity;

            // Kurangi stok satu kali saat checkout.
            $product->decrement('stock', $quantity);

            // Buat pesanan.
            $order = Order::create([
                'user_id' => $userId,
                'status' => 'pending_payment',
                'total_amount' => $totalAmount,
                'idempotency_key' => $idempotencyKey,
                'expires_at' => now()->addMinutes(15),
            ]);

            // Simpan snapshot produk saat transaksi.
            $order->items()->create([
                'product_id' => $product->id,
                'product_name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
                'subtotal' => $totalAmount,
            ]);

            return $order;
        }, 5);
    }
}
