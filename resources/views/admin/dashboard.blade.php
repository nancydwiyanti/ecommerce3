@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container py-5">
    <div class="row g-4 align-items-center mb-4">
        <div class="col-lg-8">
            <h1 class="fw-bold display-6">Admin Dashboard</h1>
            <p class="text-secondary">Ringkasan ringkas untuk pengelolaan produk dan aktivitas toko Anda.</p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-lg">Tambah Produk</a>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card content-card h-100">
                <div class="card-body">
                    <p class="text-uppercase text-secondary small mb-2">Total Produk</p>
                    <h2 class="fw-bold">{{ $productCount }}</h2>
                    <p class="text-muted mb-0">Produk saat ini tersedia di katalog.</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card content-card h-100">
                <div class="card-body">
                    <p class="text-uppercase text-secondary small mb-2">Total Pengguna</p>
                    <h2 class="fw-bold">{{ $userCount }}</h2>
                    <p class="text-muted mb-0">Pengguna terdaftar di sistem.</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card content-card h-100">
                <div class="card-body">
                    <p class="text-uppercase text-secondary small mb-2">Katalog Produk</p>
                    <h2 class="fw-bold">Produk Aktif</h2>
                    <p class="text-muted mb-0">Kelola produk dan daftar.</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card content-card h-100">
                <div class="card-body">
                    <p class="text-uppercase text-secondary small mb-2">Kategori</p>
                    <h2 class="fw-bold">Kelola Kategori</h2>
                    <p class="text-muted mb-0">Buat dan ubah kategori produk.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card content-card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
                <div>
                    <h5 class="mb-2">Navigasi Admin</h5>
                    <p class="text-secondary mb-0">Akses cepat untuk mengelola produk, kategori, dan pengaturan toko.</p>
                </div>
                <div class="btn-group">
                    <a href="{{ route('admin.products.index') }}" class="btn btn-primary">Kelola Produk</a>
                    <a href="{{ route('admin.product_categories.index') }}" class="btn btn-outline-primary">Kategori</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
