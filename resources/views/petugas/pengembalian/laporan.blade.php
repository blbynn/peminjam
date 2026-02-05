@extends('layouts.app')

@section('content')
 <h1 class="h3 mb-4 text-gray-800">
    <i class="fas fa-file-alt mr-2"></i>
    {{ $title }}</h1>

    <div class="card">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Filter Laporan</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('laporanPengembalianFilter') }}" method="POST">
                @csrf
                <div class="row mb-2">
                    <div class="col-md-3">
                        <label class="form-label">Tanggal Dari :</label>
                        <input type="date" name="tanggal_dari" class="form-control" value="{{ $filters['tanggal_dari'] ?? '' }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tanggal Sampai :</label>
                        <input type="date" name="tanggal_sampai" class="form-control" value="{{ $filters['tanggal_sampai'] ?? '' }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Pengguna :</label>
                        <select name="id_pengguna" class="form-control">
                            <option value="">-- Semua Pengguna --</option>
                            @if(isset($pengguna))
                                @foreach($pengguna as $p)
                                    <option value="{{ $p->id_pengguna }}" {{ ($filters['id_pengguna'] ?? '') == $p->id_pengguna ? 'selected' : '' }}>
                                        {{ $p->nama }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Alat :</label>
                        <select name="id_alat" class="form-control">
                            <option value="">-- Semua Alat --</option>
                            @if(isset($alat))
                                @foreach($alat as $a)
                                    <option value="{{ $a->id_alat }}" {{ ($filters['id_alat'] ?? '') == $a->id_alat ? 'selected' : '' }}>
                                        {{ $a->nama_alat }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-sm btn-primary">
                            <i class="fas fa-filter mr-2"></i>Filter
                        </button>
                        <a href="{{ route('laporanPengembalian') }}" class="btn btn-sm btn-secondary">
                            <i class="fas fa-redo mr-2"></i>Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header d-flex justify-content-between align-items-center bg-white">
            <h5 class="mb-0 text-gray-800 font-weight-bold">Data Pengembalian</h5>
            <div>
                <form action="{{ route('laporanPengembalianCetak') }}" method="POST" target="_blank" style="display:inline;">
                    @csrf
                    <input type="hidden" name="tanggal_dari" value="{{ $filters['tanggal_dari'] ?? '' }}">
                    <input type="hidden" name="tanggal_sampai" value="{{ $filters['tanggal_sampai'] ?? '' }}">
                    <input type="hidden" name="id_pengguna" value="{{ $filters['id_pengguna'] ?? '' }}">
                    <input type="hidden" name="id_alat" value="{{ $filters['id_alat'] ?? '' }}">
                    <button type="submit" class="btn btn-sm btn-success">
                        <i class="fas fa-print mr-2"></i>Cetak Laporan
                    </button>
                </form>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead class="bg-dark text-white">
                        <tr class="text-center">
                            <th>No.</th>
                            <th>Peminjam</th>
                            <th>Alat</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Kondisi</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pengembalian as $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $item->peminjaman->pengguna->nama ?? '-' }}</td>
                                <td>{{ $item->peminjaman->alat->nama_alat ?? '-' }}</td>
                                <td class="text-center">{{ date('d-m-Y', strtotime($item->peminjaman->tanggal_pinjam)) }}</td>
                                <td class="text-center">{{ date('d-m-Y', strtotime($item->tanggal_pengembalian)) }}</td>
                                <td class="text-center">
                                    <span class="badge badge-info">{{ $item->kondisi_pengembalian }}</span>
                                </td>
                                <td>{{ $item->keterangan ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data pengembalian</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-3">
                    <strong>Total Data: {{ count($pengembalian) }}</strong>
                </div>
            </div>
        </div>
    </div>
@endsection
