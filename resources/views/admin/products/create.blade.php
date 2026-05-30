@extends('layouts.app')

@section('title', 'Create Product')

@section('content')
<div class="container py-5">
    <div class="card content-card border-0 shadow-sm">
        <div class="card-body p-5">
            <div class="mb-4">
                <h1 class="fw-bold">Tambah Produk Baru</h1>
                <p class="text-secondary">Isi detail produk untuk memperluas katalog toko online Anda.</p>
            </div>
            <form>
                <div class="row g-4">
                    <div class="col-12 col-md-6">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" class="form-control form-control-lg" placeholder="Masukkan nama produk">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Harga</label>
                        <input type="text" class="form-control form-control-lg" placeholder="Rp 0">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control form-control-lg" rows="4" placeholder="Deskripsi produk"></textarea>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Stok</label>
                        <input type="number" class="form-control form-control-lg" value="0">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Gambar</label>
                        <input type="text" class="form-control form-control-lg" placeholder="URL atau path gambar">
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary btn-lg">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
