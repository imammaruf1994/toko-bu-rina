@extends('auth.layout')

@section('title', 'Detail Pesanan #' . $order->id . ' - Toko Bu Rina')

@section('content')

<div class="order-detail-wrapper">

    <div class="order-detail-header">
        <div>
            <div class="order-eyebrow">
                <i data-lucide="receipt" class="icon icon-sm"></i>
                INFORMASI PESANAN
            </div>
            <h1>Detail Pesanan</h1>
            <p>Nomor pesanan #{{ $order->id }}</p>
        </div>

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

        <span class="order-status {{ $statusStyles[$order->status] ?? 'status-pending' }}">
            <span class="status-dot"></span>
            {{ $statusLabels[$order->status] ?? ucfirst(str_replace('_', ' ', $order->status)) }}
        </span>
    </div>

    @if (session('success'))
        <div class="alert">
            <i data-lucide="check-circle" class="icon icon-sm" style="vertical-align:middle;"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="order-detail-grid">

        <div class="order-main-column">

            <section class="order-card">
                <div class="order-card-heading">
                    <div class="order-heading-icon">
                        <i data-lucide="package" class="icon"></i>
                    </div>
                    <div>
                        <h2>Produk yang Dibeli</h2>
                        <p>{{ $order->items->sum('quantity') }} item dalam pesanan ini</p>
                    </div>
                </div>

                @foreach ($order->items as $item)
                    <div class="order-item">
                        <div class="order-item-placeholder">
                            <i data-lucide="image" class="icon-lg"></i>
                            <span>No Photo</span>
                        </div>

                        <div class="order-item-info">
                            <h3>{{ $item->product_name }}</h3>
                            <p>
                                Rp{{ number_format($item->price, 0, ',', '.') }}
                                <span>× {{ $item->quantity }}</span>
                            </p>
                        </div>

                        <div class="order-item-subtotal">
                            Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                        </div>
                    </div>
                @endforeach

                <div class="order-total-row">
                    <span>Total Pembayaran</span>
                    <strong>Rp{{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                </div>
            </section>

            @if ($order->payment)
                <section class="order-card payment-success-card">
                    <div class="payment-success-icon">
                        <i data-lucide="check-circle" class="icon-lg"></i>
                    </div>

                    <div>
                        <h2>Pembayaran Berhasil</h2>
                        <p>Pesanan Anda telah dibayar.</p>
                        <div class="payment-reference">
                            Referensi: {{ $order->payment->payment_reference }}
                        </div>
                    </div>
                </section>

            @elseif ($order->status === 'pending_payment')
                <section class="order-card">
                    <div class="order-card-heading">
                        <div class="order-heading-icon">
                            <i data-lucide="wallet" class="icon"></i>
                        </div>
                        <div>
                            <h2>Pembayaran</h2>
                            <p>Selesaikan pembayaran sebelum batas waktu.</p>
                        </div>
                    </div>

                    <div class="payment-deadline">
                        <div>
                            <span class="deadline-label">Batas pembayaran</span>
                            <strong>{{ $order->expires_at->format('d M Y, H:i:s') }}</strong>
                        </div>
                        <i data-lucide="clock" class="icon-lg"></i>
                    </div>

                    @if ($order->expires_at->isFuture())
                        <form method="POST" action="{{ route('orders.pay', $order) }}">
                            @csrf

                            <button type="submit" class="btn btn-primary btn-block">
                                <i data-lucide="credit-card" class="icon icon-sm"></i>
                                Bayar Sekarang
                            </button>
                        </form>
                    @else
                        <div class="error">
                            Batas pembayaran telah berakhir. Pesanan tidak dapat dibayar lagi.
                        </div>
                    @endif
                </section>
            @endif

        </div>

        <aside class="order-side-column">
            <section class="order-card order-summary-card">
                <h2>Ringkasan Pesanan</h2>

                <div class="summary-row">
                    <span>Nomor Pesanan</span>
                    <strong>#{{ $order->id }}</strong>
                </div>

                <div class="summary-row">
                    <span>Tanggal Pesanan</span>
                    <strong>{{ $order->created_at->format('d M Y') }}</strong>
                </div>

                <div class="summary-row">
                    <span>Waktu</span>
                    <strong>{{ $order->created_at->format('H:i') }}</strong>
                </div>

                <div class="summary-divider"></div>

                <div class="summary-total">
                    <span>Total</span>
                    <strong>Rp{{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                </div>
            </section>

            <div class="order-help-card">
                <i data-lucide="info" class="icon"></i>
                <div>
                    <strong>Informasi Pesanan</strong>
                    <p>Simpan informasi pesanan ini sebagai referensi transaksi Anda.</p>
                </div>
            </div>
        </aside>

    </div>

    <div class="order-navigation">
        <a href="{{ route('orders.index') }}" class="btn btn-outline">
            <i data-lucide="arrow-left" class="icon icon-sm"></i>
            Riwayat Pesanan
        </a>

        <a href="{{ route('products.index') }}" class="btn btn-primary">
            <i data-lucide="shopping-bag" class="icon icon-sm"></i>
            Kembali ke Katalog
        </a>
    </div>

</div>

@endsection
