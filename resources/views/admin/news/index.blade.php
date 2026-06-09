<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Berita - Intellecta Fencing Club</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
            <h1 class="text-xs font-medium text-slate-400">Kelola Konten / <span class="text-slate-700 font-semibold">Berita & Pengumuman</span></h1>
        </header>

        <div class="p-8 max-w-7xl w-full mx-auto space-y-6 flex-1">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Kabar Arena & Jadwal</h2>
                    <p class="text-xs text-slate-500 font-normal mt-0.5">Total saat ini diterbitkan: {{ $news->count() }} artikel berita.</p>
                </div>
                <a href="{{ route('admin.news.create') }}" class="bg-[#E63946] hover:bg-[#D62839] text-white text-xs font-semibold px-5 py-3 rounded-xl transition-all shadow-md shadow-[#E63946]/10 flex items-center gap-2">
                    <i class="fas fa-plus"></i> Tulis Berita Baru
                </a>
            </div>

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs p-4 rounded-xl shadow-sm">
                    <i class="fas fa-check-circle mr-2 text-emerald-500"></i> {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-sm">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                            <th class="px-6 py-4 w-16 text-center">No</th>
                            <th class="px-6 py-4">Informasi Berita</th>
                            <th class="px-6 py-4 w-40">Tanggal Rilis</th>
                            <th class="px-6 py-4 w-40 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm font-normal text-slate-700">
                        @forelse($news as $index => $item)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4 text-center font-semibold text-slate-400">{{ $index + 1 }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-4">
                                        <img src="{{ $item->image ? asset('storage/'.$item->image) : asset('images/INTELLECTA LOGO.jpg') }}" class="w-12 h-12 object-cover rounded-lg border border-slate-200 bg-slate-50">
                                        <div>
                                            <p class="text-slate-900 font-semibold line-clamp-1">{{ $item->title }}</p>
                                            <p class="text-xs text-slate-400 line-clamp-1 mt-0.5">{{ strip_tags($item->content) }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-500">{{ \Carbon\Carbon::parse($item->published_at)->translatedFormat('d F Y') }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center space-x-2">
                                        <a href="{{ route('admin.news.edit', $item->id) }}" class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center text-blue-600 hover:bg-blue-600 hover:text-white transition-all text-xs" title="Edit">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <form action="{{ route('admin.news.destroy', $item->id) }}" method="POST" id="delete-form-{{ $item->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="confirmDelete({{ $item->id }})" class="w-8 h-8 rounded-lg bg-red-50 flex items-center justify-center text-[#E63946] hover:bg-[#E63946] hover:text-white transition-all text-xs" title="Hapus">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-16 text-center text-slate-400 text-xs font-normal">
                                    <div class="flex flex-col items-center justify-center space-y-2">
                                        <i class="fas fa-newspaper text-2xl text-slate-300"></i>
                                        <span>Belum ada berita yang ditulis. Silakan klik tombol tambah berita di atas.</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <footer class="p-6 text-center text-[11px] text-slate-400 border-t border-slate-200/60 bg-white">
            &copy; 2026 Intellecta Fencing Club Admin System. All Rights Reserved.
        </footer>
    </main>

    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Hapus Berita?',
                text: "Data yang dihapus tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#E63946',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton: 'rounded-lg px-6',
                    cancelButton: 'rounded-lg px-6'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
</body>
</html>