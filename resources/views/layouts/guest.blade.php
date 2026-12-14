<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Autentikasi') — Magang.id</title>

    <!-- Fonts & Font Awesome -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            navy: '#062857',
                            darkBlue: '#0A3678',
                            primary: '#0D6EFD',
                            azure: '#1A85FF',
                            sky: '#38A3FF',
                            soft: '#8FD3FF',
                            pale: '#C4E8FF',
                            ice: '#E8FAFF',
                            frost: '#F3FCFF',
                        }
                    },
                    boxShadow: {
                        'soft': '0 10px 30px -5px rgba(13, 110, 253, 0.12)',
                        'blue-glow': '0 8px 25px rgba(13, 110, 253, 0.35)',
                    }
                }
            }
        }
    </script>
</head>
<body class="font-sans text-brand-navy antialiased bg-gradient-to-br from-brand-frost via-brand-ice to-brand-pale/40 min-h-screen flex flex-col justify-center items-center p-4 sm:p-6 relative overflow-x-hidden">

    <!-- Dekorasi Lingkaran Cahaya Biru -->
    <div class="fixed -top-24 -right-24 w-96 h-96 rounded-full bg-brand-sky/20 blur-3xl pointer-events-none"></div>
    <div class="fixed -bottom-24 -left-24 w-96 h-96 rounded-full bg-brand-primary/15 blur-3xl pointer-events-none"></div>

    <!-- Logo Magang.id (Pengganti Logo Laravel) -->
    <div class="mb-6 text-center relative z-10">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-3 group">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-brand-primary via-brand-azure to-brand-sky flex items-center justify-center text-white shadow-blue-glow group-hover:scale-105 transition">
                <i class="fa-solid fa-graduation-cap text-xl"></i>
            </div>
            <div class="text-left">
                <span class="font-display font-extrabold text-2xl tracking-tight text-brand-navy block leading-none">
                    Magang<span class="text-brand-primary">.id</span>
                </span>
                <span class="text-[11px] font-medium text-brand-azure">Career & Internship Portal</span>
            </div>
        </a>
    </div>

    <!-- Kartu Form Utama -->
    <div class="w-full sm:max-w-md bg-white/95 backdrop-blur-md px-6 py-8 sm:px-8 sm:py-9 shadow-soft border border-brand-pale rounded-3xl relative z-10">
        {{ $slot }}
    </div>

    <!-- Link Kembali ke Beranda -->
    <div class="mt-6 text-center relative z-10">
        <a href="{{ route('home') }}" class="text-xs font-semibold text-slate-500 hover:text-brand-primary transition inline-flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Beranda Utama</span>
        </a>
    </div>
</body>
</html>