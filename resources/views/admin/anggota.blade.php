<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Anggota</title>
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
            <a href="/admin/anggota" class="flex items-center gap-3 px-5 py-2 text-blue-400 bg-[#1e2d4a] border-r-2 border-blue-500">
                <i class="ti ti-users"></i> Anggota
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
            <h1 class="font-medium text-slate-100">Kelola Anggota</h1>
            <div class="flex items-center gap-3">
                <i class="ti ti-bell text-slate-400 text-lg"></i>
                <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-xs font-medium">A</div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6">

            <div class="bg-[#161b27] border border-slate-700 rounded-xl overflow-hidden">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-700">
                            <th class="text-left py-3 px-4 text-slate-500">Nama</th>
                            <th class="text-left py-3 px-4 text-slate-500">Email</th>
                            <th class="text-left py-3 px-4 text-slate-500">Terdaftar</th>
                            <th class="text-left py-3 px-4 text-slate-500">Total Pinjam</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($anggotas as $anggota)
                        <tr class="border-b border-slate-800 hover:bg-slate-800/30">
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-7 h-7 rounded-full bg-blue-600 flex items-center justify-center text-xs font-medium">
                                        {{ strtoupper(substr($anggota->name, 0, 1)) }}
                                    </div>
                                    <span class="text-slate-300">{{ $anggota->name }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-slate-400">{{ $anggota->email }}</td>
                            <td class="py-3 px-4 text-slate-400">{{ $anggota->created_at->format('d M Y') }}</td>
                            <td class="py-3 px-4">
                                <span class="bg-blue-900 text-blue-400 px-2 py-0.5 rounded-full text-xs">
                                    {{ $anggota->peminjamans->count() }} buku
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-slate-500">Belum ada anggota</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $anggotas->links() }}
            </div>

        </main>
    </div>

</body>
</html>