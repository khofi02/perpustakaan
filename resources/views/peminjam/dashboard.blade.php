<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Peminjam</title>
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
            <a href="/peminjam/dashboard" class="flex items-center gap-3 px-5 py-2 text-blue-400 bg-[#1e2d4a] border-r-2 border-blue-500">
                <i class="ti ti-layout-dashboard"></i> Beranda
            </a>
            <a href="{{ route('peminjam.riwayat') }}" class="flex items-center gap-3 px-5 py-2 text-slate-400 hover:text-slate-200">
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
            <h1 class="font-medium text-slate-100">Daftar Buku Tersedia</h1>
            <div class="flex items-center gap-3">
                <div class="relative">
                    <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-sm"></i>
                    <input type="text" placeholder="Cari buku..." class="bg-[#0f1117] border border-slate-700 rounded-lg pl-8 pr-3 py-1.5 text-sm text-slate-200 focus:outline-none focus:border-blue-500 w-48">
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6">

            @if(session('success'))
                <div class="bg-emerald-900 text-emerald-400 px-4 py-3 rounded-xl mb-4 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-3 gap-4">
                @forelse($bukus as $buku)
                <div class="bg-[#161b27] border border-slate-700 rounded-xl overflow-hidden hover:border-blue-500 transition-colors">
                    <div class="h-40 bg-[#1e2535] flex items-center justify-center">
                        @if($buku->cover)
                            <img src="{{ asset('storage/' . $buku->cover) }}" class="h-full w-full object-cover">
                        @else
                            <i class="ti ti-book text-slate-600 text-5xl"></i>
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="font-medium text-slate-100 text-sm mb-1 truncate">{{ $buku->judul }}</h3>
                        <p class="text-xs text-slate-500 mb-1">{{ $buku->penulis->nama }}</p>
                        <p class="text-xs text-slate-600 mb-3">{{ $buku->kategori->nama }} • {{ $buku->tahun_terbit }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-xs bg-emerald-900 text-emerald-400 px-2 py-0.5 rounded-full">
                                Stok: {{ $buku->stok }}
                            </span>
                                <form method="POST" action="{{ route('peminjam.pinjam', $buku->id) }}">
                                    @csrf
                                    <button type="submit" class="text-xs bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded-lg">
                                        Pinjam
                                    </button>
                                </form>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-3 text-center py-16 text-slate-500">
                    <i class="ti ti-books text-5xl mb-3 block"></i>
                    Belum ada buku tersedia
                </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $bukus->links() }}
            </div>

        </main>
    </div>

</body>
</html>