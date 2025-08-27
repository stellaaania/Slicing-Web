@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-3">Detail Produk</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <h4>{{ $product->name }}</h4>
            <p>{{ $product->description ?? '-' }}</p>
            <p><strong>Harga:</strong> Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            <p><strong>Stok:</strong> {{ $product->stock }}</p>

            @if($product->image)
                <img src="{{ asset('storage/'.$product->image) }}" 
                     alt="{{ $product->name }}" 
                     class="img-fluid rounded mt-3" style="max-width: 300px;">
            @else
                <p class="text-muted">Tidak ada gambar produk.</p>
            @endif
        </div>
    </div>

    <a href="{{ route('products.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection
