@extends('layouts.app')

@section('content')
<h1 class="h3 mb-4 text-gray-800">
    <i class="fas fa-history mr-2"></i>
    {{ $title }}
</h1>

<div class="card">
    <div class="card-header">
        <form method="GET" action="{{ route('logAktivitas') }}" class="row g-3">
            <div class="col-md-2">
                <select name="action" class="form-control">
                    <option value="">-- Pilih Aksi --</option>
                    @foreach($actions as $action)
                        <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>
                            {{ ucfirst($action) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="module" class="form-control">
                    <option value="">-- Pilih Module --</option>
                    @foreach($modules as $module)
                        <option value="{{ $module }}" {{ request('module') == $module ? 'selected' : '' }}>
                            {{ ucfirst($module) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}" placeholder="Dari tanggal">
            </div>
            <div class="col-md-2">
                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}" placeholder="Sampai tanggal">
            </div>
            <div class="col-md-2">
                <input type="text" name="user_name" class="form-control" value="{{ request('user_name') }}" placeholder="Nama User">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100">
                    <i class="fas fa-search"></i> Filter
                </button>
            </div>
        </form>
    </div>

    <div class="card-body">
        <div class="mb-3">
            <form method="POST" action="{{ route('logAktivitasExport') }}" class="d-inline">
                @csrf
                <input type="hidden" name="action" value="{{ request('action') }}">
                <input type="hidden" name="module" value="{{ request('module') }}">
                <input type="hidden" name="date_from" value="{{ request('date_from') }}">
                <input type="hidden" name="date_to" value="{{ request('date_to') }}">
                <input type="hidden" name="user_name" value="{{ request('user_name') }}">
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="bg-dark text-white text-center">
                    <tr>
                        <th>No</th>
                        <th>Waktu</th>
                        <th>User</th>
                        <th>Aksi</th>
                        <th>Module</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td class="text-center">{{ ($logs->currentPage() - 1) * $logs->perPage() + $loop->iteration }}</td>
                        <td>{{ \Carbon\Carbon::parse($log->created_at)->format('d-m-Y H:i:s') }}</td>
                        <td>{{ $log->user_name }}</td>
                        <td class="text-center">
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
                        <td class="text-center">
                            <span class="badge bg-light text-dark">{{ ucfirst($log->module) }}</span>
                        </td>
                        <td>{{ Str::limit($log->description, 50) }}</td>
                        <td class="text-center">
                            <a href="{{ route('logAktivitasShow', $log->id) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">Tidak ada log aktivitas</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center">
            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection
