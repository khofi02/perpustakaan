<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamController extends Controller
{
    public function dashboard()
    {
        $bukus = Buku::with(['penulis', 'kategori'])
                     ->where('stok', '>', 0)
                     ->latest()
                     ->paginate(12);
        return view('peminjam.dashboard', compact('bukus'));
    }

    public function pinjam(Request $request, Buku $buku)
    {
        if ($buku->stok <= 0) {
            return back()->with('error', 'Stok buku habis!');
        }

        $sudahPinjam = Peminjaman::where('user_id', auth()->id())
                        ->where('buku_id', $buku->id)
                        ->whereIn('status', ['menunggu', 'dipinjam'])
                        ->exists();

        if ($sudahPinjam) {
            return back()->with('error', 'Kamu sudah meminjam buku ini!');
        }

        Peminjaman::create([
            'user_id'     => auth()->id(),
            'buku_id'     => $buku->id,
            'tgl_pinjam'  => now(),
            'tgl_kembali' => now()->addDays(7),
            'status'      => 'menunggu',
        ]);

        return back()->with('success', 'Permintaan peminjaman berhasil dikirim!');
    }

    public function riwayat()
    {
        $peminjamans = Peminjaman::with('buku')
                        ->where('user_id', auth()->id())
                        ->latest()
                        ->paginate(10);
        return view('peminjam.riwayat', compact('peminjamans'));
    }
}