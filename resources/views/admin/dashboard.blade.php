<!DOCTYPE html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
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
            <p class="px-5 py-2 text-xs text-slate-500 tracking-wider">MENU UTAMA</p>
            <a href="#" class="flex items-center gap-3 px-5 py-2 text-blue-400 bg-[#1e2d4a] border-r-2 border-blue-500">
                <i class="ti ti-layout-dashboard"></i> Dashboard
            <a href="/admin/buku" class="flex items-center gap-3 px-5 py-2 text-slate-400 hover:text-slate-200">
                <i class="ti ti-books"></i> Kelola Buku
            </a>
            <a href="/admin/peminjaman" class="flex items-center gap-3 px-5 py-2 text-slate-400 hover:text-slate-200">
                <i class="ti ti-clock-return"></i> Peminjaman
            </a>
            </a>
            <a href="/admin/anggota" class="flex items-center gap-3 px-5 py-2 text-slate-400 hover:text-slate-200">
                <i class="ti ti-users"></i> Anggota
            </a>
            <p class="px-5 py-2 mt-2 text-xs text-slate-500 tracking-wider">LAPORAN</p>
            <a href="/admin/statistik" class="flex items-center gap-3 px-5 py-2 text-slate-400 hover:text-slate-200">
                <i class="ti ti-chart-bar"></i> Statistik
            </a>
        </nav>
        <div class="p-5 border-t border-slate-700">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-3 text-slate-400 hover:text-slate-200 w-full">
                    <i class="ti ti-logout"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="h-14 bg-[#161b27] border-b border-slate-700 flex items-center justify-between px-6 flex-shrink-0">
            <h1 class="font-medium text-slate-100">Dashboard Admin</h1>
            <div class="flex items-center gap-3">
                <i class="ti ti-bell text-slate-400 text-lg"></i>
                <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-xs font-medium">A</div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6">
            <div class="grid grid-cols-4 gap-3 mb-6">
                <div class="bg-[#161b27] border border-slate-700 rounded-xl p-4">
                    <p class="text-xs text-slate-500 mb-1">Total Buku</p>
                    <p class="text-2xl font-medium text-slate-100">{{ $totalBuku }}</p>
                </div>
                <div class="bg-[#161b27] border border-slate-700 rounded-xl p-4">
                    <p class="text-xs text-slate-500 mb-1">Dipinjam</p>
                    <p class="text-2xl font-medium text-slate-100">{{ $totalDipinjam }}</p>
                </div>
                <div class="bg-[#161b27] border border-slate-700 rounded-xl p-4">
                    <p class="text-xs text-slate-500 mb-1">Total Anggota</p>
                    <p class="text-2xl font-medium text-slate-100">{{ $totalAnggota }}</p>
                </div>
                <div class="bg-[#161b27] border border-slate-700 rounded-xl p-4">
                    <p class="text-xs text-slate-500 mb-1">Terlambat</p>
                    <p class="text-2xl font-medium text-slate-100">{{ $totalTerlambat }}</p>
                </div>
            </div>

 <div class="grid grid-cols-2 gap-4">
    <div class="bg-[#161b27] border border-slate-700 rounded-xl p-4">
        <p class="text-sm font-medium text-slate-400 mb-3">Peminjaman terbaru</p>
        <table class="w-full text-xs">
            <thead>
                <tr class="border-b border-slate-700">
                    <th class="text-left py-2 px-2 text-slate-500">Anggota</th>
                    <th class="text-left py-2 px-2 text-slate-500">Buku</th>
                    <th class="text-left py-2 px-2 text-slate-500">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamans as $p)
                <tr class="border-b border-slate-800">
                    <td class="py-2 px-2 text-slate-300">{{ $p->user->name }}</td>
                    <td class="py-2 px-2 text-slate-300">{{ $p->buku->judul }}</td>
                    <td class="py-2 px-2">
                        @if($p->status == 'menunggu')
                            <span class="bg-yellow-900 text-yellow-400 px-2 py-0.5 rounded-full">Menunggu</span>
                        @elseif($p->status == 'dipinjam')
                            <span class="bg-emerald-900 text-emerald-400 px-2 py-0.5 rounded-full">Dipinjam</span>
                        @elseif($p->status == 'dikembalikan')
                            <span class="bg-blue-900 text-blue-400 px-2 py-0.5 rounded-full">Dikembalikan</span>
                        @elseif($p->status == 'ditolak')
                            <span class="bg-red-900 text-red-400 px-2 py-0.5 rounded-full">Ditolak</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="py-4 text-center text-slate-500">Belum ada peminjaman</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

                <div class="bg-[#161b27] border border-slate-700 rounded-xl p-4">
                    <p class="text-sm font-medium text-slate-400 mb-4">Kategori terpopuler</p>
                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <span class="text-xs text-slate-400 w-20">Fiksi</span>
                            <div class="flex-1 bg-slate-700 rounded-full h-1.5"><div class="bg-blue-500 h-1.5 rounded-full" style="width:85%"></div></div>
                            <span class="text-xs text-slate-500 w-7 text-right">85%</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-xs text-slate-400 w-20">Teknologi</span>
                            <div class="flex-1 bg-slate-700 rounded-full h-1.5"><div class="bg-emerald-500 h-1.5 rounded-full" style="width:62%"></div></div>
                            <span class="text-xs text-slate-500 w-7 text-right">62%</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-xs text-slate-400 w-20">Sains</span>
                            <div class="flex-1 bg-slate-700 rounded-full h-1.5"><div class="bg-violet-500 h-1.5 rounded-full" style="width:48%"></div></div>
                            <span class="text-xs text-slate-500 w-7 text-right">48%</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-xs text-slate-400 w-20">Sejarah</span>
                            <div class="flex-1 bg-slate-700 rounded-full h-1.5"><div class="bg-amber-500 h-1.5 rounded-full" style="width:35%"></div></div>
                            <span class="text-xs text-slate-500 w-7 text-right">35%</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-xs text-slate-400 w-20">Pendidikan</span>
                            <div class="flex-1 bg-slate-700 rounded-full h-1.5"><div class="bg-red-500 h-1.5 rounded-full" style="width:22%"></div></div>
                            <span class="text-xs text-slate-500 w-7 text-right">22%</span>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

</body>
</html>