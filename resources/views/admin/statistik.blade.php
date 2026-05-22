<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistik</title>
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
            <a href="/admin/dashboard" class="flex items-center gap-3 px-5 py-2 text-slate-400 hover:text-slate-200">
                <i class="ti ti-layout-dashboard"></i> Dashboard
            </a>
            <a href="/admin/buku" class="flex items-center gap-3 px-5 py-2 text-slate-400 hover:text-slate-200">
                <i class="ti ti-books"></i> Kelola Buku
            </a>
            <a href="/admin/peminjaman" class="flex items-center gap-3 px-5 py-2 text-slate-400 hover:text-slate-200">
                <i class="ti ti-clock-return"></i> Peminjaman
            </a>
            <a href="/admin/anggota" class="flex items-center gap-3 px-5 py-2 text-slate-400 hover:text-slate-200">
                <i class="ti ti-users"></i> Anggota
            </a>
            <p class="px-5 py-2 mt-2 text-xs text-slate-500 tracking-wider">LAPORAN</p>
            <a href="/admin/statistik" class="flex items-center gap-3 px-5 py-2 text-blue-400 bg-[#1e2d4a] border-r-2 border-blue-500">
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
            <h1 class="font-medium text-slate-100">Statistik</h1>
            <div class="flex items-center gap-3">
                <i class="ti ti-bell text-slate-400 text-lg"></i>
                <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-xs font-medium">A</div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6">

            <div class="grid grid-cols-3 gap-4 mb-6">
                <div class="bg-[#161b27] border border-slate-700 rounded-xl p-4">
                    <p class="text-xs text-slate-500 mb-1">Total Buku</p>
                    <p class="text-2xl font-medium text-slate-100">{{ $totalBuku }}</p>
                </div>
                <div class="bg-[#161b27] border border-slate-700 rounded-xl p-4">
                    <p class="text-xs text-slate-500 mb-1">Total Anggota</p>
                    <p class="text-2xl font-medium text-slate-100">{{ $totalAnggota }}</p>
                </div>
                <div class="bg-[#161b27] border border-slate-700 rounded-xl p-4">
                    <p class="text-xs text-slate-500 mb-1">Total Peminjaman</p>
                    <p class="text-2xl font-medium text-slate-100">{{ $totalPeminjaman }}</p>
                </div>
                <div class="bg-[#161b27] border border-slate-700 rounded-xl p-4">
                    <p class="text-xs text-slate-500 mb-1">Sudah Dikembalikan</p>
                    <p class="text-2xl font-medium text-emerald-400">{{ $totalDikembalikan }}</p>
                </div>
                <div class="bg-[#161b27] border border-slate-700 rounded-xl p-4">
                    <p class="text-xs text-slate-500 mb-1">Terlambat</p>
                    <p class="text-2xl font-medium text-red-400">{{ $totalTerlambat }}</p>
                </div>
                <div class="bg-[#161b27] border border-slate-700 rounded-xl p-4">
                    <p class="text-xs text-slate-500 mb-1">Total Denda</p>
                    <p class="text-2xl font-medium text-amber-400">Rp {{ number_format($totalDenda, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="bg-[#161b27] border border-slate-700 rounded-xl p-4">
                <p class="text-sm font-medium text-slate-400 mb-4">Peminjaman per bulan ({{ now()->year }})</p>
                @php
                    $bulanNama = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'];
                    $maxTotal = $peminjamanPerBulan->max('total') ?: 1;
                @endphp
                <div class="space-y-3">
                    @foreach($bulanNama as $i => $nama)
                        @php
                            $data = $peminjamanPerBulan->firstWhere('bulan', $i + 1);
                            $total = $data ? $data->total : 0;
                            $persen = ($total / $maxTotal) * 100;
                        @endphp
                        <div class="flex items-center gap-3">
                            <span class="text-xs text-slate-400 w-8">{{ $nama }}</span>
                            <div class="flex-1 bg-slate-700 rounded-full h-2">
                                <div class="bg-blue-500 h-2 rounded-full transition-all" style="width:{{ $persen }}%"></div>
                            </div>
                            <span class="text-xs text-slate-500 w-6 text-right">{{ $total }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

        </main>
    </div>

</body>
</html>