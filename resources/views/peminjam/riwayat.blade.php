<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pinjam</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
</head>
<body class="bg-[#0f1117] text-slate-200 flex h-screen overflow-hidden">

    <aside class="w-56 bg-[#161b27] border-r border-slate-700 flex flex-col flex-shrink-0">
        <div class="p-5 border-b border-slate-700">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 bg-blue-600 rounded-lg flex items-center justify-center">
                    <i class="ti ti-book text-white text-sm"></i>
                </div>
                <span class="font-medium text-slate-100">Perpustakaan</span>
            </div>
        </div>
        <nav class="flex-1 py-3">
            <p class="px-5 py-2 text-xs text-slate-500 tracking-wider">MENU</p>
            <a href="/peminjam/dashboard" class="flex items-center gap-3 px-5 py-2 text-slate-400 hover:text-slate-200">
                <i class="ti ti-layout-dashboard"></i> Beranda
            </a>
            <a href="/peminjam/riwayat" class="flex items-center gap-3 px-5 py-2 text-blue-400 bg-[#1e2d4a] border-r-2 border-blue-500">
                <i class="ti ti-clock-return"></i> Riwayat Pinjam
            </a>
        </nav>
        <div class="p-4 border-t border-slate-700">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-xs font-medium">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div>
                    <p class="text-sm text-slate-200 font-medium">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-500">Anggota</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-2 text-slate-400 hover:text-slate-200 text-sm w-full">
                    <i class="ti ti-logout"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="h-14 bg-[#161b27] border-b border-slate-700 flex items-center justify-between px-6 flex-shrink-0">
            <h1 class="font-medium text-slate-100">Riwayat Peminjaman</h1>
        </header>

        <main class="flex-1 overflow-y-auto p-6">

            @if(session('success'))
                <div class="bg-emerald-900 text-emerald-400 px-4 py-3 rounded-xl mb-4 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-[#161b27] border border-slate-700 rounded-xl overflow-hidden">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-700">
                            <th class="text-left py-3 px-4 text-slate-500">Buku</th>
                            <th class="text-left py-3 px-4 text-slate-500">Tgl Pinjam</th>
                            <th class="text-left py-3 px-4 text-slate-500">Tgl Kembali</th>
                            <th class="text-left py-3 px-4 text-slate-500">Status</th>
                            <th class="text-left py-3 px-4 text-slate-500">Denda</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peminjamans as $p)
                        <tr class="border-b border-slate-800 hover:bg-slate-800/30">
                            <td class="py-3 px-4 text-slate-300">{{ $p->buku->judul }}</td>
                            <td class="py-3 px-4 text-slate-400">{{ $p->tgl_pinjam }}</td>
                            <td class="py-3 px-4 text-slate-400">{{ $p->tgl_kembali }}</td>
                            <td class="py-3 px-4">
                                @if($p->status == 'menunggu')
                                    <span class="bg-yellow-900 text-yellow-400 px-2 py-0.5 rounded-full text-xs">Menunggu</span>
                                @elseif($p->status == 'dipinjam')
                                    <span class="bg-emerald-900 text-emerald-400 px-2 py-0.5 rounded-full text-xs">Dipinjam</span>
                                @elseif($p->status == 'dikembalikan')
                                    <span class="bg-blue-900 text-blue-400 px-2 py-0.5 rounded-full text-xs">Dikembalikan</span>
                                @elseif($p->status == 'ditolak')
                                    <span class="bg-red-900 text-red-400 px-2 py-0.5 rounded-full text-xs">Ditolak</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-slate-400">
                                @if($p->denda > 0)
                                    <span class="text-red-400">Rp {{ number_format($p->denda, 0, ',', '.') }}</span>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-500">Belum ada riwayat peminjaman</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $peminjamans->links() }}
            </div>

        </main>
    </div>

</body>
</html>