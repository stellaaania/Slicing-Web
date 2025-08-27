@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-3">Daftar Produk</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('products.create') }}" class="btn btn-primary mb-3">Tambah Produk</a>

    <div class="row">
        @forelse ($products as $p)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    @if($p->image)
                        <img src="{{ asset('storage/'.$p->image) }}" class="card-img-top" alt="{{ $p->name }}">
                    @else
                        <img src="https://via.placeholder.com/300x200?text=No+Image" class="card-img-top" alt="No Image">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $p->name }}</h5>
                        <p class="card-text text-muted">Rp {{ number_format($p->price, 0, ',', '.') }}</p>
                        <p class="card-text"><small>Stok: {{ $p->stock }}</small></p>
                        <a href="{{ route('products.show', $p->id) }}" class="btn btn-info btn-sm">Detail</a>
                        <a href="{{ route('products.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('products.destroy', $p->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada produk.</p>
        @endforelse
    </div>
</div>
@endsection
