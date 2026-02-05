<table>
    <thead>
        <tr>
            <th align="center" colspan="5" >
                Data User
            </th>
        </tr>
        <tr>
            <th colspan="5" align="center">
                Tanggal : {{ $date }} | Pukul : {{ $jam }}
            </th>
        </tr>
    <tr>
        <th width="5" align="center">No.</th>
        <th width="20" align="center">Nama</th>
        <th width="20" align="center">Email</th>
        <th width="20" align="center">Jabatan</th>
        <th width="20" align="center">Status</th>
    </tr>
    </thead>
    <tbody>
    @foreach ($user as $item)
        <tr>
            <td align="center">{{ $loop->iteration }}</td>
            <td>{{ $item->nama }}</td>
            <td>{{ $item->email }}</td>
            <td align="center">
                @if ($item->jabatan == 'Admin')
                    <span class="badge bg-dark text-light">{{ $item->jabatan }}</span>
                @else
                    <span class="badge badge-info">{{ $item->jabatan }}</span>
                @endif
            </td>
            <td align="center">
                @if ($item->is_tugas == false)
                    <span class="badge bg-danger text-light">Belum Ditugaskan</span>
                @else
                    <span class="badge badge-success">Sudah Ditugaskan</span>
                @endif
            </td>
        </tr>      
    @endforeach
    </tbody>
</table>