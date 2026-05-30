@extends('layouts.app')

@section('title', 'Edit Product Category')

@section('content')
<div class="container py-5">
    <div class="card content-card border-0 shadow-sm">
        <div class="card-body p-5">
            <div class="mb-4">
                <h1 class="fw-bold">Edit Kategori Produk</h1>
                <p class="text-secondary">Perbarui detail kategori untuk menjaga katalog tetap konsisten.</p>
            </div>
            <form>
                <div class="mb-4">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" class="form-control form-control-lg" value="Fashion">
                </div>
                <div class="mb-4">
                    <label class="form-label">Deskripsi</label>
                    <textarea class="form-control form-control-lg" rows="4">Produk pakaian dan aksesori gaya.</textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-lg">Perbarui Kategori</button>
            </form>
        </div>
    </div>
</div>
@endsection
