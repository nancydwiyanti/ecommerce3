@extends('layouts.app')

@section('title', 'Create Product Category')

@section('content')
<div class="container py-5">
    <div class="card content-card border-0 shadow-sm">
        <div class="card-body p-5">
            <div class="mb-4">
                <h1 class="fw-bold">Buat Kategori Baru</h1>
                <p class="text-secondary">Tambahkan kategori untuk membantu pelanggan menemukan produk dengan cepat.</p>
            </div>
            <form>
                <div class="mb-4">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" class="form-control form-control-lg" placeholder="Masukkan nama kategori">
                </div>
                <div class="mb-4">
                    <label class="form-label">Deskripsi</label>
                    <textarea class="form-control form-control-lg" rows="4" placeholder="Deskripsi singkat kategori"></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-lg">Simpan Kategori</button>
            </form>
        </div>
    </div>
</div>
@endsection
