<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Berita - Intellecta Fencing Club</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#F8F9FA] font-['Plus_Jakarta_Sans'] text-slate-800 antialiased min-h-screen flex">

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

                <a href="{{ route('admin.news') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl bg-[#E63946] text-white font-semibold text-sm transition-all shadow-md shadow-[#E63946]/20">
                    <i class="fas fa-newspaper w-5"></i>
                    <span>Kelola Berita</span>
                </a>

                <a href="{{ route('admin.gallery') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 font-medium text-sm transition-all group">
                    <i class="fas fa-images w-5 text-slate-400 group-hover:text-[#E63946] transition-colors"></i>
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

    <main class="flex-1 flex flex-col min-h-screen overflow-x-hidden">
        
        <header class="h-16 border-b border-slate-200/80 bg-white px-8 flex items-center justify-between shadow-sm shadow-slate-100/40">
            <h1 class="text-xs font-medium text-slate-400">Kelola Konten / Berita & Pengumuman / <span class="text-slate-700 font-semibold">Edit Artikel</span></h1>
        </header>

        <div class="p-8 max-w-3xl w-full mx-auto space-y-6 flex-1">
            
            <div>
                <a href="{{ route('admin.news') }}" class="inline-flex items-center text-xs font-semibold text-slate-500 hover:text-[#E63946] transition-colors gap-2 group">
                    <i class="fas fa-arrow-left group-hover:-translate-x-0.5 transition-transform"></i> Kembali ke Daftar Berita
                </a>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-8 space-y-6">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Perbarui Artikel Berita</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Ubah rincian informasi di bawah untuk memperbarui data artikel yang sudah ada.</p>
                </div>

                <form action="{{ route('admin.news.update', $news->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="space-y-2">
                        <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider">Judul Berita</label>
                        <input type="text" name="title" value="{{ old('title', $news->title) }}" required class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl px-4 py-3.5 focus:outline-none focus:border-[#E63946] focus:bg-white transition-all text-slate-800 font-medium">
                    </div>

                    <div class="space-y-2">
                        <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider">Penulis / Author</label>
                        <input type="text" name="author" value="{{ old('author', $news->author) }}" required class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl px-4 py-3.5 focus:outline-none focus:border-[#E63946] focus:bg-white transition-all text-slate-800 font-medium" placeholder="Nama penulis berita...">
                        @error('author')
                            <p class="text-red-500 text-[10px] mt-1 pl-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider">Foto Sampul (Opsional)</label>
                        
                        @if($news->image)
                            <div class="mb-3 flex items-center space-x-4 p-3 bg-slate-50 rounded-xl border border-slate-100 w-fit">
                                <img src="{{ asset('storage/' . $news->image) }}" alt="Sampul Sekarang" class="h-16 w-24 object-cover rounded-lg border border-slate-200 shadow-sm">
                                <div class="text-[11px]">
                                    <p class="text-slate-500 font-medium">Gambar aktif saat ini</p>
                                    <p class="text-slate-400 text-[10px]">Biarkan kosong jika tidak ingin diganti</p>
                                </div>
                            </div>
                        @endif

                        <div class="w-full text-xs bg-slate-50 border border-slate-200 border-dashed rounded-xl px-4 py-3 flex items-center text-slate-500">
                            <input type="file" name="image" class="w-full file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#E63946]/10 file:text-[#E63946] hover:file:bg-[#E63946]/20 file:cursor-pointer cursor-pointer">
                        </div>
                        <p class="text-[10px] text-slate-400">Format yang didukung: JPG, JPEG, PNG. Maksimal ukuran file 2MB.</p>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider">Isi Konten Informasi</label>
                        <textarea name="content" required rows="10" class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl px-4 py-3.5 focus:outline-none focus:border-[#E63946] focus:bg-white transition-all text-slate-800 leading-relaxed">{{ old('content', $news->content) }}</textarea>
                    </div>

                    <div class="pt-2 flex justify-end gap-3">
                        <a href="{{ route('admin.news') }}" class="px-5 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold transition-colors">
                            Batalkan
                        </a>
                        <button type="submit" class="bg-[#E63946] hover:bg-[#D62839] text-white text-xs font-semibold px-6 py-3 rounded-xl transition-all shadow-md shadow-[#E63946]/10 flex items-center gap-2">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <footer class="p-6 text-center text-[11px] text-slate-400 border-t border-slate-200/60 bg-white">
            &copy; 2026 Intellecta Fencing Club Admin System. All Rights Reserved.
        </footer>
    </main>

</body>
</html>