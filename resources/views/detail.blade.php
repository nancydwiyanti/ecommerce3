@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="container py-5">
    <div class="row g-4 align-items-center">
        <div class="col-lg-6">
            <div class="card product-card border-0 shadow-lg overflow-hidden">
                @if($product->name == 'Classic White Shirt')
                    <img src="{{ asset('images/products/Classic White Shirt.webp') }}" class="img-fluid rounded product-detail-image">
                @elseif($product->name == 'Blue Denim Jeans')
                    <img src="{{ asset('images/products/Blue Denim Jeans.jpg') }}" class="img-fluid rounded product-detail-image">
                @elseif($product->name == 'Leather Wallet')
                    <img src="{{ asset('images/products/Leather Wallet.jpg') }}" class="img-fluid rounded product-detail-image">
                @elseif($product->name == 'Running Sneakers')
                    <img src="{{ asset('images/products/Running Sneakers.webp') }}" class="img-fluid rounded product-detail-image">
                @elseif($product->name == 'Smartwatch Series 5')
                    <img src="{{ asset('images/products/Smartwatch Series 5.webp') }}" class="img-fluid rounded product-detail-image">
                @endif
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card content-card border-0 shadow-sm p-4">
                <div class="card-body">
                    <h1 class="fw-bold">{{ $product->name }}</h1>
                    <p class="text-secondary mb-4">{{ $product->description }}</p>

                    <div class="d-flex align-items-center gap-3 mb-4">
                        <span class="h3 text-primary fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        <span class="badge bg-light text-dark">Stok {{ $product->stock }}</span>
                    </div>

                    <ul class="list-unstyled mb-4 text-secondary">
                        <li><strong>Material:</strong> High-quality fabric</li>
                        <li><strong>Kondisi:</strong> Baru</li>
                        <li><strong>Pengiriman:</strong> Estimasi 3-5 hari</li>
                    </ul>

                    <form method="POST" action="{{ route('cart.add', $product) }}" class="d-flex gap-3 align-items-center">
                        @csrf
                        <div style="width:120px;">
                            <input type="number" name="quantity" value="1" min="1" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg">Tambah ke Keranjang</button>
                        <a href="{{ route('checkout.index') }}" class="btn btn-outline-secondary btn-lg">Checkout</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
