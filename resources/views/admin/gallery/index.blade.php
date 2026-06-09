<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Foto - Intellecta Fencing Club</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#F8F9FA] font-['Plus_Jakarta_Sans'] text-slate-800 antialiased min-h-screen flex">

    <!-- SIDEBAR (Navigasi Kiri) -->
    <aside class="w-64 bg-white border-r border-slate-200/80 flex flex-col justify-between hidden md:flex z-10">
        <div class="p-6 space-y-8">
            <div class="flex items-center space-x-3">
                <img src="{{ asset('images/INTELLECTA LOGO.jpg') }}" alt="Logo" class="h-9 w-9 object-cover rounded-lg bg-white border border-slate-200 p-0.5" style="width: 36px; height: 36px;">
                <span class="text-xs font-bold tracking-wider text-slate-900">INTELLECTA ADMIN</span>
            </div>

            <nav class="space-y-1.5">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest pl-3 mb-2">Menu Utama</p>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 font-medium text-sm transition-all group">
                    <i class="fas fa-chart-pie w-5 text-slate-400 group-hover:text-[#E63946] transition-colors"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.news') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 font-medium text-sm transition-all group">
                    <i class="fas fa-newspaper w-5 text-slate-400 group-hover:text-[#E63946] transition-colors"></i>
                    <span>Kelola Berita</span>
                </a>
                <a href="{{ route('admin.gallery') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl bg-[#E63946] text-white font-semibold text-sm transition-all shadow-md shadow-[#E63946]/20">
                    <i class="fas fa-images w-5"></i>
                    <span>Galeri Foto</span>
                </a>
            </nav>
        </div>
        <div class="p-6 border-t border-slate-100">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center space-x-3 px-4 py-3 rounded-xl text-[#E63946] hover:bg-[#E63946]/5 font-semibold text-sm transition-all">
                    <i class="fas fa-sign-out-alt w-5"></i>
                    <span>Keluar Sistem</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- KONTEN UTAMA -->
    <main class="flex-1 flex flex-col min-h-screen overflow-x-hidden">
        <header class="h-16 border-b border-slate-200/80 bg-white px-8 flex items-center justify-between shadow-sm shadow-slate-100/40">
            <h1 class="text-xs font-medium text-slate-400">Kelola Konten / <span class="text-slate-700 font-semibold">Galeri Foto</span></h1>
        </header>

        <div class="p-8 max-w-7xl w-full mx-auto space-y-8 flex-1">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Dokumentasi Galeri</h2>
            </div>

            <!-- Notifikasi Sukses -->
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs p-4 rounded-xl shadow-sm">
                    <i class="fas fa-check-circle mr-2 text-emerald-500"></i> {{ session('success') }}
                </div>
            @endif

            <!-- Form Unggah Foto Baru -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
                <h3 class="text-sm font-bold text-slate-800 mb-4"><i class="fas fa-upload mr-1.5 text-[#E63946]"></i> Unggah Foto Baru</h3>
                <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                    @csrf
                    <div>
                        <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Keterangan / Judul Foto</label>
                        <input type="text" name="title" required placeholder="Contoh: Latihan Rutin Sabtuan" class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 focus:outline-none focus:border-[#E63946] transition-colors text-slate-700">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Pilih File Gambar</label>
                        <input type="file" name="image" required class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl px-2 py-2 focus:outline-none focus:border-[#E63946] text-slate-500 file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#E63946]/10 file:text-[#E63946] hover:file:bg-[#E63946]/20">
                    </div>
                    <button type="submit" class="bg-[#E63946] hover:bg-[#D62839] text-white text-xs font-semibold py-3 rounded-xl transition-all shadow-md shadow-[#E63946]/10 flex items-center justify-center gap-2">
                        <i class="fas fa-cloud-upload-alt"></i> Simpan
                    </button>
                </form>
            </div>

            <!-- Grid Tampilan Foto dari Database -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @forelse($galleries as $gallery)
                    <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-sm group hover:shadow-md transition-all flex flex-col justify-between">
                        <div class="relative overflow-hidden aspect-video bg-slate-100">
                            <img src="{{ asset('storage/' . $gallery->image_path) }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        </div>
                        <div class="p-4 flex items-center justify-between gap-3 bg-slate-50/50">
                            <span class="text-xs font-semibold text-slate-700 truncate" title="{{ $gallery->title }}">{{ $gallery->title }}</span>
                            <form action="{{ route('admin.gallery.destroy', $gallery->id) }}" method="POST" onsubmit="return confirm('Hapus foto ini dari database?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-7 h-7 rounded-lg bg-red-50 text-[#E63946] hover:bg-[#E63946] hover:text-white flex items-center justify-center text-xs transition-colors" title="Hapus Foto">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-2xl border border-slate-200/80 p-16 text-center shadow-sm flex flex-col items-center justify-center space-y-2">
                        <i class="fas fa-images text-3xl text-slate-300"></i>
                        <p class="text-xs text-slate-400 font-normal">Belum ada koleksi foto di database. Silakan upload foto pertama Anda di atas!</p>
                    </div>
                @endforelse
            </div>
        </div>

        <footer class="p-6 text-center text-[11px] text-slate-400 border-t border-slate-200/60 bg-white">
            &copy; 2026 Intellecta Fencing Club Admin System. All Rights Reserved.
        </footer>
    </main>

</body>
</html>