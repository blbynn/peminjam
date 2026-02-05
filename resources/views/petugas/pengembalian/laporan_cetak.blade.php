<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
    <style>
        body { font-family: Arial, sans-serif; }
        .header { text-align: center; margin-bottom: 20px; }
        .table thead th { vertical-align: middle; text-align: center; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="container-fluid mt-4">
        <div class="header">
            <h3>{{ $title }}</h3>
            <p>
                Periode: 
                {{ $filters['tanggal_dari'] ? date('d-m-Y', strtotime($filters['tanggal_dari'])) : 'Awal' }} 
                s/d 
                {{ $filters['tanggal_sampai'] ? date('d-m-Y', strtotime($filters['tanggal_sampai'])) : 'Sekarang' }}
            </p>
        </div>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Peminjam</th>
                    <th>Alat</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Realisasi Kembali</th>
                    <th>Kondisi</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengembalian as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->peminjaman->pengguna->nama ?? '-' }}</td>
                        <td>{{ $item->peminjaman->alat->nama_alat ?? '-' }}</td>
                        <td class="text-center">{{ date('d-m-Y', strtotime($item->peminjaman->tanggal_pinjam)) }}</td>
                        <td class="text-center">{{ date('d-m-Y', strtotime($item->tanggal_pengembalian)) }}</td>
                        <td class="text-center">{{ $item->kondisi_pengembalian }}</td>
                        <td>{{ $item->keterangan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada data pengembalian</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            <div class="float-right text-center" style="width: 200px;">
                <p>Dicetak pada: {{ date('d-m-Y H:i') }}</p>
                <br><br><br>
                <p>( Petugas )</p>
            </div>
        </div>
    </div>
</body>
</html>
