<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Intellecta Fencing Club</title>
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
                
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl bg-[#E63946] text-white font-semibold text-sm transition-all shadow-md shadow-[#E63946]/20">
                    <i class="fas fa-chart-pie w-5"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.news') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 font-medium text-sm transition-all group">
                    <i class="fas fa-newspaper w-5 text-slate-400 group-hover:text-[#E63946] transition-colors"></i>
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
            <h1 class="text-xs font-medium text-slate-400">Ringkasan Sistem / <span class="text-slate-700 font-semibold">Dashboard</span></h1>
            <div class="flex items-center space-x-3">
                <div class="text-right hidden sm:block">
                    <p class="text-xs font-bold text-slate-800">Administrator</p>
                    <p class="text-[10px] text-slate-400">admin@intellectafencing.com</p>
                </div>
                <div class="h-8 w-8 rounded-full bg-[#E63946] text-white flex items-center justify-center font-bold text-xs shadow-sm">
                    A
                </div>
            </div>
        </header>

        <div class="p-8 max-w-7xl w-full mx-auto space-y-8 flex-1">
            
            <div class="bg-white p-8 rounded-2xl border border-slate-200/60 flex flex-col md:flex-row justify-between items-center gap-6 shadow-sm">
                <div class="space-y-1.5 text-center md:text-left">
                    <h2 class="text-xl font-bold tracking-tight text-slate-900">Selamat Datang Kembali, Coach! 👋</h2>
                    <p class="text-xs text-slate-500 font-normal leading-relaxed">Panel ini siap digunakan untuk mengelola data informasi, jadwal, dan dokumentasi emas para atlet Intellecta Fencing Club.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-2xl border border-slate-200/60 flex items-center justify-between shadow-sm hover:shadow-md transition-shadow">
                    <div class="space-y-1">
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Berita</p>
                        <p class="text-3xl font-extrabold text-slate-800">{{ $totalNews }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 text-lg">
                        <i class="fas fa-file-alt"></i>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-200/60 flex items-center justify-between shadow-sm hover:shadow-md transition-shadow">
                    <div class="space-y-1">
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Foto Dokumentasi</p>
                        <p class="text-3xl font-extrabold text-slate-800">{{ $totalGallery }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600 text-lg">
                        <i class="fas fa-images"></i>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-200/60 flex items-center justify-between shadow-sm hover:shadow-md transition-shadow sm:col-span-2 lg:col-span-1">
                    <div class="space-y-1">
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Sistem Keamanan</p>
                        <p class="text-xs font-bold text-emerald-600 flex items-center gap-1.5 pt-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            Terproteksi Aktif
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 text-lg">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                </div>
            </div>

        </div>

        <footer class="p-6 text-center text-[11px] text-slate-400 border-t border-slate-200/60 bg-white">
            &copy; 2026 Intellecta Fencing Club Admin System. All Rights Reserved.
        </footer>
    </main>

</body>
</html>