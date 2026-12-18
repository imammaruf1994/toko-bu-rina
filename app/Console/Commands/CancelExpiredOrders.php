<?php

namespace App\Console\Commands;

use App\Services\ExpiredOrderService;
use Illuminate\Console\Command;

class CancelExpiredOrders extends Command
{
    protected $signature = 'orders:cancel-expired';

    protected $description = 'Membatalkan pesanan kedaluwarsa dan mengembalikan stok produk';

    public function handle(ExpiredOrderService $service): int
    {
        $count = $service->cancelExpiredOrders();

        $this->info("Berhasil membatalkan {$count} pesanan kedaluwarsa.");

        return self::SUCCESS;
    }
}