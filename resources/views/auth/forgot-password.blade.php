<x-guest-layout>
    <div class="mb-5 text-center">
        <div class="w-12 h-12 rounded-2xl bg-brand-ice text-brand-primary flex items-center justify-center mx-auto mb-3 text-lg">
            <i class="fa-solid fa-key"></i>
        </div>
        <h1 class="font-display font-bold text-xl text-brand-navy">Lupa Kata Sandi?</h1>
        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
            Tidak masalah. Masukkan alamat email yang terdaftar dan kami akan mengirimkan tautan untuk mengatur ulang kata sandimu.
        </p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs font-medium text-emerald-700">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <!-- Email -->
        <div>
            <label for="email" class="block text-xs font-semibold text-brand-navy mb-1.5">Alamat Email Terdaftar</label>
            <div class="relative">
                <i class="fa-regular fa-envelope absolute left-3.5 top-3.5 text-slate-400 text-sm"></i>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       placeholder="nama@email.com"
                       class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-brand-frost border border-brand-pale text-sm text-brand-navy placeholder-slate-400 focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary/20 transition">
            </div>
            @error('email')
                <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-1">
            <button type="submit" class="w-full py-3 rounded-xl bg-brand-primary hover:bg-brand-azure text-white font-semibold text-sm shadow-blue-glow transition">
                Kirim Tautan Reset Kata Sandi
            </button>
        </div>

        <p class="text-center text-xs text-slate-500 pt-3 border-t border-brand-pale/60">
            Ingat kata sandimu?
            <a href="{{ route('login') }}" class="font-bold text-brand-primary hover:underline">Kembali ke Login</a>
        </p>
    </form>
</x-guest-layout>