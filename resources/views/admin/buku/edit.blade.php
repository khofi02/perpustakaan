<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku</title>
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
            <a href="/admin/buku" class="flex items-center gap-3 px-5 py-2 text-blue-400 bg-[#1e2d4a] border-r-2 border-blue-500">
                <i class="ti ti-books"></i> Kelola Buku
            </a>
            <a href="#" class="flex items-center gap-3 px-5 py-2 text-slate-400 hover:text-slate-200">
                <i class="ti ti-clock-return"></i> Peminjaman
            </a>
            <a href="#" class="flex items-center gap-3 px-5 py-2 text-slate-400 hover:text-slate-200">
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
            <h1 class="font-medium text-slate-100">Edit Buku</h1>
            <div class="flex items-center gap-3">
                <i class="ti ti-bell text-slate-400 text-lg"></i>
                <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-xs font-medium">A</div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6">
            <div class="max-w-2xl">
                <form method="POST" action="{{ route('admin.buku.update', $buku->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="bg-[#161b27] border border-slate-700 rounded-xl p-6 space-y-4">

                        <div>
                            <label class="text-xs text-slate-400 mb-1 block">Judul Buku *</label>
                            <input type="text" name="judul" value="{{ old('judul', $buku->judul) }}" class="w-full bg-[#0f1117] border border-slate-700 rounded-lg px-3 py-2 text-slate-200 text-sm focus:outline-none focus:border-blue-500">
                            @error('judul')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="text-xs text-slate-400 mb-1 block">Penulis *</label>
                                <select name="penulis_id" class="w-full bg-[#0f1117] border border-slate-700 rounded-lg px-3 py-2 text-slate-200 text-sm focus:outline-none focus:border-blue-500">
                                    <option value="">Pilih Penulis</option>
                                    @foreach($penulises as $penulis)
                                        <option value="{{ $penulis->id }}" {{ old('penulis_id', $buku->penulis_id) == $penulis->id ? 'selected' : '' }}>{{ $penulis->nama }}</option>
                                    @endforeach
                                </select>
                                @error('penulis_id')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="text-xs text-slate-400 mb-1 block">Kategori *</label>
                                <select name="kategori_id" class="w-full bg-[#0f1117] border border-slate-700 rounded-lg px-3 py-2 text-slate-200 text-sm focus:outline-none focus:border-blue-500">
                                    <option value="">Pilih Kategori</option>
                                    @foreach($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}" {{ old('kategori_id', $buku->kategori_id) == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama }}</option>
                                    @endforeach
                                </select>
                                @error('kategori_id')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="text-xs text-slate-400 mb-1 block">ISBN</label>
                                <input type="text" name="isbn" value="{{ old('isbn', $buku->isbn) }}" class="w-full bg-[#0f1117] border border-slate-700 rounded-lg px-3 py-2 text-slate-200 text-sm focus:outline-none focus:border-blue-500">
                            </div>
                            <div>
                                <label class="text-xs text-slate-400 mb-1 block">Stok *</label>
                                <input type="number" name="stok" value="{{ old('stok', $buku->stok) }}" min="0" class="w-full bg-[#0f1117] border border-slate-700 rounded-lg px-3 py-2 text-slate-200 text-sm focus:outline-none focus:border-blue-500">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="text-xs text-slate-400 mb-1 block">Tahun Terbit</label>
                                <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" class="w-full bg-[#0f1117] border border-slate-700 rounded-lg px-3 py-2 text-slate-200 text-sm focus:outline-none focus:border-blue-500">
                            </div>
                            <div>
                                <label class="text-xs text-slate-400 mb-1 block">Penerbit</label>
                                <input type="text" name="penerbit" value="{{ old('penerbit', $buku->penerbit) }}" class="w-full bg-[#0f1117] border border-slate-700 rounded-lg px-3 py-2 text-slate-200 text-sm focus:outline-none focus:border-blue-500">
                            </div>
                        </div>

                        <div>
                            <label class="text-xs text-slate-400 mb-1 block">Cover Buku</label>
                            @if($buku->cover)
                                <img src="{{ asset('storage/' . $buku->cover) }}" class="w-16 h-20 object-cover rounded mb-2">
                            @endif
                            <input type="file" name="cover" accept="image/*" class="w-full bg-[#0f1117] border border-slate-700 rounded-lg px-3 py-2 text-slate-400 text-sm">
                        </div>

                        <div>
                            <label class="text-xs text-slate-400 mb-1 block">Deskripsi</label>
                            <textarea name="deskripsi" rows="3" class="w-full bg-[#0f1117] border border-slate-700 rounded-lg px-3 py-2 text-slate-200 text-sm focus:outline-none focus:border-blue-500">{{ old('deskripsi', $buku->deskripsi) }}</textarea>
                        </div>

                        <div class="flex gap-3 pt-2">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-6 py-2 rounded-lg">
                                Update
                            </button>
                            <a href="{{ route('admin.buku.index') }}" class="bg-slate-700 hover:bg-slate-600 text-slate-200 text-sm px-6 py-2 rounded-lg">
                                Batal
                            </a>
                        </div>

                    </div>
                </form>
            </div>
        </main>
    </div>

</body>
</html>