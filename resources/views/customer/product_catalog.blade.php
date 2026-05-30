@extends('layouts.app')

@section('title', 'Product Catalog')

@section('content')
<div class="container py-5">
    <div class="row align-items-center mb-4">
        <div class="col-md-8">
            <h1 class="fw-bold">Katalog Produk</h1>
            <p class="text-secondary">Jelajahi koleksi produk terbaik kami yang dirancang untuk kebutuhan Anda.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="{{ route('shop') }}" class="btn btn-outline-primary">Lihat Semua</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6 col-xl-4">
            <div class="card product-card content-card h-100">
                <img src="https://via.placeholder.com/700x420?text=White+Shirt" class="card-img-top rounded-4" alt="White Shirt">
                <div class="card-body">
                    <h5 class="card-title">Classic White Shirt</h5>
                    <p class="card-text text-secondary">Shirt cotton premium dengan potongan modern.</p>
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <span class="fw-bold text-primary">Rp 199.000</span>
                        <div class="d-flex gap-2">
                            <a href="{{ route('product.detail', 1) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                            <form method="POST" action="{{ route('cart.add', 1) }}">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-sm btn-primary">Tambah</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-4">
            <div class="card product-card content-card h-100">
                <img src="https://via.placeholder.com/700x420?text=Blue+Jeans" class="card-img-top rounded-4" alt="Blue Jeans">
                <div class="card-body">
                    <h5 class="card-title">Blue Denim Jeans</h5>
                    <p class="card-text text-secondary">Denim nyaman dengan gaya kasual klasik.</p>
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <span class="fw-bold text-primary">Rp 299.000</span>
                        <div class="d-flex gap-2">
                            <a href="{{ route('product.detail', 2) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                            <form method="POST" action="{{ route('cart.add', 2) }}">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-sm btn-primary">Tambah</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-4">
            <div class="card product-card content-card h-100">
                <img src="https://via.placeholder.com/700x420?text=Leather+Wallet" class="card-img-top rounded-4" alt="Leather Wallet">
                <div class="card-body">
                    <h5 class="card-title">Leather Wallet</h5>
                    <p class="card-text text-secondary">Dompet kulit elegan dengan ruang kartu luas.</p>
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <span class="fw-bold text-primary">Rp 149.000</span>
                        <div class="d-flex gap-2">
                            <a href="{{ route('product.detail', 3) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                            <form method="POST" action="{{ route('cart.add', 3) }}">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-sm btn-primary">Tambah</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
