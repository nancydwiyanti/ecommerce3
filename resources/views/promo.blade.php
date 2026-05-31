@extends('layouts.app')

@section('title', 'Promo')

@section('content')
<div class="container py-5">

    <div class="text-center mb-5">
        <h1 class="fw-bold">Promo Spesial DWYORA</h1>
        <p class="text-secondary">
            Nikmati penawaran terbaik untuk produk pilihan kami.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <h3 class="text-primary">50% OFF</h3>
                    <p>Diskon hingga 50% untuk produk fashion pilihan.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <h3 class="text-success">Gratis Ongkir</h3>
                    <p>Pembelian minimal Rp 300.000 ke seluruh Indonesia.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <h3 class="text-warning">Bonus Voucher</h3>
                    <p>Dapatkan voucher Rp 50.000 untuk pembelian berikutnya.</p>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection