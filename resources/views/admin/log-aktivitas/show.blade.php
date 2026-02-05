@extends('layouts.app')

@section('content')
<h1 class="h3 mb-4 text-gray-800">
    {{ $title }}
</h1>

<div class="card">
    <div class="card-header">
        <a href="{{ route('logAktivitas') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali
        </a>
    </div>
    <div class="card-body">
        <table class="table table-striped">
            <tbody>
                <tr>
                    <th width="200">ID</th>
                    <td>{{ $log->id }}</td>
                </tr>
                <tr>
                    <th>User</th>
                    <td>{{ $log->user_name }}</td>
                </tr>
                <tr>
                    <th>Aksi</th>
                    <td>
                        @if($log->action == 'create')
                            <span class="badge bg-success text-white">Create</span>
                        @elseif($log->action == 'update')
                            <span class="badge bg-warning text-white">Update</span>
                        @elseif($log->action == 'delete')
                            <span class="badge bg-danger text-white">Delete</span>
                        @elseif($log->action == 'view')
                            <span class="badge bg-info text-white">View</span>
                        @elseif($log->action == 'login')
                            <span class="badge bg-primary text-white">Login</span>
                        @elseif($log->action == 'logout')
                            <span class="badge bg-secondary text-white">Logout</span>
                        @else
                            <span class="badge bg-light text-dark">{{ ucfirst($log->action) }}</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Module</th>
                    <td><span class="badge bg-light text-dark">{{ ucfirst($log->module) }}</span></td>
                </tr>
                <tr>
                    <th>Deskripsi</th>
                    <td>{{ $log->description ?? '-' }}</td>
                </tr>
                <tr>
                    <th>IP Address</th>
                    <td>{{ $log->ip_address ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Waktu</th>
                    <td>{{ \Carbon\Carbon::parse($log->created_at)->format('d-m-Y H:i:s') }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
