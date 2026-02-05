@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-history"></i>
        {{ $title }}
    </h1>
    
    @if($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Berhasil!</strong> {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($message = Session::get('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Gagal!</strong> {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between">
            <div>
                <a href="{{ route('alatPeminjam') }}" class="btn btn-dark btn-sm">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali
                </a>
            </div>
            <div>
                <a href="{{ route('pengembalianPeminjamCreate') }}" class="btn btn-success btn-sm">
                    <i class="fas fa-undo mr-2"></i>
                    Kembalikan Alat
                </a>
            </div>
        </div>
        <div class="card-body">
            @if(count($peminjaman) > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                        <thead class="text-center bg-dark text-white">
                            <tr>
                                <th>No</th>
                                <th>Nama Alat</th>
                                <th>Kategori</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th>Kondisi</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($peminjaman as $item)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>{{ $item->alat->nama_alat }}</td>
                                    <td>{{ $item->alat->kategori->kategori ?? '-' }}</td>
                                    <td class="text-center">{{ date('d-m-Y', strtotime($item->tanggal_pinjam)) }}</td>
                                    <td class="text-center">{{ date('d-m-Y', strtotime($item->tanggal_kembali)) }}</td>
                                    <td>{{ $item->kondisi }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-success text-white">{{ ucfirst($item->status) }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info" role="alert">
                    <i class="fas fa-info-circle mr-2"></i>
                    Anda belum memiliki riwayat peminjaman yang disetujui.
                </div>
            @endif
        </div>
    </div>
@endsection
