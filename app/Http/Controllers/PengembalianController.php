<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\pengembalian;
use App\Models\peminjaman;
use App\Models\Alat;
use App\Models\Pengguna;

class PengembalianController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Data Pengembalian',
            'menuAdminPengembalian'   => 'active',
            'pengembalian' => pengembalian::orderBy('id_pengembalian', 'desc')->get(),
        ];
        return view('admin.pengembalian.index', $data);
    }

    public function petugasIndex()
    {
        $title = "Pemantauan Pengembalian";
        $menuPetugasPengembalian = "active";

        $pengembalian = Pengembalian::with(['peminjaman.alat', 'peminjaman.pengguna'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('petugas.pengembalian.index', compact('title', 'pengembalian', 'menuPetugasPengembalian'));
    }


    public function petugasShow($id)
    {
        $title = "Detail Pengembalian";

        $data = Pengembalian::with(['peminjaman.alat', 'peminjaman.pengguna'])
            ->findOrFail($id);

        return view('petugas.pengembalian.show', compact('title', 'data'));
    }


    public function petugasSetujui($id)
    {
        $pengembalian = Pengembalian::findOrFail($id);

        // update status peminjaman to finished
        $pengembalian->peminjaman->status = 'selesai';
        $pengembalian->peminjaman->save();

        // Update alat condition
        $alat = Alat::findOrFail($pengembalian->peminjaman->id_alat);
        $alat->kondisi = $pengembalian->kondisi_pengembalian;
        $alat->save();

        return redirect()->route('petugasPengembalian')
            ->with('success', 'Pengembalian berhasil disetujui');
    }


    public function petugasTolak($id)
    {
        $pengembalian = Pengembalian::findOrFail($id);

        // revert peminjaman status back to 'disetujui' (return rejected)
        $pengembalian->peminjaman->status = 'disetujui';
        $pengembalian->peminjaman->save();

        return redirect()->route('petugasPengembalian')
            ->with('error', 'Pengembalian ditolak');
    }

    public function laporan()
    {
        $data = [
            'title' => 'Laporan Pengembalian',
            'menuPetugasLaporan'   => 'active',
            'pengembalian' => pengembalian::with(['peminjaman.alat', 'peminjaman.pengguna'])
                ->orderBy('id_pengembalian', 'desc')->get(),
            'pengguna' => Pengguna::all(),
            'alat' => Alat::all(),
        ];
        return view('petugas.pengembalian.laporan', $data);
    }

    public function laporanFilter(Request $request)
    {
        $query = pengembalian::with(['peminjaman.alat', 'peminjaman.pengguna']);

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_pengembalian', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_pengembalian', '<=', $request->tanggal_sampai);
        }

        if ($request->filled('id_pengguna')) {
            $query->whereHas('peminjaman', function ($q) use ($request) {
                $q->where('id_pengguna', $request->id_pengguna);
            });
        }

        if ($request->filled('id_alat')) {
            $query->whereHas('peminjaman', function ($q) use ($request) {
                $q->where('id_alat', $request->id_alat);
            });
        }

        $data = [
            'title' => 'Laporan Pengembalian',
            'menuPetugasLaporan'   => 'active',
            'pengembalian' => $query->orderBy('id_pengembalian', 'desc')->get(),
            'pengguna' => Pengguna::all(),
            'alat' => Alat::all(),
            'filters' => $request->all(),
        ];
        return view('petugas.pengembalian.laporan', $data);
    }

    public function laporanCetak(Request $request)
    {
        $query = pengembalian::with(['peminjaman.alat', 'peminjaman.pengguna']);

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_pengembalian', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_pengembalian', '<=', $request->tanggal_sampai);
        }

        if ($request->filled('id_pengguna')) {
            $query->whereHas('peminjaman', function ($q) use ($request) {
                $q->where('id_pengguna', $request->id_pengguna);
            });
        }

        if ($request->filled('id_alat')) {
            $query->whereHas('peminjaman', function ($q) use ($request) {
                $q->where('id_alat', $request->id_alat);
            });
        }

        $data = [
            'title' => 'Laporan Pengembalian',
            'pengembalian' => $query->orderBy('id_pengembalian', 'desc')->get(),
            'filters' => $request->all(),
        ];
        return view('petugas.pengembalian.laporan_cetak', $data);
    }
}
