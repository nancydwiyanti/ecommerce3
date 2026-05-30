@extends('layouts.app')

@section('title', 'Product Category Management')

@section('content')
<div class="container py-5">
    <div class="row align-items-center mb-4">
        <div class="col-md-8">
            <h1 class="fw-bold">Manajemen Kategori Produk</h1>
            <p class="text-secondary">Buat, edit, dan atur kategori untuk memudahkan navigasi produk.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="{{ route('admin.product_categories.create') }}" class="btn btn-primary btn-lg">Buat Kategori Baru</a>
        </div>
    </div>

    <div class="card content-card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Fashion</td>
                            <td>Produk pakaian dan aksesori gaya.</td>
                            <td class="text-end">
                                <a href="{{ route('admin.product_categories.edit', 1) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
