<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function store(
        Request $request,
        Order $order,
        PaymentService $paymentService
    ) {
        $paymentService->pay(
            (int) $request->user()->id,
            (int) $order->id
        );

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Pembayaran berhasil. Pesanan Anda sudah lunas.');
    }
}