@extends('layouts.app')

@section('content')
<h1 class="h3 mb-4 text-gray-800">
    <i class="fas fa-plus mr-2"></i>
    {{ $title }}
</h1>

<div class="card">
    <div class="card-header bg-dark text-white">
        <a href="{{ route('alatPeminjam') }}" class="btn btn-sm btn-dark text-white">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
    </div>

    <div class="card-body">

        {{-- ALERT MESSAGE --}}
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        {{-- END ALERT --}}

        <form action="{{ route('pinjamStore') }}" method="post">
            @csrf

            <div class="row mb-2">
                <div class="col-12">
                    <span class="text-danger">*</span>
                    <label class="form-label">Alat :</label>

                    <select name="id_alat" id="id_alat" 
                        class="form-control @error('id_alat') is-invalid @enderror">

                        <option selected disabled>--Pilih Alat--</option>

                        @foreach($alat as $a)
                            <option value="{{ $a->id_alat }}"
                                {{ old('id_alat') == $a->id_alat ? 'selected' : '' }}
                                {{ $a->stokTersedia() <= 0 ? 'disabled' : '' }}>

                                {{ $a->nama_alat }} 
                                (Stok: {{ $a->stokTersedia() }})

                                @if($a->stokTersedia() <= 0)
                                    - HABIS
                                @endif
                            </option>
                        @endforeach

                    </select>

                    @error('id_alat')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror
                </div>
            </div>

            <div class="row mb-2">
                <div class="col-xl-6 mb-1">
                    <span class="text-danger">*</span>
                    <label class="form-label">Tanggal Pinjam :</label>

                    <input type="date" 
                        name="tanggal_pinjam" 
                        class="form-control @error('tanggal_pinjam') is-invalid @enderror"
                        value="{{ old('tanggal_pinjam') }}">

                    @error('tanggal_pinjam')
                        <small class="text-danger">
                            {{ $message }}
                        </small>    
                    @enderror
                </div>

                <div class="col-xl-6 mb-1">
                    <span class="text-danger">*</span>
                    <label class="form-label">Tanggal Kembali :</label>

                    <input type="date" 
                        name="tanggal_kembali" 
                        class="form-control @error('tanggal_kembali') is-invalid @enderror"
                        value="{{ old('tanggal_kembali') }}">

                    @error('tanggal_kembali')
                        <small class="text-danger">
                            {{ $message }}
                        </small>    
                    @enderror
                </div>
            </div>

            <div class="row mb-2">


                <div class="col-12">
                    <span class="text-danger">*</span>
                    <label class="form-label">Keterangan :</label>

                    <textarea name="keterangan" 
                        class="form-control @error('keterangan') is-invalid @enderror" 
                        rows="2">{{ old('keterangan') }}</textarea>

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
                    Ajukan
                </button>
            </div>

        </form>
    </div>
</div>

@endsection