@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-file-alt"></i>
                        Detail Pengajuan Peminjaman
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <h6 class="font-weight-bold text-gray-700">Nomor Pengajuan</h6>
                        </div>
                        <div class="col-sm-8">
                            <p class="text-gray-900">#{{ $peminjaman->id_peminjaman }}</p>
                        </div>
                    </div>

                    <hr>

                    <h6 class="font-weight-bold text-gray-800 mb-3">
                        <i class="fas fa-user"></i> Data Peminjam
                    </h6>
                    
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <h6 class="font-weight-bold text-gray-700">Nama Peminjam</h6>
                        </div>
                        <div class="col-sm-8">
                            <p class="text-gray-900">{{ $peminjaman->pengguna->nama ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <h6 class="font-weight-bold text-gray-700">Email</h6>
                        </div>
                        <div class="col-sm-8">
                            <p class="text-gray-900">{{ $peminjaman->pengguna->email ?? '-' }}</p>
                        </div>
                    </div>

                    <hr>

                    <h6 class="font-weight-bold text-gray-800 mb-3">
                        <i class="fas fa-tools"></i> Data Alat
                    </h6>

                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <h6 class="font-weight-bold text-gray-700">Nama Alat</h6>
                        </div>
                        <div class="col-sm-8">
                            <p class="text-gray-900">{{ $peminjaman->alat->nama_alat ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <h6 class="font-weight-bold text-gray-700">Kategori</h6>
                        </div>
                        <div class="col-sm-8">
                            <p class="text-gray-900">{{ $peminjaman->alat->kategori->nama ?? '-' }}</p>
                        </div>
                    </div>

                    <hr>

                    <h6 class="font-weight-bold text-gray-800 mb-3">
                        <i class="fas fa-calendar"></i> Tanggal Peminjaman
                    </h6>

                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <h6 class="font-weight-bold text-gray-700">Tanggal Pinjam</h6>
                        </div>
                        <div class="col-sm-8">
                            <p class="text-gray-900">{{ date('d-m-Y', strtotime($peminjaman->tanggal_pinjam)) }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <h6 class="font-weight-bold text-gray-700">Tanggal Kembali</h6>
                        </div>
                        <div class="col-sm-8">
                            <p class="text-gray-900">{{ date('d-m-Y', strtotime($peminjaman->tanggal_kembali)) }}</p>
                        </div>
                    </div>

                    <hr>

                    <h6 class="font-weight-bold text-gray-800 mb-3">
                        <i class="fas fa-info-circle"></i> Informasi Tambahan
                    </h6>

                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <h6 class="font-weight-bold text-gray-700">Kondisi Alat</h6>
                        </div>
                        <div class="col-sm-8">
                            <p class="text-gray-900">{{ $peminjaman->kondisi ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <h6 class="font-weight-bold text-gray-700">Keterangan</h6>
                        </div>
                        <div class="col-sm-8">
                            <p class="text-gray-900">{{ $peminjaman->keterangan ?? '-' }}</p>
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <h6 class="font-weight-bold text-gray-700">Status</h6>
                        </div>
                        <div class="col-sm-8">
                            @if ($peminjaman->status == 'disetujui')
                                <span class="badge badge-success badge-lg">Disetujui</span>
                            @elseif ($peminjaman->status == 0)
                                <span class="badge badge-warning badge-lg">Menunggu Persetujuan</span>
                            @else
                                <span class="badge badge-danger badge-lg">Ditolak</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
