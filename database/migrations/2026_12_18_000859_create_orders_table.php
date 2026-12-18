<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('status', 30)
                ->default('pending_payment');

            $table->unsignedBigInteger('total_amount');

            $table->string('idempotency_key', 64);

            $table->timestamp('expires_at');

            $table->timestamp('paid_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['user_id', 'idempotency_key'],
                'orders_user_idempotency_unique'
            );

            $table->index(['status', 'expires_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};