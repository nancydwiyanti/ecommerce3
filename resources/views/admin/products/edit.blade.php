@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
<div class="container py-5">
    <div class="card content-card border-0 shadow-sm">
        <div class="card-body p-5">
            <div class="mb-4">
                <h1 class="fw-bold">Perbarui Produk</h1>
                <p class="text-secondary">Ubah detail produk untuk memastikan informasi terbaru selalu tampil.</p>
            </div>
            <form>
                <div class="row g-4">
                    <div class="col-12 col-md-6">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" class="form-control form-control-lg" value="Classic White Shirt">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Harga</label>
                        <input type="text" class="form-control form-control-lg" value="199000">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control form-control-lg" rows="4">A comfortable cotton shirt with a timeless design.</textarea>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Stok</label>
                        <input type="number" class="form-control form-control-lg" value="25">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Gambar</label>
                        <input type="text" class="form-control form-control-lg" value="images/products/shirt-white.jpg">
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary btn-lg">Perbarui Produk</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
