<!DOCTYPE html>
<html>
<head>
    <title>Laporan Peminjaman</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0;
            padding: 0;
        }
        .header p {
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
        }
        .center {
            text-align: center;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
        }
        .filter-info {
            margin-bottom: 20px;
            font-size: 11px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN DATA PEMINJAMAN ALAT</h2>
        <p>Tanggal Cetak: {{ date('d-m-Y H:i:s') }}</p>
    </div>

    @if($tanggal_dari || $tanggal_sampai)
    <div class="filter-info">
        <strong>Filter:</strong>
        @if($tanggal_dari)
            Dari: {{ date('d-m-Y', strtotime($tanggal_dari)) }}
        @endif
        @if($tanggal_sampai)
            Sampai: {{ date('d-m-Y', strtotime($tanggal_sampai)) }}
        @endif
    </div>
    @endif

    <table>
        <thead>
            <tr>
                <th class="center">No.</th>
                <th>Pengguna</th>
                <th>Alat</th>
                <th class="center">Tanggal Pinjam</th>
                <th class="center">Tanggal Kembali</th>
                <th class="center">Kondisi</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($peminjaman as $item)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $item->pengguna->nama ?? '-' }}</td>
                    <td>{{ $item->alat->nama_alat ?? '-' }}</td>
                    <td class="center">{{ date('d-m-Y', strtotime($item->tanggal_pinjam)) }}</td>
                    <td class="center">{{ date('d-m-Y', strtotime($item->tanggal_kembali)) }}</td>
                    <td class="center">{{ $item->kondisi }}</td>
                    <td>{{ $item->keterangan ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="center">Tidak ada data peminjaman</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="filter-info" style="margin-top: 20px;">
        <strong>Total Data: {{ count($peminjaman) }}</strong>
    </div>

    <div class="footer">
        <p>Hormat kami,</p>
        <p style="margin-top: 50px;">_____________________</p>
    </div>
</body>
</html>
