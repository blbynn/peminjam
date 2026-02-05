@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-undo mr-2"></i>
        {{ $title }}
    </h1>

    <div class="card">
        <div class="card-header bg-dark">
            <a href="{{ route('riwayatPinjam') }}" class="btn btn-sm btn-dark">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>
        <div class="card-body">
            @if(count($peminjaman) > 0)
                <form action="{{ route('pengembalianPeminjamStore') }}" method="post">
                    @csrf
                    <div class="row mb-2">
                        <div class="col-xl-12 mb-1">
                            <span class="text-danger">*</span>
                            <label class="form-label">Alat yang Dipinjam :</label>
                            <select name="id_peminjaman" id="id_peminjaman" class="form-control @error('id_peminjaman') is-invalid @enderror">
                                <option selected disabled>--Pilih Alat yang akan Dikembalikan--</option>
                                @foreach($peminjaman as $p)
                                    <option value="{{ $p->id_peminjaman }}" {{ old('id_peminjaman') == $p->id_peminjaman ? 'selected' : '' }}>
                                        {{ $p->alat->nama_alat }} - Dipinjam: {{ date('d-m-Y', strtotime($p->tanggal_pinjam)) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_peminjaman')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-xl-6 mb-1">
                            <span class="text-danger">*</span>
                            <label class="form-label">Tanggal Pengembalian :</label>
                            <input type="date" name="tanggal_pengembalian" class="form-control @error('tanggal_pengembalian') is-invalid @enderror"
                            value="{{ old('tanggal_pengembalian', date('Y-m-d')) }}">
                            @error('tanggal_pengembalian')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>
                        <div class="col-6">
                            <span class="text-danger">*</span>
                            <label class="form-label">Kondisi Pengembalian :</label>
                            <select name="kondisi_pengembalian" class="form-control @error('kondisi_pengembalian') is-invalid @enderror">
                                <option value="" selected disabled>--Pilih Kondisi--</option>
                                <option value="Baik" {{ old('kondisi_pengembalian') == 'Baik' ? 'selected' : '' }}>Baik</option>
                                <option value="Rusak Ringan" {{ old('kondisi_pengembalian') == 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                                <option value="Rusak Berat" {{ old('kondisi_pengembalian') == 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                            </select>
                            @error('kondisi_pengembalian')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-12">
                            <span class="text-danger"></span>
                            <label class="form-label">Keterangan :</label>
                            <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" rows="3">{{ old('keterangan') }}</textarea>
                            @error('keterangan')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-sm btn-success mr-2">
                            <i class="fas fa-save"></i>
                            Kembalikan
                        </button>
                    </div>
                </form>
            @else
                <div class="alert alert-info" role="alert">
                    <i class="fas fa-info-circle mr-2"></i>
                    Anda tidak memiliki alat yang sedang dipinjam saat ini atau semua alat sudah dikembalikan.
                </div>
                <a href="{{ route('riwayatPinjam') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali
                </a>
            @endif
        </div>
    </div>
@endsection
