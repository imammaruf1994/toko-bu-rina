@extends('auth.layout')

@section('title', 'Checkout - Toko Bu Rina')

@section('content')
<div class="checkout-wrapper">

    <h1 class="checkout-title">Checkout Produk</h1>
    <p class="checkout-subtitle">
        Periksa produk dan tentukan jumlah pembelian Anda.
    </p>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="checkout-grid">

        <section class="checkout-card">
            <h2>Ringkasan Produk</h2>

            <div class="checkout-product">
                <div class="checkout-product-name">
                    {{ $product->name }}
                </div>

                <div class="checkout-info">
                    <span>Harga satuan</span>
                    <strong>Rp{{ number_format($product->price, 0, ',', '.') }}</strong>
                </div>

                <div class="checkout-info">
                    <span>Stok tersedia</span>
                    <strong>{{ $product->stock }} unit</strong>
                </div>

                <div class="checkout-price">
                    Rp{{ number_format($product->price, 0, ',', '.') }}
                </div>
                <div style="font-size:12px;color:var(--muted);">
                    Harga per produk
                </div>
            </div>

            <div class="checkout-note">
                <i data-lucide="info" class="icon icon-sm" style="vertical-align:middle;"></i>
                Pastikan jumlah pembelian sesuai kebutuhan Anda.
            </div>
        </section>

        <section class="checkout-card">
            <h2>Detail Pembelian</h2>

            <form
                class="checkout-form"
                action="{{ route('checkout.store') }}"
                method="POST"
            >
                @csrf

                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="idempotency_key" value="{{ $idempotencyKey }}">

                <div class="form-group">
                    <label for="quantity">Jumlah pembelian</label>

                    <input
                        type="number"
                        id="quantity"
                        name="quantity"
                        min="1"
                        max="1000"
                        value="{{ old('quantity', 1) }}"
                        required
                    >

                    @error('quantity')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    <i data-lucide="shopping-bag" class="icon icon-sm"></i>
                    Buat Pesanan
                </button>
            </form>

            <div style="margin-top:17px;font-size:12px;color:var(--muted);text-align:center;">
                Pesanan akan dibuat dengan batas pembayaran sesuai ketentuan toko.
            </div>
        </section>

    </div>

    <a href="{{ route('products.index') }}" class="checkout-back">
        <i data-lucide="arrow-left" class="icon icon-sm"></i>
        Kembali ke katalog
    </a>

</div>
@endsection
