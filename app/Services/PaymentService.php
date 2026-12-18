<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\Access\AuthorizationException;

class PaymentService
{
    public function pay(int $userId, int $orderId): Payment
    {
        return DB::transaction(function () use ($userId, $orderId) {

            // Kunci pesanan agar pembayaran bersamaan
            // diproses secara berurutan.
            $order = Order::whereKey($orderId)
                ->lockForUpdate()
                ->firstOrFail();

            // Pastikan pesanan milik pembeli yang login.
            if ((int) $order->user_id !== $userId) {
                throw new AuthorizationException(
                    'Anda tidak memiliki akses ke pesanan ini.'
                );
            }

            // Jika pembayaran sudah ada, kembalikan
            // pembayaran sebelumnya.
            $existingPayment = Payment::where('order_id', $order->id)
                ->first();

            if ($existingPayment) {
                return $existingPayment;
            }

            // Pesanan harus menunggu pembayaran.
            if ($order->status !== 'pending_payment') {
                throw ValidationException::withMessages([
                    'payment' => 'Pesanan ini tidak dapat dibayar.',
                ]);
            }

            // Periksa batas waktu pembayaran.
            if ($order->expires_at->isPast()) {
                throw ValidationException::withMessages([
                    'payment' => 'Batas waktu pembayaran telah berakhir.',
                ]);
            }

            // Buat catatan pembayaran.
            $payment = Payment::create([
                'order_id' => $order->id,
                'amount' => $order->total_amount,
                'status' => 'paid',
                'payment_reference' => (string) Str::uuid(),
                'paid_at' => now(),
            ]);

            // Ubah status pesanan menjadi lunas.
            $order->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            return $payment;

        }, 5);
    }
}
