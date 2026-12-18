<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\DB;

class ExpiredOrderService
{
    public function cancelExpiredOrders(): int
    {
        $cancelledCount = 0;

        Order::query()
            ->where('status', 'pending_payment')
            ->where('expires_at', '<=', now())
            ->select('id')
            ->chunkById(100, function ($orders) use (&$cancelledCount) {
                foreach ($orders as $item) {
                    $wasCancelled = DB::transaction(function () use ($item) {
                        $order = Order::whereKey($item->id)
                            ->lockForUpdate()
                            ->first();

                        if (
                            !$order ||
                            $order->status !== 'pending_payment' ||
                            $order->expires_at->isFuture()
                        ) {
                            return false;
                        }

                        $items = $order->items()
                            ->orderBy('product_id')
                            ->get();

                        foreach ($items as $orderItem) {
                            $product = $orderItem->product()
                                ->lockForUpdate()
                                ->first();

                            if ($product) {
                                $product->increment('stock', $orderItem->quantity);
                            }
                        }

                        $order->update([
                            'status' => 'cancelled',
                        ]);

                        return true;
                    }, 5);

                    if ($wasCancelled) {
                        $cancelledCount++;
                    }
                }
            });

        return $cancelledCount;
    }
}
