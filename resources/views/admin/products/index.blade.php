@extends('layouts.app')

@section('title', 'Product Management')

@section('content')
<div class="container py-5">
    <div class="row align-items-center mb-4">
        <div class="col-md-8">
            <h1 class="fw-bold">Manajemen Produk</h1>
            <p class="text-secondary">Pantau dan kelola produk Anda dengan mudah melalui dashboard ini.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-lg">Tambah Produk Baru</a>
        </div>
    </div>

    <div class="card content-card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Classic White Shirt</td>
                            <td>Rp 199.000</td>
                            <td><span class="badge bg-success">25</span></td>
                            <td class="text-end">
                                <a href="{{ route('admin.products.edit', 1) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
