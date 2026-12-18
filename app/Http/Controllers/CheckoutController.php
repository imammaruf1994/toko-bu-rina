<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CheckoutService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function create(Product $product)
    {
        abort_if($product->stock < 1, 404, 'Produk sedang habis.');

        return view('checkout.create', [
            'product' => $product,
            'idempotencyKey' => (string) Str::uuid(),
        ]);
    }

    public function store(
        Request $request,
        CheckoutService $checkoutService
    ) {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000'],
            'idempotency_key' => ['required', 'uuid'],
        ]);

        $order = $checkoutService->checkout(
            (int) $request->user()->id,
            (int) $validated['product_id'],
            (int) $validated['quantity'],
            $validated['idempotency_key']
        );

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Pesanan berhasil dibuat. Silakan lakukan pembayaran.');
    }
}