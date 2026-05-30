@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="container">
    <div class="row mb-5">
        <div class="col-12">
            <div class="hero-banner">
            <img src="{{ asset('images/banner-dwyora.png') }}"
                 alt="DWYORA Banner"
                 class="img-fluid w-100 rounded-4 shadow-lg">
            </div>
        </div>
    </div>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div class="section-title">
            <h2 class="h4 mb-0">Produk Terbaru</h2>
        </div>
        <a href="{{ route('shop') }}" class="text-decoration-none text-primary">Lihat Semua Produk →</a>
    </div>

    <div class="row g-4">
        @forelse($products as $product)
            <div class="col-md-6 col-xl-3">
                <div class="card product-card h-100 content-card">
                  @if($product->name == 'Classic White Shirt')
                    <img src="{{ asset('images/products/Classic White Shirt.webp') }}" class="card-img-top">
                  @elseif($product->name == 'Blue Denim Jeans')
                    <img src="{{ asset('images/products/Blue Denim Jeans.jpg') }}" class="card-img-top">
                  @elseif($product->name == 'Leather Wallet')
                    <img src="{{ asset('images/products/Leather Wallet.jpg') }}" class="card-img-top">
                  @elseif($product->name == 'Running Sneakers')
                    <img src="{{ asset('images/products/Running Sneakers.webp') }}" class="card-img-top">
                  @elseif($product->name == 'Smartwatch Series 5')
                    <img src="{{ asset('images/products/Smartwatch Series 5.webp') }}" class="card-img-top">
                  @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text text-secondary">{{ Str::limit($product->description, 72) }}</p>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <span class="fw-bold text-primary">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            <a href="{{ route('product.detail', $product->id) }}" class="btn btn-sm btn-primary">Detail</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning">Tidak ada produk terbaru untuk ditampilkan.</div>
            </div>
        @endforelse
    </div>
</div>
@endsection
