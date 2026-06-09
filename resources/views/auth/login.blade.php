<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Intellecta Fencing Club</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#F8F9FA] font-['Plus_Jakarta_Sans'] text-slate-800 antialiased min-h-screen flex items-center justify-center p-4">

    <div class="bg-white w-full max-w-md rounded-2xl border border-slate-200/80 shadow-sm p-8 space-y-6 transition-all duration-300">
        
        <div class="text-center space-y-3">
            <div class="inline-flex items-center justify-center p-0.5 border border-slate-200 rounded-2xl bg-white shadow-sm">
                <img src="{{ asset('images/INTELLECTA LOGO.jpg') }}" alt="Intellecta Logo" class="h-16 w-16 object-cover rounded-xl" style="width: 64px; height: 64px;">
            </div>
            <div>
                <h2 class="text-xl font-bold text-slate-900 tracking-tight">Panel Admin Intellecta</h2>
                <p class="text-xs text-slate-400 mt-1">Silakan masuk menggunakan akun terdaftar Anda</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="p-4 bg-red-50 border border-red-100 rounded-xl flex items-start gap-3">
                <i class="fas fa-exclamation-circle text-[#E63946] mt-0.5 text-sm"></i>
                <div class="text-[11px] text-red-600 font-medium leading-relaxed">
                    {{ $errors->first('email') }}
                </div>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf

            <div class="space-y-1.5">
                <label for="email" class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider pl-1">Alamat Email</label>
                <div class="relative flex items-center">
                    <i class="far fa-envelope absolute left-4 text-slate-400 text-xs"></i>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="nama@intellectafencing.com" 
                        class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl pl-11 pr-4 py-3.5 focus:outline-none focus:border-[#E63946] focus:bg-white transition-all text-slate-800 font-medium">
                </div>
            </div>

            <div class="space-y-1.5">
                <label for="password" class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider pl-1">Kata Sandi</label>
                <div class="relative flex items-center">
                    <i class="fas fa-lock absolute left-4 text-slate-400 text-xs"></i>
                    <input type="password" id="password" name="password" required placeholder="••••••••••••••••" 
                        class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl pl-11 pr-4 py-3.5 focus:outline-none focus:border-[#E63946] focus:bg-white transition-all text-slate-800 font-medium">
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full bg-[#E63946] hover:bg-[#D62839] text-white text-xs font-semibold py-3.5 rounded-xl transition-all shadow-md shadow-[#E63946]/10 flex items-center justify-center gap-2 group">
                    <span>Masuk ke Dashboard</span>
                    <i class="fas fa-arrow-right text-[10px] group-hover:translate-x-0.5 transition-transform"></i>
                </button>
            </div>
        </form>

        <div class="text-center pt-2">
            <a href="{{ url('/') }}" class="inline-flex items-center text-[11px] font-medium text-slate-400 hover:text-slate-600 transition-colors gap-1.5">
                <i class="fas fa-chevron-left text-[9px]"></i> Kembali ke Beranda Utama
            </a>
        </div>
    </div>

</body>
</html>