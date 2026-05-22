<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with(['user', 'buku'])
                        ->latest()
                        ->paginate(10);
        return view('admin.peminjaman.index', compact('peminjamans'));
    }

    public function approve(Peminjaman $peminjaman)
    {
        $peminjaman->update(['status' => 'dipinjam']);
        $peminjaman->buku->decrement('stok');
        return back()->with('success', 'Peminjaman disetujui!');
    }

    public function tolak(Peminjaman $peminjaman)
    {
        $peminjaman->update(['status' => 'ditolak']);
        return back()->with('success', 'Peminjaman ditolak!');
    }

    public function kembalikan(Peminjaman $peminjaman)
    {
        $tglKembali = now();
        $denda = 0;

        if ($tglKembali->gt($peminjaman->tgl_kembali)) {
            $selisih = $tglKembali->diffInDays($peminjaman->tgl_kembali);
            $denda = $selisih * 1000;
        }

        $peminjaman->update([
            'status'             => 'dikembalikan',
            'tgl_aktual_kembali' => $tglKembali,
            'denda'              => $denda,
        ]);

        $peminjaman->buku->increment('stok');

        return back()->with('success', 'Buku berhasil dikembalikan!');
    }
}