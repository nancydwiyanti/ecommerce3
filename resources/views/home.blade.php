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
                  <img src="{{ asset('images/products/' . $product->image) }}"
                        class="card-img-top product-image"
                        alt="{{ $product->name }}">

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
