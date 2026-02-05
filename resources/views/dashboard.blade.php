@extends('layouts.app')

@section('content')

<h1 class="h3 mb-4 text-gray-800">
    <i class="fas fa-fw fa-home mr-2"></i>
    {{ $title }}
</h1>

<!-- Cards Container -->
<div class="row">
    <!-- Card Pengguna -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="text-primary font-weight-bold text-uppercase mb-1">
                    Jumlah Pengguna
                </div>
                <div class="h3 mb-0">
                    <span class="text-gray-800">{{ $jumlahPengguna }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Alat -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="text-success font-weight-bold text-uppercase mb-1">
                    Jumlah Alat
                </div>
                <div class="h3 mb-0">
                    <span class="text-gray-800">{{ $jumlahAlat }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Peminjaman -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="text-info font-weight-bold text-uppercase mb-1">
                    Jumlah Peminjaman
                </div>
                <div class="h3 mb-0">
                    <span class="text-gray-800">{{ $jumlahPeminjaman }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Pengembalian -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="text-warning font-weight-bold text-uppercase mb-1">
                    Jumlah Pengembalian
                </div>
                <div class="h3 mb-0">
                    <span class="text-gray-800">{{ $jumlahPengembalian }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
