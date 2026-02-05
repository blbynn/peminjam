<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Pengguna;
use App\Models\peminjaman;
use App\Models\pengembalian;
use App\Services\LogActivityService;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Data Peminjaman',
            'menuAdminPeminjaman'   => 'active',
            'peminjaman' => peminjaman::orderBy('id_peminjaman', 'desc')->get(),
        ];
        return view('admin.peminjaman.index', $data);
    }

    public function laporan()
    {
        $data = [
            'title' => 'Laporan Peminjaman',
            'menuAdminLaporan'   => 'active',
            'peminjaman' => peminjaman::orderBy('id_peminjaman', 'desc')->get(),
        ];
        return view('admin.peminjaman.laporan', $data);
    }

    public function laporanFilter(Request $request)
    {
        $query = peminjaman::query();

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_pinjam', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_pinjam', '<=', $request->tanggal_sampai);
        }

        if ($request->filled('id_pengguna')) {
            $query->where('id_pengguna', $request->id_pengguna);
        }

        if ($request->filled('id_alat')) {
            $query->where('id_alat', $request->id_alat);
        }

        $data = [
            'title' => 'Laporan Peminjaman',
            'menuAdminLaporan'   => 'active',
            'peminjaman' => $query->orderBy('id_peminjaman', 'desc')->get(),
            'pengguna' => Pengguna::all(),
            'alat' => Alat::all(),
            'filters' => $request->all(),
        ];
        return view('admin.peminjaman.laporan', $data);
    }

    public function laporanExcel(Request $request)
    {
        $query = peminjaman::query();

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_pinjam', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_pinjam', '<=', $request->tanggal_sampai);
        }

        if ($request->filled('id_pengguna')) {
            $query->where('id_pengguna', $request->id_pengguna);
        }

        if ($request->filled('id_alat')) {
            $query->where('id_alat', $request->id_alat);
        }

        $data = $query->orderBy('id_peminjaman', 'desc')->get();

        return view('peminjaman.laporan_excel', [
            'peminjaman' => $data,
            'tanggal_dari' => $request->tanggal_dari,
            'tanggal_sampai' => $request->tanggal_sampai,
        ]);
    }

    public function laporanPdf(Request $request)
    {
        $query = peminjaman::query();

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_pinjam', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_pinjam', '<=', $request->tanggal_sampai);
        }

        if ($request->filled('id_pengguna')) {
            $query->where('id_pengguna', $request->id_pengguna);
        }

        if ($request->filled('id_alat')) {
            $query->where('id_alat', $request->id_alat);
        }

        $data = $query->orderBy('id_peminjaman', 'desc')->get();

        return view('peminjaman.laporan_pdf', [
            'peminjaman' => $data,
            'tanggal_dari' => $request->tanggal_dari,
            'tanggal_sampai' => $request->tanggal_sampai,
        ]);
    }

    public function laporanCetak(Request $request)
    {
        $query = peminjaman::with(['pengguna', 'alat']);

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_pinjam', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_pinjam', '<=', $request->tanggal_sampai);
        }

        if ($request->filled('id_pengguna')) {
            $query->where('id_pengguna', $request->id_pengguna);
        }

        if ($request->filled('id_alat')) {
            $query->where('id_alat', $request->id_alat);
        }

        $data = [
            'title' => 'Laporan Peminjaman',
            'peminjaman' => $query->orderBy('id_peminjaman', 'desc')->get(),
            'filters' => $request->all(),
        ];

        return view('admin.peminjaman.laporan_cetak', $data);
    }

    public function createpinjam()
    {
        $data = [
            'title' => 'Tambah Peminjaman',
            'menuPeminjamPeminjaman'   => 'active',
            'pengguna' => Pengguna::all(),
            'alat' => Alat::all(),
        ];
        return view('peminjam.pengajuan', $data);
    }

    public function storepinjam(Request $request)
    {
        $request->validate([
            'id_alat' => 'required|exists:alat,id_alat',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'keterangan' => 'nullable',
        ], [
            'id_alat.required' => 'Alat harus dipilih',
            'id_alat.exists' => 'Alat tidak ditemukan',
            'tanggal_pinjam.required' => 'Tanggal pinjam harus diisi',
            'tanggal_pinjam.date' => 'Tanggal pinjam harus berupa tanggal',
            'tanggal_kembali.required' => 'Tanggal kembali harus diisi',
            'tanggal_kembali.date' => 'Tanggal kembali harus berupa tanggal',
            'tanggal_kembali.after_or_equal' => 'Tanggal kembali harus setelah atau sama dengan tanggal pinjam',
            'keterangan.nullable' => 'Keterangan harus diisi',
        ]);

        $alat = Alat::findOrFail($request->id_alat);

        peminjaman::create([
            'id_pengguna' => session('pengguna')->id_pengguna,
            'id_alat' => $request->id_alat,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'kondisi' => $alat->kondisi,
            'status' => 'menunggu',
            'keterangan' => $request->keterangan,
        ]);

        LogActivityService::log(
            'CREATE',
            'Pengajuan Peminjaman',
            'User mengajukan peminjaman alat ID: ' . $request->id_alat
        );


        return redirect()->route('alatPeminjam')->with('success', 'Data peminjaman berhasil ditambahkan');
    }

    public function pengajuanindex()
    {
        $data = [
            'title' => 'Data Peminjaman',
            'menuAdminPeminjaman'   => 'active',
            'peminjaman' => Peminjaman::with('pengguna', 'alat')->get(),
        ];


        return view('petugas.pengajuan.pengajuan-konfir', $data);
    }

    public function show($id)
    {
        $peminjaman = Peminjaman::with('pengguna', 'alat.kategori')
            ->findOrFail($id);

        $data = [
            'title' => 'Data Peminjaman',
            'menuAdminPeminjaman'   => 'active',
            'peminjaman' => $peminjaman,
        ];

        return view('petugas.pengajuan.detail-pengajuan', $data);
    }


    public function setujui($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status == 'disetujui') {
            return back()->with('error', 'Peminjaman sudah disetujui sebelumnya.');
        }

        $alat = Alat::findOrFail($peminjaman->id_alat);
        if ($alat->stok < 1) {
            return back()->with('error', 'Stok alat habis!');
        }
        $alat->decrement('stok');

        $peminjaman->status = 'disetujui';
        $peminjaman->save();

        LogActivityService::log(
            'APPROVE',
            'Pengajuan',
            'Menyetujui peminjaman ID: ' . $id
        );


        return redirect()->route('pengajuan')
            ->with('sukses', 'Pengajuan disetujui');
    }

    public function tolak($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $peminjaman->status = 'ditolak';
        $peminjaman->save();

        LogActivityService::log(
            'REJECT',
            'Pengajuan',
            'Menolak peminjaman ID: ' . $id
        );


        return redirect()->route('pengajuan')
            ->with('error', 'Pengajuan ditolak');
    }

    public function riwayatpinjam()
    {
        $id_pengguna = session('pengguna')->id_pengguna;

        $data = [
            'title' => 'Riwayat Peminjaman',
            'menuPeminjamanRiwayat' => 'active',
            'peminjaman' => peminjaman::where('id_pengguna', $id_pengguna)
                ->whereIn('status', ['disetujui', 'dikembalikan'])
                ->orderBy('id_peminjaman', 'desc')
                ->get(),
        ];
        return view('peminjam.riwayat-pinjam', $data);
    }

    public function createkembali()
    {
        $id_pengguna = session('pengguna')->id_pengguna;

        $data = [
            'title' => 'Pengembalian Alat',
            'menuPeminjamanRiwayat' => 'active',
            'peminjaman' => peminjaman::where('id_pengguna', $id_pengguna)
                ->where('status', 'disetujui')
                ->doesntHave('pengembalian')
                ->orderBy('id_peminjaman', 'desc')
                ->get(),
        ];
        return view('peminjam.pengembalian', $data);
    }

    public function storekembali(Request $request)
    {
        $request->validate([
            'id_peminjaman' => 'required|exists:peminjaman,id_peminjaman',
            'tanggal_pengembalian' => 'required|date',
            'kondisi_pengembalian' => 'required',
            'keterangan' => 'nullable',
        ], [
            'id_peminjaman.required' => 'Peminjaman harus dipilih',
            'id_peminjaman.exists' => 'Peminjaman tidak ditemukan',
            'tanggal_pengembalian.required' => 'Tanggal pengembalian harus diisi',
            'tanggal_pengembalian.date' => 'Tanggal pengembalian harus berupa tanggal',
            'kondisi_pengembalian.required' => 'Kondisi pengembalian harus diisi',
        ]);

        $peminjaman = peminjaman::findOrFail($request->id_peminjaman);

        // Verify that the equipment belongs to the current user
        // cast to int to avoid strict type mismatch between DB (int) and session (string)
        if ((int) $peminjaman->id_pengguna !== (int) session('pengguna')->id_pengguna) {
            return redirect()->route('riwayatPinjam')
                ->with('error', 'Anda tidak berhak mengembalikan alat ini');
        }

        if ($peminjaman->status == 'dikembalikan') {
            return redirect()->route('riwayatPinjam')
                ->with('error', 'Peminjaman sudah dikembalikan sebelumnya.');
        }

        pengembalian::create([
            'id_peminjaman' => $request->id_peminjaman,
            'tanggal_pengembalian' => $request->tanggal_pengembalian,
            'kondisi_pengembalian' => $request->kondisi_pengembalian,
            'keterangan' => $request->keterangan,
        ]);

        // mark peminjaman as completed (returned)
        $peminjaman->status = 'dikembalikan';
        $peminjaman->save();

        Alat::where('id_alat', $peminjaman->id_alat)->increment('stok');

        LogActivityService::log(
            'RETURN',
            'Pengembalian',
            'User mengembalikan peminjaman ID: ' . $request->id_peminjaman
        );

        return redirect()->route('riwayatPinjam')
            ->with('success', 'Data pengembalian berhasil ditambahkan');
    }
}
