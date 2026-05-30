@extends('layouts.app')

@section('title', 'Checkout Process')

@section('content')
<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card content-card border-0 shadow-sm">
                <div class="card-body p-5">
                    <h1 class="fw-bold mb-3">Checkout</h1>
                    <p class="text-secondary mb-4">Lengkapi informasi pengiriman untuk memproses pesanan Anda.</p>

                    <form method="POST" action="{{ route('checkout.process') }}">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control form-control-lg @error('name') is-invalid @enderror" placeholder="Nama penerima">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Alamat Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control form-control-lg @error('email') is-invalid @enderror" placeholder="email@contoh.com">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Alamat Pengiriman</label>
                            <textarea name="address" class="form-control form-control-lg @error('address') is-invalid @enderror" rows="3" placeholder="Alamat lengkap">{{ old('address') }}</textarea>
                            @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Kota</label>
                                <input type="text" name="city" value="{{ old('city') }}" class="form-control form-control-lg @error('city') is-invalid @enderror" placeholder="Kota">
                                @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kode Pos</label>
                                <input type="text" name="postal_code" value="{{ old('postal_code') }}" class="form-control form-control-lg @error('postal_code') is-invalid @enderror" placeholder="Kode pos">
                                @error('postal_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">Bayar Sekarang</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card content-card border-0 shadow-sm p-4">
                <h5 class="fw-bold mb-3">Ringkasan Pesanan</h5>
                @foreach($items as $item)
                    <div class="d-flex justify-content-between mb-3">
                        <div>
                            <strong>{{ $item->product->name }}</strong>
                            <p class="text-secondary mb-0">Qty: {{ $item->quantity }}</p>
                        </div>
                        <strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong>
                    </div>
                @endforeach
                <hr>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold">Total</span>
                    <strong class="fs-4">Rp {{ number_format($total, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
