<x-guest-layout>
    <div class="text-center mb-8">
        <h2 class="text-2xl font-display font-bold text-white mb-2">Selamat Datang Kembali</h2>
        <p class="text-slate-400 text-sm">Masuk untuk melanjutkan membuat CV Anda</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4 text-emerald-400 text-sm bg-emerald-500/10 p-3 rounded-lg border border-emerald-500/20 text-center" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block font-medium text-sm text-slate-300 mb-1.5">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" 
                   class="glass-input block w-full rounded-xl px-4 py-3 text-sm transition-all" placeholder="nama@email.com">
            @error('email')
                <p class="text-rose-400 text-xs mt-2">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <div class="flex justify-between items-center mb-1.5">
                <label for="password" class="block font-medium text-sm text-slate-300">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs text-brand-400 hover:text-brand-300 transition-colors">
                        Lupa password?
                    </a>
                @endif
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password" 
                   class="glass-input block w-full rounded-xl px-4 py-3 text-sm transition-all" placeholder="••••••••">
            @error('password')
                <p class="text-rose-400 text-xs mt-2">{{ $message }}</p>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="flex items-center pt-2">
            <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 rounded bg-slate-900 border-slate-700 text-brand-500 focus:ring-brand-500/50 focus:ring-offset-slate-950">
            <label for="remember_me" class="ml-2 text-sm text-slate-400">Ingat Saya</label>
        </div>

        <div class="pt-4">
            <button type="submit" class="w-full bg-gradient-to-r from-brand-600 to-purple-600 hover:from-brand-500 hover:to-purple-500 text-white font-medium py-3 px-4 rounded-xl transition-all hover:shadow-[0_0_20px_rgba(99,102,241,0.4)] hover:-translate-y-0.5 active:translate-y-0">
                Masuk
            </button>
        </div>
        
        <div class="text-center pt-4 border-t border-white/5">
            <p class="text-sm text-slate-400">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="text-white hover:text-brand-400 font-medium transition-colors">Daftar sekarang</a>
            </p>
        </div>
    </form>
</x-guest-layout>
