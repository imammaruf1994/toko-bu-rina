@extends('auth.layout')

@section('title', 'Katalog Produk - Toko Bu Rina')

@section('content')

    @if (session('success'))
        <div class="alert">
            <i data-lucide="check-circle" class="icon icon-sm" style="vertical-align:middle;"></i>
            {{ session('success') }}
        </div>
    @endif

    <section class="catalog-hero">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:13px;color:var(--primary);font-weight:700;font-size:12px;">
            <i data-lucide="sparkles" class="icon icon-sm"></i>
            SELAMAT DATANG DI TOKO BU RINA
        </div>

        <h1>Produk Pilihan untuk Anda</h1>
        <p>
            Temukan kaos dan totebag sablon berkualitas dengan desain
            menarik untuk kebutuhan sehari-hari.
        </p>
    </section>

    @auth
        <div style="display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap;margin-bottom:28px;">
            <div>
                <div style="font-weight:700;">Halo, {{ auth()->user()->name }}!</div>
                <div style="font-size:12px;color:var(--muted);">Selamat berbelanja kembali.</div>
            </div>

            <div style="display:flex;gap:9px;flex-wrap:wrap;">
                <a href="{{ route('orders.index') }}" class="btn btn-outline">
                    <i data-lucide="clipboard-list" class="icon icon-sm"></i>
                    Pesanan Saya
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline">
                        <i data-lucide="log-out" class="icon icon-sm"></i>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    @endauth

    <div class="section-heading">
        <div>
            <h2>Produk Kami</h2>
            <div class="product-count">Pilihan produk Toko Bu Rina</div>
        </div>

        <span class="product-count">
            {{ $products->total() }} produk
        </span>
    </div>

    <div class="product-grid">
        @forelse ($products as $product)

            <article class="product-card">
                <div class="product-photo-placeholder">
                    <span>
                        <i data-lucide="image" class="icon icon-sm"></i>
                        No Photo
                    </span>
                </div>

                <h3>{{ $product->name }}</h3>

                <div class="product-price">
                    Rp{{ number_format($product->price, 0, ',', '.') }}
                </div>

                <div class="product-stock">
                    @if ($product->stock > 0)
                        <i data-lucide="package-check" class="icon icon-sm" style="color:var(--primary);"></i>
                        Stok tersedia: {{ $product->stock }}
                    @else
                        <i data-lucide="package-x" class="icon icon-sm" style="color:var(--danger);"></i>
                        <span style="color:var(--danger);">Stok habis</span>
                    @endif
                </div>

                @if ($product->stock > 0)
                    @auth
                        <a href="{{ route('checkout.create', $product) }}" class="btn btn-primary btn-block">
                            <i data-lucide="shopping-cart" class="icon icon-sm"></i>
                            Checkout
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-block">
                            <i data-lucide="log-in" class="icon icon-sm"></i>
                            Login untuk Checkout
                        </a>
                    @endauth
                @else
                    <button type="button" class="btn btn-outline btn-block" disabled>
                        Stok Habis
                    </button>
                @endif
            </article>

        @empty
            <div class="empty-state" style="grid-column:1/-1;">
                <i data-lucide="package-open" class="icon-lg"></i>
                <h3>Belum Ada Produk</h3>
                <p>Produk akan segera tersedia di toko kami.</p>
            </div>
        @endforelse
    </div>

    @if ($products->hasPages())
        <div class="catalog-pagination">
            {{ $products->links() }}
        </div>
    @endif

@endsection
