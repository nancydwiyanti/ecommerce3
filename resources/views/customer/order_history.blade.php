@extends('layouts.app')

@section('title', 'Order History')

@section('content')
<div class="container py-5">
    <div class="row align-items-center mb-4">
        <div class="col-md-8">
            <h1 class="fw-bold">Riwayat Pesanan</h1>
            <p class="text-secondary">Lihat kembali pesanan yang telah Anda selesaikan sebelumnya.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card content-card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="fw-bold">#INV-1024</h5>
                            <p class="mb-0 text-secondary">24 Mei 2026</p>
                        </div>
                        <span class="badge bg-success">Selesai</span>
                    </div>
                    <p class="text-secondary mb-3">Total Rp 498.000</p>
                    <a href="{{ route('customer.order_details') }}" class="btn btn-outline-primary btn-sm">Lihat Detail</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card content-card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="fw-bold">#INV-1009</h5>
                            <p class="mb-0 text-secondary">10 Mei 2026</p>
                        </div>
                        <span class="badge bg-secondary">Dikirim</span>
                    </div>
                    <p class="text-secondary mb-3">Total Rp 299.000</p>
                    <a href="{{ route('customer.order_details') }}" class="btn btn-outline-primary btn-sm">Lihat Detail</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
