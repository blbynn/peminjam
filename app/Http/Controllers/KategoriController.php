<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Data Kategori',
            'menuAdminKategori'   => 'active',
            'kategori' => Kategori::orderBy('id_kategori', 'desc')->get(),
        ];
        return view('admin.kategori.index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Kategori',
            'menuAdminKategori'   => 'active',
        ];
        return view('admin.kategori.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori' => 'required',
        ]);

        Kategori::create($request->all());

        return redirect()->route('kategori')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Kategori',
            'menuAdminKategori'   => 'active',
            'kategori' => Kategori::find($id),
        ];
        return view('admin.kategori.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kategori' => 'required',
        ]);

        Kategori::find($id)->update($request->all());

        return redirect()->route('kategori')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        Kategori::find($id)->delete();

        return redirect()->route('kategori')->with('success', 'Data berhasil dihapus');
    }
}
