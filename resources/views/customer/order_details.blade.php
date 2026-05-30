@extends('layouts.app')

@section('title', 'Order Details')

@section('content')
<div class="container py-5">
    <div class="card content-card border-0 shadow-sm">
        <div class="card-body p-5">
            <div class="d-flex justify-content-between align-items-start mb-4">
                <div>
                    <h1 class="fw-bold">Detail Pesanan</h1>
                    <p class="text-secondary">Lihat status dan informasi lengkap pesanan Anda.</p>
                </div>
                <span class="badge bg-success py-2 px-3">Terkonfirmasi</span>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="border rounded-3 p-4 bg-white">
                        <h6 class="mb-3">Informasi Pelanggan</h6>
                        <p class="mb-1 text-secondary">Nama: John Doe</p>
                        <p class="mb-1 text-secondary">Email: john@example.com</p>
                        <p class="mb-0 text-secondary">Alamat: Jakarta, Indonesia</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="border rounded-3 p-4 bg-white">
                        <h6 class="mb-3">Detail Pengiriman</h6>
                        <p class="mb-1 text-secondary">Ekspedisi: JNE Reguler</p>
                        <p class="mb-1 text-secondary">Estimasi: 3-5 hari</p>
                        <p class="mb-0 text-secondary">Metode Pembayaran: Transfer Bank</p>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Jumlah</th>
                            <th class="text-end">Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Classic White Shirt</td>
                            <td>1</td>
                            <td class="text-end">Rp 199.000</td>
                        </tr>
                        <tr>
                            <td>Blue Denim Jeans</td>
                            <td>1</td>
                            <td class="text-end">Rp 299.000</td>
                        </tr>
                        <tr class="fw-bold">
                            <td colspan="2">Total</td>
                            <td class="text-end">Rp 498.000</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
