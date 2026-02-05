@extends('layouts.app')

@section('content')
<h1 class="h3 mb-4 text-gray-800">
    {{ $title }}
</h1>

<div class="card">
    <div class="card-body">

        <p><b>Nama Peminjam:</b> {{ $data->peminjaman->pengguna->nama }}</p>
        <p><b>Alat:</b> {{ $data->peminjaman->alat->nama_alat }}</p>
        <p><b>Kondisi:</b> {{ $data->kondisi }}</p>
        <p><b>Keterangan:</b> {{ $data->keterangan }}</p>

        <hr>

        <p><b>Status Pengembalian:</b> 
            @php $st = $data->peminjaman->status; @endphp
            @if($st == 'selesai')
                <span class="badge bg-success">Selesai</span>
            @else
                <span class="badge bg-secondary">{{ ucfirst($st) }}</span>
            @endif
        </p>

        <a href="{{ route('petugasPengembalian') }}" class="btn btn-secondary">
            Kembali
        </a>

    </div>
</div>
@endsection