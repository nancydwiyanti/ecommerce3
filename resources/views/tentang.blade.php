@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<div class="container py-5">

    <div class="text-center mb-5">
        <h1 class="fw-bold">Tentang DWYORA</h1>
        <p class="text-secondary">
            Fashion modern dengan kualitas premium dan pengalaman belanja elegan.
        </p>
    </div>

    <div class="row align-items-center">

        <div class="col-lg-6">
            <img src="{{ asset('images/banner-dwyora.png') }}"
                 class="img-fluid rounded-4 shadow"
                 alt="DWYORA">
        </div>

        <div class="col-lg-6">
            <h2 class="fw-bold mb-3">Siapa Kami?</h2>

            <p class="text-secondary">
                DWYORA adalah platform ecommerce yang menyediakan produk fashion
                berkualitas tinggi dengan desain modern dan elegan.
            </p>

            <p class="text-secondary">
                Kami berkomitmen memberikan pengalaman belanja yang aman,
                nyaman, dan terpercaya untuk seluruh pelanggan di Indonesia.
            </p>

            <div class="mt-4">
                <div>✔ Produk Original</div>
                <div>✔ Pembayaran Aman</div>
                <div>✔ Gratis Ongkir Tertentu</div>
                <div>✔ Customer Support Responsif</div>
            </div>
        </div>

    </div>
</div>
@endsection