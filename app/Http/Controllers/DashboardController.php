<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengguna;
use App\Models\Alat;
use App\Models\peminjaman;
use App\Models\pengembalian;

class DashboardController extends Controller
{
    public function index()
    {
        $data = array(
            "title" => "Dashboard",
            "jumlahPengguna" => Pengguna::count(),
            "jumlahAlat" => Alat::count(),
            "jumlahPeminjaman" => peminjaman::count(),
            "jumlahPengembalian" => pengembalian::count(),
        );
        return view('dashboard', $data);
    }
}
