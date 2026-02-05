<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kategori;
use App\Services\LogActivityService;
use Illuminate\Http\Request;

class AlatController extends Controller
{
    public function index()
    {
        LogActivityService::log('view', 'alat', 'Melihat daftar alat');

        $data = [
            'title' => 'Data Alat',
            'menuAdminAlat'   => 'active',
            'alat' => Alat::orderBy('id_alat', 'desc')->get(),
        ];
        return view('admin.alat.index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Alat',
            'menuAdminAlat'   => 'active',
            'kategori' => Kategori::all(),
        ];
        return view('admin.alat.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_alat' => 'required|unique:alat,kode_alat',
            'nama_alat' => 'required',
            'id_kategori' => 'required',
            'stok' => 'required|integer|min:0',
            'kondisi' => 'required|string',
        ]);

        $alat = $request->all();
        $alat['stok_tersedia'] = $request->stok;
        $created = Alat::create($alat);

        LogActivityService::log('create', 'alat', 'Menambah alat: ' . $request->nama_alat);

        return redirect()->route('alat')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Alat',
            'menuAdminAlat'   => 'active',
            'alat' => Alat::find($id),
        ];
        return view('admin.alat.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_alat' => 'required|unique:alat,kode_alat,',
            'nama_alat' => 'required',
            'id_kategori' => 'required',
            'stok' => 'required|integer|min:0',
            'kondisi' => 'required|string',
        ]);

        $alat = Alat::find($id);
        $data = $request->all();

        // Update stok_tersedia jika stok berubah
        $selisih = $request->stok - $alat->stok;
        $data['stok_tersedia'] = $alat->stok_tersedia + $selisih;

        $alat->update($data);

        LogActivityService::log('update', 'alat', 'Mengubah alat: ' . $request->nama_alat);

        return redirect()->route('alat')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $alat = Alat::find($id);
        $alatName = $alat->nama_alat;
        $alat->delete();

        LogActivityService::log('delete', 'alat', 'Menghapus alat: ' . $alatName);

        return redirect()->route('alat')->with('success', 'Data berhasil dihapus');
    }

    public function alatindex()
    {
        $data = [
            'title' => 'Data Alat',
            'menuAdminAlat'   => 'active',
            'alat' => Alat::orderBy('id_alat', 'desc')->get(),
        ];
        return view('peminjam.alat-index', $data);
    }
}
