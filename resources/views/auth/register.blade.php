<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="font-display font-bold text-2xl text-brand-navy">Buat Akun Baru</h1>
        <p class="text-xs text-slate-500 mt-1">Bergabung bersama ribuan talenta & perusahaan mitra</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Pilihan Peran (Mahasiswa / Perusahaan) -->
        <div>
            <label class="block text-xs font-semibold text-brand-navy mb-1.5">Daftar Sebagai</label>
            <div class="grid grid-cols-2 gap-2.5">
                <label class="cursor-pointer">
                    <input type="radio" name="role" value="candidate" checked class="peer hidden">
                    <div class="py-2.5 px-3 rounded-xl border border-brand-pale bg-brand-frost text-center text-xs font-semibold text-slate-600 peer-checked:bg-brand-primary peer-checked:text-white peer-checked:border-brand-primary transition">
                        <i class="fa-solid fa-user-graduate mr-1"></i> Mahasiswa
                    </div>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="role" value="company" class="peer hidden">
                    <div class="py-2.5 px-3 rounded-xl border border-brand-pale bg-brand-frost text-center text-xs font-semibold text-slate-600 peer-checked:bg-brand-primary peer-checked:text-white peer-checked:border-brand-primary transition">
                        <i class="fa-solid fa-building mr-1"></i> Perusahaan
                    </div>
                </label>
            </div>
        </div>

        <!-- Nama Lengkap / Nama Perusahaan -->
        <div>
            <label for="name" class="block text-xs font-semibold text-brand-navy mb-1.5">Nama Lengkap / Perusahaan</label>
            <div class="relative">
                <i class="fa-regular fa-user absolute left-3.5 top-3.5 text-slate-400 text-sm"></i>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                       placeholder="Masukkan nama lengkap"
                       class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-brand-frost border border-brand-pale text-sm text-brand-navy placeholder-slate-400 focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary/20 transition">
            </div>
            @error('name')
                <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-xs font-semibold text-brand-navy mb-1.5">Alamat Email</label>
            <div class="relative">
                <i class="fa-regular fa-envelope absolute left-3.5 top-3.5 text-slate-400 text-sm"></i>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                       placeholder="nama@email.com"
                       class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-brand-frost border border-brand-pale text-sm text-brand-navy placeholder-slate-400 focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary/20 transition">
            </div>
            @error('email')
                <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-semibold text-brand-navy mb-1.5">Kata Sandi</label>
            <div class="relative">
                <i class="fa-solid fa-lock absolute left-3.5 top-3.5 text-slate-400 text-sm"></i>
                <input id="password" type="password" name="password" required autocomplete="new-password"
                       placeholder="Minimal 8 karakter"
                       class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-brand-frost border border-brand-pale text-sm text-brand-navy placeholder-slate-400 focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary/20 transition">
            </div>
            @error('password')
                <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <!-- Konfirmasi Password -->
        <div>
            <label for="password_confirmation" class="block text-xs font-semibold text-brand-navy mb-1.5">Konfirmasi Kata Sandi</label>
            <div class="relative">
                <i class="fa-solid fa-shield-check absolute left-3.5 top-3.5 text-slate-400 text-sm"></i>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                       placeholder="Ulangi kata sandi"
                       class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-brand-frost border border-brand-pale text-sm text-brand-navy placeholder-slate-400 focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary/20 transition">
            </div>
            @error('password_confirmation')
                <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <!-- Tombol Daftar -->
        <div class="pt-2">
            <button type="submit" class="w-full py-3 rounded-xl bg-brand-primary hover:bg-brand-azure text-white font-semibold text-sm shadow-blue-glow transition flex items-center justify-center gap-2">
                <span>Daftar Sekarang</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </button>
        </div>

        <!-- Link ke Login -->
        <p class="text-center text-xs text-slate-500 pt-3 border-t border-brand-pale/60">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" class="font-bold text-brand-primary hover:underline">Masuk di sini</a>
        </p>
    </form>
</x-guest-layout>