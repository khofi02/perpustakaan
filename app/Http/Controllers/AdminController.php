<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalBuku = Buku::count();
        $totalDipinjam = Peminjaman::where('status', 'dipinjam')->count();
        $totalAnggota = User::where('role', 'peminjam')->count();
        $totalTerlambat = Peminjaman::where('status', 'dipinjam')
                            ->where('tgl_kembali', '<', now())
                            ->count();
        $peminjamans = Peminjaman::with(['user', 'buku'])->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalBuku', 'totalDipinjam', 'totalAnggota', 'totalTerlambat', 'peminjamans'
        ));
    }

    public function anggota()
    {
        $anggotas = User::where('role', 'peminjam')->latest()->paginate(10);
        return view('admin.anggota', compact('anggotas'));
    }
}