@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="card content-card border-0 shadow-sm p-4">
        <div class="row g-4 align-items-center">
            <div class="col-md-6">
                <img src="https://via.placeholder.com/800x560?text=Product+Image" class="img-fluid rounded-4" alt="Product">
            </div>
            <div class="col-md-6">
                <h1 class="fw-bold">Nama Produk Contoh</h1>
                <p class="text-secondary mb-3">Deskripsi singkat produk contoh untuk halaman detail.</p>
                <div class="d-flex align-items-center gap-3 mb-4">
                    <span class="h4 text-primary fw-bold">Rp 199.000</span>
                    <span class="badge bg-light text-dark">Stok 10</span>
                </div>
                <form method="POST" action="#" class="d-flex gap-3 align-items-center">
                    @csrf
                    <div style="width:110px;"><input type="number" name="quantity" value="1" min="1" class="form-control"></div>
                    <button class="btn btn-primary">Tambah ke Keranjang</button>
                    <a href="{{ route('checkout.index') }}" class="btn btn-outline-secondary">Checkout</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
