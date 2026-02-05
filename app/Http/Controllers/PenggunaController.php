<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PenggunaController extends Controller
{
    public function index()
    {
        $data = array(
            "title" => "Data Pengguna",
            "menuAdminUser" => "active",
            "user" => Pengguna::orderBy('id_pengguna', 'desc')->get(),
        );
        return view('admin.user.index', $data);
    }

    public function create()
    {
        $data = array(
            "title" => "Tambah Data User",
            "menuAdminUser" => "active",
        );
        return view('admin.user.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'username' => 'required|unique:pengguna,username',
            'email' => 'required|unique:pengguna,email',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|in:admin,petugas,peminjam',
        ],[
            'nama.required' => 'Nama harus diisi',
            'username.required' => 'Username harus diisi',
            'username.unique' => 'Username sudah terdaftar',
            'email.required' => 'Email harus diisi',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
            'role.required' => 'Role harus dipilih',
            'role.in' => 'Role tidak valid',
        ]);

        $user = new Pengguna();
        $user->nama = $request->nama;
        $user->username = $request->username;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role = $request->role;
        $user->save();

        
        return redirect()->route('user')->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = array(
            "title" => "Edit Data User",
            "menuAdminUser" => "active",
            "user" => Pengguna::findOrFail($id),
        );
        return view('admin.user.edit', $data);  
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'username' => 'required|unique:pengguna,username,' . $id . ',id_pengguna',
            'email' => 'required|unique:pengguna,email,' . $id . ',id_pengguna',
            'password' => 'nullable|min:8|confirmed',
            'role' => 'required|in:admin,petugas,peminjam',
        ],[
            'nama.required' => 'Nama harus diisi',
            'username.required' => 'Username harus diisi',
            'username.unique' => 'Username sudah terdaftar',
            'email.required' => 'Email harus diisi',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
            'role.required' => 'Role harus dipilih',
            'role.in' => 'Role tidak valid',
        ]);

        $user = Pengguna::findOrFail($id);
        $user->nama = $request->nama;
        $user->username = $request->username;
        $user->email = $request->email;
        $user->role = $request->role;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        
        return redirect()->route('user')->with('success', 'Data berhasil diubah.');
    }

    public function destroy($id)
    {
        $user = Pengguna::findOrFail($id);
        $user->delete();

        return redirect()->route('user')->with('success', 'Data berhasil dihapus.');
    }
}
