@extends('layouts.app')

@section('content')
<h1 class="h3 mb-4 text-gray-800">
    <i class="fas fa-edit mr-2"></i>
    {{ $title }}
</h1>

<div class="card">
    <div class="card-header bg-dark">
        <a href="{{ route('alat') }}" class="btn btn-sm btn-dark text-white">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
    </div>
    <div class="card-body">
        <form action="{{ route('alatUpdate', $alat->id_alat) }}" method="post">
            @csrf
            
            {{-- Kode Alat --}}
            <div class="row mb-3">
                <div class="col-xl-12 mb-2">
                    <label class="form-label">
                        <span class="text-danger">*</span> Kode Alat :
                    </label>
                    <input type="text" name="kode_alat" class="form-control @error('kode_alat') is-invalid @enderror" value="{{ old('kode_alat', $alat->kode_alat) }}" placeholder="Masukkan Kode Alat">
                    @error('kode_alat')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            {{-- Nama Alat --}}
            <div class="row mb-3">
                <div class="col-xl-12 mb-2">
                    <label class="form-label">
                        <span class="text-danger">*</span> Nama Alat :
                    </label>
                    <input type="text" name="nama_alat" class="form-control @error('nama_alat') is-invalid @enderror" value="{{ old('nama_alat', $alat->nama_alat) }}" placeholder="Masukkan Nama Alat">
                    @error('nama_alat')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            {{-- Kategori --}}
            <div class="row mb-3">
                <div class="col-xl-12 mb-2">
                    <label class="form-label">
                        <span class="text-danger">*</span> Kategori :
                    </label>
                    <select name="id_kategori" class="form-control @error('id_kategori') is-invalid @enderror">
                        <option value="">Pilih Kategori</option>
                        @foreach ($kategori ?? [] as $item)
                            <option value="{{ $item->id_kategori }}" {{ $alat->id_kategori == $item->id_kategori ? 'selected' : '' }}>{{ $item->kategori }}</option>
                        @endforeach
                    </select>
                    @error('id_kategori')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            {{-- Stok --}}
            <div class="row mb-3">
                <div class="col-xl-12 mb-2">
                    <label class="form-label">
                        <span class="text-danger">*</span> Stok :
                    </label>
                    <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror" value="{{ old('stok', $alat->stok) }}" placeholder="Masukkan Jumlah Stok" min="0">
                    <small class="text-muted">Stok Tersedia: {{ $alat->stok_tersedia }}</small>
                    @error('stok')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            {{-- Kondisi --}}
            <div class="row mb-3">
                <div class="col-xl-12 mb-2">
                    <label class="form-label">
                        <span class="text-danger">*</span> Kondisi :
                    </label>
                    <select name="kondisi" class="form-control @error('kondisi') is-invalid @enderror">
                        <option value="Baik" {{ old('kondisi', $alat->kondisi) == 'Baik' ? 'selected' : '' }}>Baik</option>
                        <option value="Rusak Ringan" {{ old('kondisi', $alat->kondisi) == 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                        <option value="Rusak Berat" {{ old('kondisi', $alat->kondisi) == 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                    </select>
                    @error('kondisi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-sm btn-success">
                    <i class="fas fa-save"></i>
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection