<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CV-KITA | Buat CV Profesional dalam Hitungan Menit</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            900: '#312e81',
                        }
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'float-delayed': 'float 6s ease-in-out 3s infinite',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-20px)' },
                        }
                    }
                }
            }
        }
    </script>
    
    <style>
        .glass {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .text-gradient {
            background: linear-gradient(135deg, #a5b4fc 0%, #c084fc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-200 font-sans antialiased overflow-x-hidden selection:bg-brand-500 selection:text-white">

    <!-- Background Elements -->
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] rounded-full bg-brand-600/20 blur-[120px] animate-pulse-slow"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] rounded-full bg-purple-600/20 blur-[120px] animate-pulse-slow" style="animation-delay: 2s;"></div>
    </div>

    <!-- Navigation -->
    <nav class="relative z-10 w-full px-6 py-6 max-w-7xl mx-auto flex items-center justify-between">
        <div class="flex items-center gap-2">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-500 to-purple-600 flex items-center justify-center text-white font-display font-bold text-xl shadow-lg shadow-brand-500/30">
                CV
            </div>
            <span class="font-display font-bold text-2xl tracking-tight text-white">KITA</span>
        </div>
        
        <div class="flex items-center gap-4">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-5 py-2.5 rounded-full bg-white/10 hover:bg-white/20 border border-white/10 text-white font-medium transition-all hover:scale-105 active:scale-95 shadow-lg backdrop-blur-md">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:inline-block px-5 py-2.5 text-slate-300 hover:text-white font-medium transition-colors">
                        Log in
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-full bg-gradient-to-r from-brand-600 to-purple-600 hover:from-brand-500 hover:to-purple-500 text-white font-medium transition-all hover:shadow-[0_0_20px_rgba(99,102,241,0.4)] hover:scale-105 active:scale-95">
                            Mulai Gratis
                        </a>
                    @endif
                @endauth
            @endif
        </div>
    </nav>

    <!-- Hero Section -->
    <main class="relative z-10 px-6 pt-16 pb-24 md:pt-24 md:pb-32 max-w-7xl mx-auto">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-8 items-center">
            
            <!-- Hero Text -->
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-brand-500/10 border border-brand-500/20 text-brand-400 font-medium text-sm mb-6">
                    <span class="relative flex h-2 w-2">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-500"></span>
                    </span>
                    CV Builder #1 di Indonesia
                </div>
                
                <h1 class="font-display font-extrabold text-5xl sm:text-6xl md:text-7xl tracking-tight text-white leading-[1.1] mb-6">
                    Wujudkan Karier Impian dengan CV <span class="text-gradient">Profesional.</span>
                </h1>
                
                <p class="text-lg md:text-xl text-slate-400 mb-10 leading-relaxed max-w-xl">
                    Buat CV ATS-Friendly atau desain modern yang memukau dalam hitungan menit. Tampil menonjol di mata HRD dan raih pekerjaan impianmu lebih cepat.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('register') }}" class="px-8 py-4 rounded-full bg-white text-slate-900 font-bold text-lg text-center transition-all hover:scale-105 active:scale-95 shadow-[0_0_30px_rgba(255,255,255,0.15)] flex items-center justify-center gap-2 group">
                        Buat CV Sekarang
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                    <a href="#fitur" class="px-8 py-4 rounded-full glass hover:bg-white/10 text-white font-medium text-lg text-center transition-all hover:scale-105 active:scale-95">
                        Lihat Fitur
                    </a>
                </div>
                
                <div class="mt-12 flex items-center gap-4 text-sm text-slate-400 font-medium">
                    <div class="flex -space-x-3">
                        <img class="w-10 h-10 rounded-full border-2 border-slate-950" src="https://i.pravatar.cc/100?img=1" alt="User">
                        <img class="w-10 h-10 rounded-full border-2 border-slate-950" src="https://i.pravatar.cc/100?img=2" alt="User">
                        <img class="w-10 h-10 rounded-full border-2 border-slate-950" src="https://i.pravatar.cc/100?img=3" alt="User">
                        <div class="w-10 h-10 rounded-full border-2 border-slate-950 bg-slate-800 flex items-center justify-center text-xs text-white">+2k</div>
                    </div>
                    <div>
                        <span class="text-white font-bold">2,000+</span> Pengguna telah bergabung
                    </div>
                </div>
            </div>
            
            <!-- Hero Visual -->
            <div class="relative w-full h-[500px] lg:h-[600px] hidden md:block">
                <!-- Decorative Elements -->
                <div class="absolute inset-0 bg-gradient-to-tr from-brand-500/20 to-purple-500/20 rounded-3xl blur-2xl transform -rotate-6"></div>
                
                <!-- Main CV Card -->
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[340px] h-[480px] bg-white rounded-2xl shadow-2xl overflow-hidden animate-float z-20 border border-slate-200">
                    <div class="w-full h-24 bg-brand-600 relative"></div>
                    <div class="px-6 relative">
                        <div class="w-20 h-20 bg-slate-200 rounded-full border-4 border-white absolute -top-10 left-6 shadow-md flex items-center justify-center overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?fit=crop&w=200&h=200" class="w-full h-full object-cover">
                        </div>
                        <div class="pt-12">
                            <div class="h-4 w-32 bg-slate-800 rounded mb-2"></div>
                            <div class="h-3 w-48 bg-brand-600/80 rounded mb-6"></div>
                            
                            <div class="space-y-4">
                                <div>
                                    <div class="h-3 w-16 bg-slate-300 rounded mb-2"></div>
                                    <div class="h-2 w-full bg-slate-100 rounded mb-1"></div>
                                    <div class="h-2 w-full bg-slate-100 rounded mb-1"></div>
                                    <div class="h-2 w-3/4 bg-slate-100 rounded"></div>
                                </div>
                                <div>
                                    <div class="h-3 w-24 bg-slate-300 rounded mb-2"></div>
                                    <div class="flex gap-2 mb-1">
                                        <div class="h-8 w-8 bg-slate-100 rounded"></div>
                                        <div class="flex-1">
                                            <div class="h-2 w-32 bg-slate-200 rounded mb-1"></div>
                                            <div class="h-2 w-full bg-slate-100 rounded mb-1"></div>
                                            <div class="h-2 w-4/5 bg-slate-100 rounded"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex gap-2">
                                    <div class="h-6 w-16 bg-brand-50 rounded-full"></div>
                                    <div class="h-6 w-20 bg-brand-50 rounded-full"></div>
                                    <div class="h-6 w-14 bg-brand-50 rounded-full"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Floating Card 1 -->
                <div class="absolute top-[10%] -left-[5%] p-4 glass rounded-2xl shadow-xl flex items-center gap-4 animate-float-delayed z-30">
                    <div class="w-12 h-12 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <div class="text-white font-bold font-display text-sm">Lolos Screening ATS</div>
                        <div class="text-slate-400 text-xs">Akurasi parsing 99%</div>
                    </div>
                </div>
                
                <!-- Floating Card 2 -->
                <div class="absolute bottom-[20%] -right-[10%] p-4 glass rounded-2xl shadow-xl flex items-center gap-4 animate-float z-30" style="animation-delay: 1.5s;">
                    <div class="w-12 h-12 rounded-full bg-purple-500/20 text-purple-400 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                    </div>
                    <div>
                        <div class="text-white font-bold font-display text-sm">Live Web CV</div>
                        <div class="text-slate-400 text-xs">cv-kita.com/u/nama</div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Features Section -->
    <section id="fitur" class="relative z-10 py-24 bg-slate-900/50 border-y border-white/5">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <h2 class="font-display font-bold text-3xl md:text-4xl text-white mb-4">Fitur Unggulan Kami</h2>
                <p class="text-slate-400">Segala yang Anda butuhkan untuk membuat CV yang profesional, modern, dan dioptimalkan untuk sistem HRD.</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="glass p-8 rounded-3xl hover:-translate-y-2 transition-transform duration-300 group">
                    <div class="w-14 h-14 rounded-2xl bg-brand-500/20 text-brand-400 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-brand-500 group-hover:text-white transition-all">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white font-display mb-3">ATS Friendly</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">Template khusus yang didesain agar mudah dibaca oleh sistem ATS (Applicant Tracking System) yang digunakan oleh perusahaan besar.</p>
                </div>
                
                <!-- Feature 2 -->
                <div class="glass p-8 rounded-3xl hover:-translate-y-2 transition-transform duration-300 group">
                    <div class="w-14 h-14 rounded-2xl bg-purple-500/20 text-purple-400 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-purple-500 group-hover:text-white transition-all">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white font-display mb-3">Desain Dinamis</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">Pilih dari berbagai template modern (Classic, Modern, Minimal) dan sesuaikan warna aksen sesuai dengan *personal branding* Anda.</p>
                </div>
                
                <!-- Feature 3 -->
                <div class="glass p-8 rounded-3xl hover:-translate-y-2 transition-transform duration-300 group">
                    <div class="w-14 h-14 rounded-2xl bg-pink-500/20 text-pink-400 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-pink-500 group-hover:text-white transition-all">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white font-display mb-3">Live Web CV</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">Tidak hanya PDF, Anda juga mendapatkan tautan profil publik (Web CV) bergaya modern yang bisa langsung dibagikan ke rekruter.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="relative z-10 border-t border-white/10 py-10 mt-10">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-brand-500 to-purple-600 flex items-center justify-center text-white font-display font-bold text-sm">
                    CV
                </div>
                <span class="font-display font-bold text-xl tracking-tight text-white">KITA</span>
            </div>
            <p class="text-slate-500 text-sm text-center md:text-left">
                &copy; {{ date('Y') }} CV-KITA Platform. Dibuat untuk kesuksesan karier Anda.
            </p>
        </div>
    </footer>

</body>
</html>
