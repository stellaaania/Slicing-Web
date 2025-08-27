@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 bg-dark text-white min-vh-100 p-3">
            <h4 class="mb-4">Stecu Fashion</h4>
            <ul class="nav flex-column">
                <li class="nav-item"><a href="{{ url('/dashboard') }}" class="nav-link text-white">Dashboard</a></li>
                <li class="nav-item"><a href="{{ url('/products') }}" class="nav-link text-white">Produk</a></li>
                <li class="nav-item"><a href="{{ url('/orders') }}" class="nav-link text-white">Pesanan</a></li>
                <li class="nav-item"><a href="{{ url('/users') }}" class="nav-link text-white">Pengguna</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-4">
            <h2 class="mb-4">Dashboard</h2>

            <div class="row">
                <div class="col-md-3">
                    <div class="card shadow-sm">
                        <div class="card-body text-center">
                            <h5>Total Produk</h5>
                            <h3>{{ $totalProducts ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="card shadow-sm">
                        <div class="card-body text-center">
                            <h5>Total Pesanan</h5>
                            <h3>{{ $totalOrders ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="card shadow-sm">
                        <div class="card-body text-center">
                            <h5>Total Pengguna</h5>
                            <h3>{{ $totalUsers ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chart -->
            <div class="card mt-4 shadow-sm">
                <div class="card-body">
                    <h5 class="mb-3">Statistik Penjualan</h5>
                    <canvas id="salesChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
var ctx = document.getElementById('salesChart').getContext('2d');
var salesChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode($months ?? []) !!},
        datasets: [{
            label: 'Penjualan',
            data: {!! json_encode($sales ?? []) !!},
            borderColor: 'rgba(54, 162, 235, 1)',
            fill: false,
            tension: 0.3
        }]
    }
});
</script>
@endpush
