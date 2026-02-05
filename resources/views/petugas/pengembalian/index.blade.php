@extends('layouts.app')

@section('content')
<h1 class="h3 mb-4 text-gray-800">
    <i class="fas fa-clipboard-list mr-2"></i>
    {{ $title }}
</h1>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="bg-dark text-white text-center">
                    <tr>
                        <th>No</th>
                        <th>Peminjam</th>
                        <th>Alat</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Kondisi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pengembalian as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->peminjaman->pengguna->nama }}</td>
                        <td>{{ $item->peminjaman->alat->nama_alat }}</td>
                        <td class="text-center">
                            {{ date('d-m-Y', strtotime($item->peminjaman->tanggal_pinjam)) }}
                        </td>
                        <td class="text-center">
                            {{ date('d-m-Y', strtotime($item->peminjaman->tanggal_kembali)) }}
                        </td>

                        <td>{{ $item->kondisi_pengembalian }}</td>

                        <td class="text-center">
                            @php $st = $item->peminjaman->status; @endphp
                            @if($st == 'selesai')
                                <span class="badge bg-success text-white">Selesai</span>
                            @else
                                <span class="badge bg-secondary">{{ ucfirst($st) }}</span>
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