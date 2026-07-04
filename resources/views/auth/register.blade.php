<x-guest-layout>
    <div class="text-center mb-8">
        <h2 class="text-2xl font-display font-bold text-white mb-2">Buat Akun Baru</h2>
        <p class="text-slate-400 text-sm">Bergabunglah dan buat CV profesional pertamamu</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block font-medium text-sm text-slate-300 mb-1.5">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" 
                   class="glass-input block w-full rounded-xl px-4 py-3 text-sm transition-all" placeholder="Budi Santoso">
            @error('name')
                <p class="text-rose-400 text-xs mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block font-medium text-sm text-slate-300 mb-1.5">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" 
                   class="glass-input block w-full rounded-xl px-4 py-3 text-sm transition-all" placeholder="nama@email.com">
            @error('email')
                <p class="text-rose-400 text-xs mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block font-medium text-sm text-slate-300 mb-1.5">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password" 
                   class="glass-input block w-full rounded-xl px-4 py-3 text-sm transition-all" placeholder="••••••••">
            @error('password')
                <p class="text-rose-400 text-xs mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block font-medium text-sm text-slate-300 mb-1.5">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" 
                   class="glass-input block w-full rounded-xl px-4 py-3 text-sm transition-all" placeholder="••••••••">
            @error('password_confirmation')
                <p class="text-rose-400 text-xs mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-4">
            <button type="submit" class="w-full bg-gradient-to-r from-brand-600 to-purple-600 hover:from-brand-500 hover:to-purple-500 text-white font-medium py-3 px-4 rounded-xl transition-all hover:shadow-[0_0_20px_rgba(99,102,241,0.4)] hover:-translate-y-0.5 active:translate-y-0">
                Daftar Akun
            </button>
        </div>
        
        <div class="text-center pt-4 border-t border-white/5">
            <p class="text-sm text-slate-400">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="text-white hover:text-brand-400 font-medium transition-colors">Masuk di sini</a>
            </p>
        </div>
    </form>
</x-guest-layout>
