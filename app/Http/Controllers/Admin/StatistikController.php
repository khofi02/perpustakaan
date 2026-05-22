<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;

class StatistikController extends Controller
{
    public function index()
    {
        $totalBuku = Buku::count();
        $totalAnggota = User::where('role', 'peminjam')->count();
        $totalPeminjaman = Peminjaman::count();
        $totalDikembalikan = Peminjaman::where('status', 'dikembalikan')->count();
        $totalTerlambat = Peminjaman::where('status', 'dipinjam')
                            ->where('tgl_kembali', '<', now())
                            ->count();
        $totalDenda = Peminjaman::sum('denda');

        $peminjamanPerBulan = Peminjaman::selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')
                                ->whereYear('created_at', now()->year)
                                ->groupBy('bulan')
                                ->orderBy('bulan')
                                ->get();

        return view('admin.statistik', compact(
            'totalBuku', 'totalAnggota', 'totalPeminjaman',
            'totalDikembalikan', 'totalTerlambat', 'totalDenda',
            'peminjamanPerBulan'
        ));
    }
}