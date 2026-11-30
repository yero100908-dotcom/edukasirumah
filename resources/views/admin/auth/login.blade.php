<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Redaksi — EdukasiRumahan / RumahCraft CMS</title>
    
    <!-- Tipografi Berkarakter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&family=Lora:ital,wght@0,500;0,600&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    @if(file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            terracotta: '#C2410C',
                            'terracotta-dark': '#9A3412',
                            forest: '#0F4C5C',
                            alabaster: '#FAF9F6',
                            charcoal: '#1E293B',
                        },
                        fontFamily: {
                            display: ['Plus Jakarta Sans', 'sans-serif'],
                            sans: ['Inter', 'sans-serif'],
                        }
                    }
                }
            }
        </script>
    @endif
</head>
<body class="bg-[#FAF9F6] text-slate-800 antialiased min-h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full bg-white border border-slate-200 rounded-2xl p-8 sm:p-10 shadow-xs space-y-6">
        
        <!-- Header Identitas Redaksi -->
        <div class="text-center space-y-2">
            <a href="{{ route('home') }}" class="inline-flex flex-col items-center group">
                <span class="font-display font-extrabold text-2xl tracking-tight text-slate-900 block group-hover:text-[#C2410C] transition-colors">
                    EDUKASI<span class="text-[#C2410C]">RUMAHAN</span>
                </span>
                <span class="text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-400 mt-0.5">
                    RUMAHCRAFT &bull; PORTAL CMS REDAKSI
                </span>
            </a>
            <div>
                <span class="inline-block text-[11px] font-semibold uppercase tracking-wider text-slate-600 bg-slate-100 px-3 py-0.5 rounded-full border border-slate-200">
                    Panel Autentikasi Redaksi
                </span>
            </div>
            <p class="text-xs text-slate-500 pt-1">
                Akses terisolasi untuk staf editor dan pengelola panduan teknis bangunan.
            </p>
        </div>

        <!-- Flash Notifikasi Info -->
        @if(session('info'))
            <div class="p-3 bg-blue-50 border border-blue-200 rounded-xl text-xs text-blue-700 flex items-center gap-2">
                <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ session('info') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="p-3.5 bg-rose-50 border border-rose-200 rounded-xl text-xs text-rose-800 space-y-1">
                @foreach($errors->all() as $err)
                    <div class="flex items-start gap-1.5">
                        <span class="text-rose-500 font-bold">•</span>
                        <span>{{ $err }}</span>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Form Login -->
        <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Alamat Email Redaksi
                </label>
                <input 
                    type="email" 
                    name="email" 
                    id="email" 
                    value="{{ old('email', 'admin@rumahcraft.id') }}" 
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#C2410C]/20 focus:border-[#C2410C] transition-all"
                    placeholder="admin@rumahcraft.id"
                    required 
                    autofocus>
            </div>

            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Kata Sandi
                </label>
                <input 
                    type="password" 
                    name="password" 
                    id="password" 
                    value="admin123"
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#C2410C]/20 focus:border-[#C2410C] transition-all"
                    placeholder="••••••••"
                    required>
            </div>

            <div class="flex items-center justify-between text-xs text-slate-600 pt-1">
                <label class="flex items-center space-x-2 cursor-pointer select-none">
                    <input type="checkbox" name="remember" checked class="rounded border-slate-300 text-[#C2410C] focus:ring-[#C2410C]">
                    <span>Ingat sesi masuk</span>
                </label>
                <span class="text-slate-400 text-[11px]">Enkripsi SSL SHA-256</span>
            </div>

            <button type="submit" class="w-full py-3 px-4 bg-[#C2410C] hover:bg-[#9A3412] text-white text-xs font-extrabold uppercase tracking-wider rounded-xl shadow-xs transition-colors mt-2">
                Masuk ke Panel Redaksi
            </button>
        </form>

        <!-- Keterangan Keamanan & Akun Awal -->
        <div class="pt-4 border-t border-slate-100 text-[11px] text-slate-500 space-y-2 bg-slate-50/70 -mx-8 -mb-8 p-6 rounded-b-2xl">
            <span class="font-bold text-slate-800 block text-xs">Kredensial Pengujian (Aktif):</span>
            
            <div class="font-mono text-[11px] text-slate-700 bg-white p-3 rounded-lg border border-slate-200 space-y-1.5 shadow-2xs">
                <div class="flex items-center justify-between">
                    <span>Email Superadmin:</span>
                    <strong class="text-[#C2410C]">admin@rumahcraft.id</strong>
                </div>
                <div class="flex items-center justify-between">
                    <span>Email Alternatif:</span>
                    <strong class="text-slate-800">admin@edukasirumahan.id</strong>
                </div>
                <div class="flex items-center justify-between pt-1 border-t border-slate-100">
                    <span>Kata Sandi:</span>
                    <strong class="text-slate-900">admin123</strong>
                </div>
            </div>

            <div class="text-center pt-2">
                <a href="{{ route('home') }}" class="text-xs font-semibold text-slate-500 hover:text-[#C2410C] transition-colors">
                    &larr; Kembali ke Beranda Publik
                </a>
            </div>
        </div>

    </div>

</body>
</html>
