<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'CV-KITA') }}</title>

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
                            'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        }
                    }
                }
            }
        </script>

        <style>
            .glass {
                background: rgba(255, 255, 255, 0.03);
                backdrop-filter: blur(16px);
                -webkit-backdrop-filter: blur(16px);
                border: 1px solid rgba(255, 255, 255, 0.05);
            }
            .glass-input {
                background: rgba(0, 0, 0, 0.2);
                border: 1px solid rgba(255, 255, 255, 0.1);
                color: #f8fafc;
            }
            .glass-input:focus {
                background: rgba(0, 0, 0, 0.4);
                border-color: #6366f1;
                outline: none;
                box-shadow: 0 0 0 1px #6366f1;
            }
        </style>
    </head>
    <body class="font-sans text-slate-200 antialiased bg-slate-950 min-h-screen flex items-center justify-center p-4 relative overflow-hidden">
        
        <!-- Background Elements -->
        <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none">
            <div class="absolute top-[-10%] left-[-10%] w-[50%] h-[50%] rounded-full bg-brand-600/20 blur-[120px] animate-pulse-slow"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[50%] h-[50%] rounded-full bg-purple-600/20 blur-[120px] animate-pulse-slow" style="animation-delay: 2s;"></div>
        </div>

        <div class="w-full sm:max-w-md relative z-10">
            <!-- Logo Area -->
            <div class="flex flex-col items-center justify-center mb-8">
                <a href="/" class="flex flex-col items-center gap-2 group">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-brand-500 to-purple-600 flex items-center justify-center text-white font-display font-bold text-3xl shadow-lg shadow-brand-500/30 group-hover:scale-105 transition-transform">
                        CV
                    </div>
                    <span class="font-display font-bold text-2xl tracking-tight text-white mt-2">KITA</span>
                </a>
            </div>

            <!-- Card Content -->
            <div class="glass shadow-2xl overflow-hidden rounded-3xl p-8">
                {{ $slot }}
            </div>
            
            <div class="text-center mt-8 text-slate-500 text-sm">
                &copy; {{ date('Y') }} CV-KITA. All rights reserved.
            </div>
        </div>
    </body>
</html>
