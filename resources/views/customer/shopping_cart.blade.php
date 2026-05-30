@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="container py-5">
    <h1 class="fw-bold mb-3">Keranjang Belanja</h1>
    <p class="text-secondary mb-4">Periksa item Anda sebelum melanjutkan ke pembayaran.</p>

    @if(empty($items))
        <div class="card content-card border-0 shadow-sm p-5 text-center">
            <h2 class="h5 mb-3">Keranjang Anda kosong</h2>
            <p class="text-secondary mb-4">Tambahkan produk dalam keranjang untuk melanjutkan pembelian.</p>
            <a href="{{ route('shop') }}" class="btn btn-primary">Kembali ke Shop</a>
        </div>
    @else
        <form method="POST" action="{{ route('cart.update') }}">
            @csrf
            <div class="card content-card border-0 shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Produk</th>
                                    <th>Jumlah</th>
                                    <th>Harga</th>
                                    <th class="text-end">Subtotal</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($items as $item)
                                    <tr>
                                        <td>
                                            <strong>{{ $item->product->name }}</strong>
                                            <p class="text-secondary mb-0">Rp {{ number_format($item->product->price, 0, ',', '.') }}</p>
                                        </td>
                                        <td>
                                            <input type="number" name="quantities[{{ $item->product->id }}]" class="form-control" value="{{ $item->quantity }}" min="1">
                                        </td>
                                        <td>Rp {{ number_format($item->product->price, 0, ',', '.') }}</td>
                                        <td class="text-end">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                        <td class="text-end">
                                            <button type="submit" form="remove-item-{{ $item->product->id }}" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 gap-3">
                <button type="submit" class="btn btn-outline-primary btn-lg">Perbarui Keranjang</button>
                <div class="text-end">
                    <p class="text-secondary mb-1">Total</p>
                    <h4 class="fw-bold">Rp {{ number_format($total, 0, ',', '.') }}</h4>
                    <a href="{{ route('checkout.index') }}" class="btn btn-primary btn-lg mt-2">Lanjut ke Checkout</a>
                </div>
            </div>
        </form>

        @foreach($items as $item)
            <form id="remove-item-{{ $item->product->id }}" method="POST" action="{{ route('cart.remove', $item->product) }}" class="d-none">
                @csrf
                @method('DELETE')
            </form>
        @endforeach
    @endif
</div>
@endsection
