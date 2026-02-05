@extends('layouts.app')

@section('content')
 <h1 class="h3 mb-4 text-gray-800">
    <i class="fas fa-user mr-2"></i>
    {{ $title }}</h1>

    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-center justify-content-xl-between">
            <div class="mb-1 mr-2">
                <a href="{{ route('userCreate') }}" class="btn btn-sm btn-dark"><i class="fas fa-plus mr-2"></i>Tambah Data</a>
            </div>

        </div>
        <div class="card-body">
            <div class="table-responsive">
                                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                                    <thead class="bg-dark text-white">
                                        <tr class="text-center">
                                            <th>No.</th>
                                            <th>Nama</th>
                                            <th>Username</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th>
                                                <i class="fas fa-cog"></i>
                                            </th>
                                            
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($user as $item)
                                            <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td>{{ $item->nama }}</td>
                                                <td class="text-center">
                                                    <span class="badge badge-primary">{{ $item->username }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge badge-info">{{ $item->email }}</span>
                                                </td>
                                                <td class="text-center">
                                                    @if($item->role === 'admin')
                                                        <span class="badge badge-danger">Admin</span>
                                                    @elseif($item->role === 'petugas')
                                                        <span class="badge badge-warning">Petugas</span>
                                                    @else
                                                        <span class="badge badge-success">Peminjam</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <a href="{{ route('userEdit', $item->id_pengguna) }}" class="btn btn-sm btn-warning">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button class="btn btn-sm btn-danger"
                                                     data-toggle="modal" data-target="#staticBackdrop{{ $item->id_pengguna }}">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                    @include('admin.user.modal')
                                                </td>   
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
            </div>
        </div>
    </div>
@endsection