@extends('layouts.app')

@section('content')
 <h1 class="h3 mb-4 text-gray-800">
    <i class="fas fa-book mr-2"></i>
    {{ $title }}</h1>

    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-center justify-content-xl-between">
            <div class="mb-1 mr-2">
            </div>

        </div>
        <div class="card-body">
            <div class="table-responsive">
                                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                                    <thead class="bg-dark text-white">
                                        <tr class="text-center">
                                            <th>No.</th>
                                            <th>Pengguna</th>
                                            <th>Alat</th>
                                            <th>Tanggal Pinjam</th>
                                            <th>Tanggal Kembali</th>
                                            <th>Kondisi</th>
                                            <th>Keterangan</th>
                                            
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($peminjaman as $item)
                                            <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td>{{ $item->pengguna->nama ?? '-' }}</td>
                                                <td>{{ $item->alat->nama_alat ?? $item->alat->nama ?? '-' }}</td>
                                                <td class="text-center">{{ date('d-m-Y', strtotime($item->tanggal_pinjam)) }}</td>
                                                <td class="text-center">{{ date('d-m-Y', strtotime($item->tanggal_kembali)) }}</td>
                                                <td class="text-center">
                                                    <span class="badge badge-info">{{ $item->kondisi }}</span>
                                                </td>
                                                <td>{{ $item->keterangan }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
            </div>
        </div>
    </div>
@endsection
