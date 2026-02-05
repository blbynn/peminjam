@extends('layouts.app')

@section('content')
 <h1 class="h3 mb-4 text-gray-800">
    <i class="fas fa-plus mr-2"></i>
    {{ $title }}</h1>

    <div class="card">
        <div class="card-header bg-dark text-white">
                <a href="{{ route('user') }}" class="btn btn-sm btn-dark text-white"><i class="fas fa-arrow-left mr-2"></i>Kembali</a>
            

        </div>
        <div class="card-body">
            <form action="{{ route('userUpdate', $user->id_pengguna) }}" method="post">
                @csrf
            <div class="row mb-2">
                <div class="col-xl-6 mb-1">
                    <span class="text-danger">*</span>
                    <label class="form-label">Nama :</label>
                    <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                    value="{{ $user->nama }}">
                        
                    @error('nama')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror
                </div>
                <div class="col-6">
                    <span class="text-danger">*</span>
                    <label class="form-label">Username :</label>
                    <input type="text" name="username" class="form-control @error('username') is-invalid @enderror"
                    value="{{ $user->username }}">
                    @error('username')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror
                </div>
            </div>
           <div class="row mb-2">
                <div class="col-xl-12 mb-1">
                    <span class="text-danger">*</span>
                    <label class="form-label">Email :</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                    value="{{ $user->email }}">
                    @error('email')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror
                </div>
            </div>
            <div class="row mb-2">
                <div class="col-xl-6 mb-1">
                    <span class="text-danger">*</span>
                    <label class="form-label">Password :</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                    @error('password')
                        <small class="text-danger">
                            {{ $message }}
                        </small>    
                    @enderror
                </div>
                <div class="col-6 ">
                    <span class="text-danger">*</span>
                    <label class="form-label">Password Konfirmasi :</label>
                    <input type="password" name="password_confirmation" class="form-control
                    @error('password') is-invalid @enderror">
                </div>
            </div>
            <div class="row mb-2">
                <div class="col-xl-12 mb-1">
                    <span class="text-danger">*</span>
                    <label class="form-label">Role :</label>
                    <select name="role" class="form-control @error('role') is-invalid @enderror">
                        <option value="">-- Pilih Role --</option>
                        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="petugas" {{ $user->role === 'petugas' ? 'selected' : '' }}>Petugas</option>
                        <option value="peminjam" {{ $user->role === 'peminjam' ? 'selected' : '' }}>Peminjam</option>
                    </select>
                    @error('role')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror
                </div>
            </div>
            <div>
                <button type="submit" class="btn btn-sm btn-warning mr-2">
                    <i class="fas fa-save"></i>
                    Edit
                </button>
            </div>
        </form>
        </div>
    </div>
@endsection