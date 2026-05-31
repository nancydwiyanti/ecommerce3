@extends('layouts.app')

@section('title', 'Shop')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start mb-4 gap-3">
        <div>
            <h1 class="shop-title">Koleksi Premium</h1>
                <p class="shop-subtitle">
                    Temukan fashion pilihan dengan kualitas terbaik dan desain elegan untuk setiap gaya hidup.
                </p>
        </div>
        @auth
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Admin Dashboard</a>
        @endauth
    </div>

    <div class="row g-4">
        @forelse($products as $product)
            <div class="col-md-6 col-xl-4">
                <div class="card product-card h-100 border-0">
                    <img src="{{ asset('images/products/' . $product->image) }}"        class="card-img-top product-image" 
                    alt="{{ $product->name }}">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p>{{ $product->image }}</p>
                        <p class="card-text text-secondary">{{ Str::limit($product->description, 90) }}</p>
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fs-5 text-primary fw-semibold">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                <span class="badge rounded-pill bg-light text-dark">Stok {{ $product->stock }}</span>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('product.detail', $product->id) }}" class="btn btn-outline-secondary flex-fill">Lihat Detail</a>
                                <form method="POST" action="{{ route('cart.add', $product) }}" class="d-flex" style="gap:.5rem;">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-primary">Tambah</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning">Belum ada produk tersedia.</div>
            </div>
        @endforelse
    </div>

    <div class="mt-5 d-flex justify-content-center">
        {{ $products->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
