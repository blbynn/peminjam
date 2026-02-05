@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-tools"></i>
        {{ $title }}
    </h1>
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-center justify-content-xl-between">
            <div class="mb-1 mr-2">

            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead class="text-center bg-dark text-white">
                        <tr>
                            <th>No</th>
                            <th>Nama Peminjam</th>
                            <th>Alat</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                            <th>
                                <i class="fas fa-cog"></i>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($peminjaman as $item)   
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $item->pengguna->nama ?? '-' }}</td>
                                <td>{{ $item->alat->nama_alat ?? '-' }}</td>
                                <td>{{ $item->tanggal_pinjam }}</td>
                                <td class="text-center">
                                    @if ($item->status == 'disetujui')
                                        <span class="badge badge-success">Disetujui</span>
                                    @elseif ($item->status == 'menunggu')
                                        <span class="badge badge-warning">Menunggu</span>
                                    @else
                                        <span class="badge badge-danger">Ditolak</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($item->status == 'menunggu')
                                        <form action="{{ route('pengajuan.setujui', $item->id_peminjaman) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success" title="Setujui Pengajuan">
                                                <i class="fas fa-check"></i> 
                                            </button>
                                        </form>
                                        <form action="{{ route('pengajuan.tolak', $item->id_peminjaman) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menolak pengajuan ini?')" title="Tolak Pengajuan">
                                                <i class="fas fa-times"></i> 
                                            </button>
                                        </form>
                                        <a href="{{ route('pengajuan.show', $item->id_peminjaman) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> 
                                        </a>
                                    @else
                                        <a href="{{ route('pengajuan.show', $item->id_peminjaman) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> 
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection