@extends('auth.layout')

@section('title', 'Riwayat Pesanan - Toko Bu Rina')

@section('content')

<div class="orders-wrapper">

    <div class="orders-header">
        <h1>Riwayat Pesanan</h1>
        <p>Lihat status dan informasi seluruh pesanan Anda.</p>
    </div>

    @if (session('success'))
        <div class="alert">
            <i data-lucide="check-circle" class="icon icon-sm" style="vertical-align:middle;"></i>
            {{ session('success') }}
        </div>
    @endif

    @if ($orders->count())
        <div class="orders-list">

            @foreach ($orders as $order)
                @php
                    $statusStyles = [
                        'paid' => 'status-paid',
                        'pending_payment' => 'status-pending',
                        'cancelled' => 'status-cancelled',
                    ];

                    $statusLabels = [
                        'paid' => 'Lunas',
                        'pending_payment' => 'Menunggu Pembayaran',
                        'cancelled' => 'Dibatalkan',
                    ];
                @endphp

                <article class="order-history-card">

                    <div class="history-card-top">
                        <div class="history-order-number">
                            <div class="history-order-icon">
                                <i data-lucide="receipt" class="icon"></i>
                            </div>

                            <div>
                                Pesanan #{{ $order->id }}
                                <div class="history-order-date">
                                    {{ $order->created_at->format('d M Y, H:i') }}
                                </div>
                            </div>
                        </div>

                        <span class="order-status {{ $statusStyles[$order->status] ?? 'status-pending' }}">
                            <span class="status-dot"></span>
                            {{ $statusLabels[$order->status] ?? ucfirst(str_replace('_', ' ', $order->status)) }}
                        </span>
                    </div>

                    <div class="history-card-body">
                        <div>
                            <span class="history-info-label">Total Pembayaran</span>
                            <div class="history-info-value total">
                                Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                            </div>
                        </div>

                        <div>
                            <span class="history-info-label">Jumlah Item</span>
                            <div class="history-info-value">
                                {{ $order->items->sum('quantity') }} item
                            </div>
                        </div>

                        <div>
                            <span class="history-info-label">Nomor Pesanan</span>
                            <div class="history-info-value">
                                #{{ $order->id }}
                            </div>
                        </div>
                    </div>

                    <div class="history-card-actions">
                        @if ($order->status === 'pending_payment')
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-primary">
                                <i data-lucide="credit-card" class="icon icon-sm"></i>
                                Lanjutkan Pembayaran
                            </a>
                        @else
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-outline">
                                <i data-lucide="eye" class="icon icon-sm"></i>
                                Lihat Detail
                            </a>
                        @endif
                    </div>

                </article>
            @endforeach

        </div>

        <div class="orders-pagination">
            {{ $orders->links() }}
        </div>

    @else
        <div class="history-empty">
            <div class="history-empty-icon">
                <i data-lucide="shopping-bag" class="icon-lg"></i>
            </div>

            <h2>Belum Ada Pesanan</h2>
            <p>Anda belum melakukan pemesanan produk di Toko Bu Rina.</p>

            <a href="{{ route('products.index') }}" class="btn btn-primary">
                <i data-lucide="store" class="icon icon-sm"></i>
                Mulai Belanja
            </a>
        </div>
    @endif

    <div style="margin-top:22px;">
        <a href="{{ route('products.index') }}" class="checkout-back">
            <i data-lucide="arrow-left" class="icon icon-sm"></i>
            Kembali ke Katalog
        </a>
    </div>

</div>

@endsection
