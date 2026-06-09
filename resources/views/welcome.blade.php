<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTELLECTA FENCING Club | Profil Resmi</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,500;1,400&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Montserrat', sans-serif; background-color: #FFFFFF; }
        .serif-display { font-family: 'Playfair Display', serif; }
        .hero-bg { background-color: #F8F9FA; position: relative; }
        .giant-text { font-size: clamp(3.5rem, 14vw, 11rem); line-height: 0.9; letter-spacing: -0.05em; }
    </style>
</head>
<body class="text-[#1A1A1A] antialiased m-0 p-0">

    <section class="relative min-h-screen flex flex-col hero-bg px-4 md:px-12 justify-between overflow-hidden">
        <div class="w-full pt-6 z-30">
            <nav class="max-w-6xl mx-auto bg-white/70 backdrop-blur-md border border-[#1A1A1A]/5 rounded-full px-6 md:px-10 py-4 flex justify-between items-center shadow-sm">
                <div class="flex items-center space-x-2 select-none">
                    <div class="flex flex-col">
                        <span class="text-base font-bold tracking-[0.25em] uppercase text-[#1A1A1A] leading-none">Intellecta</span>
                        <span class="text-[8px] tracking-[0.35em] uppercase text-[#1A1A1A]/40 mt-1 font-semibold">Klub Anggar</span>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-10 text-xs uppercase tracking-widest text-[#1A1A1A]/70">
                    <a href="#about" class="hover:text-[#E63946] transition">Tentang Kami</a>
                    <a href="#gallery" class="hover:text-[#E63946] transition">Galeri</a>
                    <a href="#news" class="hover:text-[#E63946] transition">Berita Terbaru</a> 
                    <a href="#registration" class="hover:text-[#E63946] transition">Cara Daftar</a>
                </div>
                <div>
                    <a href="{{ route('admin.news') }}" class="bg-[#1A1A1A] text-white hover:bg-[#E63946] text-[10px] font-semibold uppercase tracking-wider px-5 py-2.5 rounded-full transition-all duration-300">
                        Panel Admin
                    </a>
                </div>
            </nav>
        </div>

        <div class="flex-1 flex flex-col justify-center items-center text-center px-2 z-10 select-none">
            <div class="w-12 h-[2px] bg-[#E63946] mb-6"></div>
            <h1 class="serif-display giant-text text-[#1A1A1A] font-medium">intellecta</h1>
            <p class="text-[#1A1A1A]/50 font-medium tracking-[0.4em] uppercase text-[10px] md:text-xs mt-6">Profil Resmi Klub Anggar</p>
        </div>

        <div class="w-full pb-8 flex justify-between items-end text-[#1A1A1A]/40 text-[9px] uppercase tracking-[0.3em] z-20 border-t border-[#1A1A1A]/5 pt-4">
            <span>Samarinda, ID</span>
            <span>Est. 2024</span>
        </div>
    </section>

    <section id="about" class="py-32 px-6 md:px-12 max-w-7xl mx-auto bg-white border-b border-[#1A1A1A]/10">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-12 lg:gap-16 items-center">
            
            <div class="md:col-span-4 flex justify-center md:justify-start">
                <div class="relative aspect-square w-full max-w-[260px] lg:max-w-[280px] bg-gray-50 rounded-2xl overflow-hidden border border-[#1A1A1A]/5 shadow-md hover:shadow-lg transition-all duration-500 group">
                    <img src="{{ asset('images/INTELLECTA LOGO.jpg') }}" alt="Intellecta Fencing Ilustrasi" class="w-full h-full object-cover group-hover:scale-103 transition-transform duration-700 ease-out">
                    <div class="absolute inset-0 bg-[#1A1A1A]/5 mix-blend-multiply"></div>
                </div>
            </div>
            
            <div class="md:col-span-8 space-y-6 text-center md:text-left">
                <div>
                    <span class="text-[#E63946] text-xs font-bold tracking-[0.3em] uppercase block mb-2">Profil Klub</span>
                    <h2 class="serif-display text-3xl md:text-4xl font-normal leading-tight text-[#1A1A1A] tracking-wide">
                        Mengenal Intellecta
                    </h2>
                </div>
                
                <div class="text-[14px] md:text-[15px] text-[#1A1A1A]/70 leading-relaxed font-normal tracking-wide space-y-4 text-justify md:text-left max-w-2xl">
                    <p>
                        <span class="font-semibold text-[#1A1A1A]">Intellecta Fencing Club</span> adalah klub olahraga anggar di kota Samarinda yang sudah berdiri sejak tahun 2024 dan berkomitmen penuh dalam membina sekaligus mengembangkan potensi para atlet lokal.
                    </p>
                    <p>
                        Kami hadir sebagai pusat pelatihan intensif yang mengintegrasikan kesiapan fisik, ketajaman taktik, serta kedisiplinan tinggi. Melalui lingkungan latihan yang suportif dan profesional, Intellecta berdedikasi untuk mencetak generasi penganggar baru yang tangguh, kompetitif, dan siap berprestasi di kancah daerah, nasional maupun internasional.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section id="gallery" class="py-32 px-6 md:px-12 max-w-7xl mx-auto bg-white">
        
        <div class="mb-16 text-center md:text-left">
            <span class="text-[#E63946] text-xs font-bold tracking-[0.3em] uppercase block mb-2.5">Dokumentasi</span>
            <h2 class="serif-display text-3xl md:text-4xl font-normal leading-tight text-[#1A1A1A] tracking-wide">
                Galeri Kegiatan
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 lg:gap-8">
            @forelse($galleries as $item)
                <div class="group relative aspect-[4/3] w-full bg-gray-50 rounded-2xl overflow-hidden border border-[#1A1A1A]/5 shadow-sm hover:shadow-xl transform hover:-translate-y-1 transition-all duration-500">
                    <img src="{{ asset('storage/' . $item->image_path) }}" 
                         alt="{{ $item->title ?? 'Dokumentasi Intellecta Fencing Club' }}" 
                         class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">
                    
                    <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-[#1A1A1A]/80 via-[#1A1A1A]/20 to-transparent p-5 pt-12 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                        <p class="text-white text-sm font-medium tracking-wide">{{ $item->title ?? 'Kegiatan Intellecta' }}</p>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-16 text-center border-2 border-dashed border-[#1A1A1A]/5 rounded-3xl bg-slate-50/50">
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-white text-slate-400 mb-3 shadow-sm">
                        <i class="far fa-images text-base"></i>
                    </div>
                    <p class="serif-display italic text-[#1A1A1A]/40 text-sm">Belum ada foto dokumentasi di arena klub.</p>
                </div>
            @endforelse
        </div>
    </section>

    <!-- News Section -->
    <main id="news" class="py-32 px-6 md:px-12 bg-[#F8F9FA] border-t border-b border-gray-200/60">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-20 gap-6">
                <div>
                    <span class="text-[#E63946] text-xs font-bold tracking-[0.3em] uppercase block mb-2">Kabar Terbaru</span>
                    <h2 class="serif-display text-4xl md:text-5xl font-normal">Berita Intellecta</h2>
                </div>
                <!-- Perbaikan Search Bar -->
                <form action="{{ route('home') }}" method="GET" class="relative w-full md:w-auto">
                    <input 
                        type="text" 
                        name="search" 
                        placeholder="Cari berita klub..." 
                        value="{{ request('search') }}"
                        class="w-full md:w-80 px-5 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#E63946]/20 focus:border-[#E63946] transition-all text-sm shadow-sm"
                    >
                    <button type="submit" class="absolute right-4 top-3.5 text-[#1A1A1A]/40 hover:text-[#E63946]">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>

            <!-- News Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
                @forelse($news as $item)
                    <article onclick="openNewsModal('{{ $item->id }}')" class="bg-white rounded-3xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-md hover:border-gray-300/70 transition-all duration-300 cursor-pointer group">
                        <div class="relative overflow-hidden aspect-[4/3] bg-gray-100">
                            <img src="{{ asset('storage/' . $item->image) }}" class="w-full h-full object-cover group-hover:scale-102 transition-transform duration-500">
                        </div>
                        <div class="p-8">
                            <div class="flex items-center text-[9px] text-[#1A1A1A]/40 uppercase tracking-widest mb-3 font-medium">
                                <span>{{ $item->author }}</span>
                                <span class="mx-2 text-[#E63946] font-bold">•</span>
                                <span>{{ \Carbon\Carbon::parse($item->published_at)->format('d M Y') }}</span>
                            </div>
                            <h3 class="serif-display text-xl mb-3 text-[#1A1A1A] leading-snug group-hover:text-[#E63946] transition-colors">{{ $item->title }}</h3>
                            <p class="text-[#1A1A1A]/60 text-xs font-light line-clamp-3 mb-4">{{ $item->content }}</p>
                        </div>
                    </article>
                @empty
                    <p class="text-[#1A1A1A]/40">Belum ada berita.</p>
                @endforelse
            </div>
        </div>
    </main>

    <section id="registration" class="py-32 bg-white px-6 md:px-12">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-16">
                <span class="text-[#E63946] text-xs font-bold tracking-[0.3em] uppercase block mb-3">Prosedur Pendaftaran</span>
                <h2 class="serif-display text-3xl md:text-4xl text-[#1A1A1A]">Alur Pendaftaran Anggota</h2>
                <div class="w-8 h-[1px] bg-[#1A1A1A]/30 mx-auto mt-4"></div>
            </div>
            
            <div class="space-y-8">
                <div class="bg-[#F8F9FA] border border-gray-100 rounded-2xl p-6 md:p-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 shadow-sm hover:border-[#1A1A1A]/10 transition-all duration-300">
                    <div class="flex items-center space-x-5">
                        <div class="serif-display text-3xl md:text-4xl font-light text-[#E63946] opacity-80 w-12 text-center">01</div>
                        <div class="h-8 w-[1px] bg-gray-200 hidden md:block"></div>
                        <div>
                            <h4 class="font-semibold text-sm tracking-wide text-[#1A1A1A] uppercase mb-1">Hubungi Admin Resmi Intellecta</h4>
                            <p class="text-xs text-[#1A1A1A]/60 font-light leading-relaxed">Silakan simpan dan hubungi kontak administrasi kami melalui WhatsApp di nomor <span class="font-medium text-[#1A1A1A]">0812-3456-7890</span> untuk memulai pengajuan slot latihan.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-[#F8F9FA] border border-gray-100 rounded-2xl p-6 md:p-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 shadow-sm hover:border-[#1A1A1A]/10 transition-all duration-300">
                    <div class="flex items-center space-x-5">
                        <div class="serif-display text-3xl md:text-4xl font-light text-[#E63946] opacity-80 w-12 text-center">02</div>
                        <div class="h-8 w-[1px] bg-gray-200 hidden md:block"></div>
                        <div class="flex-1">
                            <h4 class="font-semibold text-sm tracking-wide text-[#1A1A1A] uppercase mb-1">Kirimkan Format Pesan Registrasi</h4>
                            <p class="text-xs text-[#1A1A1A]/60 font-light leading-relaxed mb-3">Salin dan kirimkan template data calon anggota baru di bawah ini ke room chat WhatsApp admin:</p>
                            <div class="bg-white border border-gray-200 rounded-xl p-4 font-mono text-[11px] text-[#1A1A1A]/80 leading-relaxed select-all">
                                Halo Admin Intellecta Fencing Club,<br>
                                Saya ingin mendaftar sebagai anggota baru.<br><br>
                                • Nama Lengkap : [Isi Nama Anda]<br>
                                • Usia/Tanggal Lahir : [Isi Usia Anda]<br>
                                • Domisili : [Isi Kota/Kecamatan]<br>
                                • Pilihan Kelas : [Pemula / Reguler / Atlet]
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-[#F8F9FA] border border-gray-100 rounded-2xl p-6 md:p-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 shadow-sm hover:border-[#1A1A1A]/10 transition-all duration-300">
                    <div class="flex items-center space-x-5">
                        <div class="serif-display text-3xl md:text-4xl font-light text-[#E63946] opacity-80 w-12 text-center">03</div>
                        <div class="h-8 w-[1px] bg-gray-200 hidden md:block"></div>
                        <div>
                            <h4 class="font-semibold text-sm tracking-wide text-[#1A1A1A] uppercase mb-1">Verifikasi & Konfirmasi Slot Jadwal</h4>
                            <p class="text-xs text-[#1A1A1A]/60 font-light leading-relaxed">Tim administrasi kami akan merespons pesan Anda dalam waktu <span class="font-medium text-[#1A1A1A]">maksimal 1x24 jam</span> untuk memeriksa ketersediaan kuota matras latihan serta memvalidasi data Anda.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-[#F8F9FA] border border-gray-100 rounded-2xl p-6 md:p-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 shadow-sm hover:border-[#1A1A1A]/10 transition-all duration-300">
                    <div class="flex items-center space-x-5">
                        <div class="serif-display text-3xl md:text-4xl font-light text-[#E63946] opacity-80 w-12 text-center">04</div>
                        <div class="h-8 w-[1px] bg-gray-200 hidden md:block"></div>
                        <div>
                            <h4 class="font-semibold text-sm tracking-wide text-[#1A1A1A] uppercase mb-1">Penerbitan ID Anggota & Sesi Orientasi Pertama</h4>
                            <p class="text-xs text-[#1A1A1A]/60 font-light leading-relaxed">Setelah pembayaran administrasi awal divalidasi, Anda akan menerima nomor kartu keanggotaan digital resmi dan langsung dijadwalkan untuk mengikuti latihan perdana di arena Intellecta.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-[#1A1A1A] text-white/70 pt-20 pb-8 px-6 md:px-12 border-t border-white/5 font-sans">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 pb-16 border-b border-white/10">
                <div class="space-y-5 lg:pr-8">
                    <div class="flex items-center space-x-3">
                        <img src="{{ asset('images/INTELLECTA LOGO.jpg') }}" alt="Intellecta Logo" class="h-10 w-10 object-cover rounded-lg bg-white p-0.5">
                        <span class="serif-display text-xl font-normal tracking-wider text-white">INTELLECTA</span>
                    </div>
                    <p class="text-sm leading-relaxed font-light text-white/60">
                        Pusat pembinaan dan pelatihan olahraga anggar prestasi di Samarinda. Mencetak generasi penganggar tangguh, berintegritas, dan siap mendunia sejak 2024.
                    </p>
                    <div class="flex space-x-4 pt-2">
                        <a href="https://instagram.com/skoi_kaltim" target="_blank" class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center text-white hover:bg-[#E63946] hover:scale-110 transition-all duration-300">
                            <i class="fab fa-instagram text-sm"></i>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center text-white hover:bg-[#E63946] hover:scale-110 transition-all duration-300">
                            <i class="fab fa-facebook-f text-sm"></i>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center text-white hover:bg-[#E63946] hover:scale-110 transition-all duration-300">
                            <i class="fab fa-whatsapp text-sm"></i>
                        </a>
                    </div>
                </div>

                <div class="space-y-4 md:pl-8">
                    <h3 class="text-white text-xs font-bold tracking-[0.2em] uppercase">Tautan Pintas</h3>
                    <ul class="space-y-2.5 text-sm font-light">
                        <li><a href="#hero" class="hover:text-[#E63946] hover:pl-1 transition-all duration-300">Beranda</a></li>
                        <li><a href="#about" class="hover:text-[#E63946] hover:pl-1 transition-all duration-300">Profil Klub</a></li>
                        <li><a href="#gallery" class="hover:text-[#E63946] hover:pl-1 transition-all duration-300">Galeri Kegiatan</a></li>
                        <li><a href="#news" class="hover:text-[#E63946] hover:pl-1 transition-all duration-300">Kabar Arena</a></li>
                    </ul>
                </div>

                <div class="space-y-4">
                    <h3 class="text-white text-xs font-bold tracking-[0.2em] uppercase">Hubungi Kami</h3>
                    <ul class="space-y-3 text-sm font-light">
                        <li class="flex items-start space-x-3">
                            <i class="fas fa-map-marker-alt text-[#E63946] mt-1"></i>
                            <span class="text-white/60">Gedung Olahraga Anggar, Kompleks SKOI Kalimantan Timur, Kota Samarinda.</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <i class="fas fa-envelope text-[#E63946]"></i>
                            <a href="mailto:info@intellectafencing.com" class="hover:text-white transition-colors">info@intellectafencing.com</a>
                        </li>
                        <li class="flex items-center space-x-3">
                            <i class="fas fa-phone-alt text-[#E63946]"></i>
                            <span class="text-white/60">+62 812-3456-7890</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="pt-8 flex flex-col md:flex-row justify-between items-center text-xs font-light text-white/40 space-y-4 md:space-y-0">
                <p>&copy; 2026 INTELLECTA FENCING CLUB. Dibuat Untuk Para Juara.</p>
                <div class="flex space-x-6">
                    <a href="#" class="hover:text-white transition-colors">Kebijakan Privasi</a>
                    <a href="#" class="hover:text-white transition-colors">Syarat & Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>