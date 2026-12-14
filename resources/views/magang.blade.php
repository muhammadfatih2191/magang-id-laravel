<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Magang.id — Portal Pencarian Magang & Talenta Digital Indonesia</title>
    
    <!-- Google Fonts: Plus Jakarta Sans, Inter & Cairo -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@500;700;800&family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- AOS (Animate On Scroll) CSS -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'Cairo', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'Cairo', 'sans-serif'],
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
                        'soft': '0 10px 30px -5px rgba(13, 110, 253, 0.08)',
                        'card': '0 4px 20px rgba(6, 40, 87, 0.06)',
                        'blue-glow': '0 8px 25px rgba(13, 110, 253, 0.35)',
                    }
                }
            }
        }
    </script>
    <style>
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #F3FCFF; }
        ::-webkit-scrollbar-thumb { background: #8FD3FF; border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: #1A85FF; }

        .hero-overlay {
            background: linear-gradient(135deg, rgba(6, 40, 87, 0.92) 0%, rgba(10, 54, 120, 0.85) 45%, rgba(13, 110, 253, 0.78) 100%);
        }
        .blue-gradient-card {
            background: linear-gradient(135deg, #0D6EFD 0%, #1A85FF 50%, #38A3FF 100%);
        }
        .soft-gradient-bg {
            background: linear-gradient(180deg, #F3FCFF 0%, #E8FAFF 100%);
        }

        /* Animasi Transisi Halaman & Staggered Cards */
        .page-section {
            animation: fadeInPage 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes fadeInPage {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes staggerReveal {
            from { opacity: 0; transform: translateY(16px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .stagger-item {
            animation: staggerReveal 0.4s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        /* Animasi Floating Badges */
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        @keyframes floatDelayed {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(8px); }
        }
        .animate-float {
            animation: floatSlow 4.5s ease-in-out infinite;
        }
        .animate-float-delayed {
            animation: floatDelayed 5.2s ease-in-out 1s infinite;
        }

        /* Efek Shimmer / Kilauan Cahaya pada Tombol Utama */
        .btn-shimmer {
            position: relative;
            overflow: hidden;
        }
        .btn-shimmer::after {
            content: '';
            position: absolute;
            top: 0;
            left: -120%;
            width: 60%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.35), transparent);
            transform: skewX(-20deg);
            transition: left 0.65s ease;
        }
        .btn-shimmer:hover::after {
            left: 140%;
        }

        /* Interactive Card Hover Lift */
        .card-hover {
            transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.28s ease, border-color 0.28s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 16px 35px -8px rgba(13, 110, 253, 0.16);
        }
    </style>
</head>
<body class="bg-white text-brand-navy antialiased selection:bg-brand-primary selection:text-white flex flex-col min-h-screen">

    <!-- TOAST NOTIFICATION -->
    <div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <!-- NAVBAR UTAMA -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-brand-pale/70 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 md:h-20">
                <a href="javascript:void(0)" onclick="navigateTo('home')" class="flex items-center gap-2.5 group">
                    <div class="w-10 h-10 rounded-xl blue-gradient-card flex items-center justify-center text-white shadow-blue-glow group-hover:scale-105 group-hover:rotate-3 transition duration-300">
                        <i class="fa-solid fa-graduation-cap text-lg"></i>
                    </div>
                    <div>
                        <span class="font-display font-extrabold text-xl tracking-tight text-brand-navy">Magang<span class="text-brand-primary">.id</span></span>
                        <span class="block text-[10px] font-medium text-brand-azure -mt-1">Career & Internship Portal</span>
                    </div>
                </a>

                <nav class="hidden lg:flex items-center gap-1">
                    <!-- Menu Publik -->
                    <button onclick="navigateTo('home')" data-nav="home" class="nav-link px-3.5 py-2 rounded-xl text-sm font-semibold text-brand-primary bg-brand-ice transition">{{ t('nav_home') }}</button>
                    <button onclick="navigateTo('jobs')" data-nav="jobs" class="nav-link px-3.5 py-2 rounded-xl text-sm font-medium text-slate-600 hover:text-brand-primary hover:bg-brand-frost transition">{{ t('nav_jobs') }}</button>
                    <button onclick="navigateTo('companies')" data-nav="companies" class="nav-link px-3.5 py-2 rounded-xl text-sm font-medium text-slate-600 hover:text-brand-primary hover:bg-brand-frost transition">{{ t('nav_companies') }}</button>

                    <!-- Menu Khusus Role Setelah Login Asli -->
                    @auth
                        @if(Auth::user()->role === 'candidate')
                            <button onclick="navigateTo('candidate')" data-nav="candidate" class="nav-link px-3.5 py-2 rounded-xl text-sm font-medium text-slate-600 hover:text-brand-primary hover:bg-brand-frost transition">
                                <i class="fa-solid fa-user-graduate mx-1 text-brand-primary"></i>{{ t('nav_student') }}
                            </button>
                        @endif

                        @if(Auth::user()->role === 'company')
                            <button onclick="navigateTo('company')" data-nav="company" class="nav-link px-3.5 py-2 rounded-xl text-sm font-medium text-slate-600 hover:text-brand-primary hover:bg-brand-frost transition">
                                <i class="fa-solid fa-building mx-1 text-brand-azure"></i>{{ t('nav_company_panel') }}
                            </button>
                        @endif

                        @if(Auth::user()->role === 'admin')
                            <button onclick="navigateTo('admin')" data-nav="admin" class="nav-link px-3.5 py-2 rounded-xl text-sm font-medium text-slate-600 hover:text-brand-primary hover:bg-brand-frost transition">
                                <i class="fa-solid fa-shield-halved mx-1 text-brand-navy"></i>{{ t('nav_admin') }}
                            </button>
                        @endif
                    @endauth
                </nav>

                <div class="hidden sm:flex items-center gap-3">
                    @auth
                        <span class="text-xs font-semibold text-brand-navy bg-brand-ice px-3 py-1.5 rounded-lg">
                            {{ Auth::user()->name }}
                        </span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-xl text-sm font-semibold text-rose-600 hover:bg-rose-50 transition">
                                {{ t('btn_logout') }}
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl text-sm font-semibold text-brand-primary hover:bg-brand-ice transition">
                            {{ t('btn_login') }}
                        </a>
                        <a href="{{ route('register') }}" class="btn-shimmer px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-brand-primary hover:bg-brand-azure shadow-blue-glow transition flex items-center gap-2 group">
                            <span>{{ t('btn_register') }}</span>
                            <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    @endauth
                </div>

                <button onclick="toggleMobileMenu()" class="lg:hidden p-2.5 rounded-xl text-brand-navy hover:bg-brand-ice transition" aria-label="Menu">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
            </div>
        </div>

        <!-- MENU MOBILE -->
        <div id="mobile-menu" class="hidden lg:hidden bg-white border-t border-brand-pale px-4 pt-3 pb-5 space-y-1.5 shadow-lg">
            <button onclick="navigateTo('home'); toggleMobileMenu()" class="block w-full text-start px-4 py-2.5 rounded-xl text-sm font-semibold text-brand-navy hover:bg-brand-ice">{{ t('nav_home') }}</button>
            <button onclick="navigateTo('jobs'); toggleMobileMenu()" class="block w-full text-start px-4 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-brand-ice">{{ t('nav_jobs') }}</button>
            <button onclick="navigateTo('companies'); toggleMobileMenu()" class="block w-full text-start px-4 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-brand-ice">{{ t('nav_companies') }}</button>

            @auth
                @if(Auth::user()->role === 'candidate')
                    <button onclick="navigateTo('candidate'); toggleMobileMenu()" class="block w-full text-start px-4 py-2.5 rounded-xl text-sm font-semibold text-brand-primary hover:bg-brand-ice">{{ t('nav_student') }}</button>
                @endif
                @if(Auth::user()->role === 'company')
                    <button onclick="navigateTo('company'); toggleMobileMenu()" class="block w-full text-start px-4 py-2.5 rounded-xl text-sm font-semibold text-brand-primary hover:bg-brand-ice">{{ t('nav_company_panel') }}</button>
                @endif
                @if(Auth::user()->role === 'admin')
                    <button onclick="navigateTo('admin'); toggleMobileMenu()" class="block w-full text-start px-4 py-2.5 rounded-xl text-sm font-semibold text-brand-primary hover:bg-brand-ice">{{ t('nav_admin') }}</button>
                @endif

                <form method="POST" action="{{ route('logout') }}" class="pt-2 border-t border-brand-pale">
                    @csrf
                    <button type="submit" class="block w-full text-start px-4 py-2.5 rounded-xl text-sm font-semibold text-rose-600 hover:bg-rose-50">{{ t('btn_logout') }} ({{ Auth::user()->name }})</button>
                </form>
            @else
                <div class="pt-2 border-t border-brand-pale flex gap-2">
                    <a href="{{ route('login') }}" class="w-1/2 py-2.5 rounded-xl text-sm font-semibold text-brand-primary bg-brand-ice text-center">{{ t('btn_login') }}</a>
                    <a href="{{ route('register') }}" class="w-1/2 py-2.5 rounded-xl text-sm font-semibold text-white bg-brand-primary text-center">{{ t('btn_register') }}</a>
                </div>
            @endauth
        </div>
    </header>

    <!-- MAIN CONTENT CONTAINER -->
    <main class="flex-grow">

        <!-- HALAMAN 1: BERANDA -->
        <section id="page-home" class="page-section">
            <!-- HERO SECTION -->
            <div class="relative overflow-hidden bg-brand-navy">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1920&q=80" 
                     onerror="this.src='https://placehold.co/1920x800/062857/8FD3FF?text=Kolaborasi+Tim+Digital'"
                     alt="Kolaborasi Mahasiswa Magang" 
                     class="absolute inset-0 w-full h-full object-cover object-center scale-105 transition-transform duration-1000">
                <div class="absolute inset-0 hero-overlay"></div>

                <!-- Dekorasi Cahaya Latar -->
                <div class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-brand-sky/20 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-24 -left-24 w-80 h-80 rounded-full bg-brand-primary/30 blur-3xl"></div>

                <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-28 lg:py-32">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                        <div class="lg:col-span-8" data-aos="fade-up" data-aos-duration="750">
                            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 backdrop-blur-md border border-brand-soft/40 text-brand-pale text-xs sm:text-sm font-medium mb-6">
                                <span class="w-2 h-2 rounded-full bg-brand-sky animate-ping"></span>
                                {{ t('hero_badge') }}
                            </div>
                            <h1 class="font-display font-extrabold text-3xl sm:text-4xl md:text-5xl lg:text-[52px] text-white leading-[1.2] tracking-tight mb-5">
                                {{ t('hero_title') }}
                            </h1>
                            <p class="text-brand-pale/90 text-base sm:text-lg leading-relaxed mb-8 max-w-2xl">
                                {{ t('hero_subtitle') }}
                            </p>

                            <div class="bg-white p-2 sm:p-2.5 rounded-2xl shadow-2xl flex flex-col sm:flex-row gap-2 max-w-2xl border border-brand-soft/40 focus-within:ring-4 focus-within:ring-brand-sky/30 transition">
                                <div class="flex-grow flex items-center px-3.5 py-2.5 bg-brand-frost rounded-xl border border-transparent focus-within:border-brand-sky transition">
                                    <i class="fa-solid fa-magnifying-glass text-brand-primary mx-2"></i>
                                    <input id="hero-search-input" type="text" placeholder="{{ t('search_placeholder') }}" 
                                           class="w-full bg-transparent text-sm text-brand-navy placeholder-slate-400 focus:outline-none">
                                </div>
                                <button onclick="searchFromHero()" class="btn-shimmer px-7 py-3.5 rounded-xl bg-brand-primary hover:bg-brand-azure text-white font-semibold text-sm shadow-blue-glow transition flex items-center justify-center gap-2 whitespace-nowrap group">
                                    <span>{{ t('btn_search') }}</span>
                                    <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                                </button>
                            </div>

                            <div class="mt-5 flex flex-wrap items-center gap-2 text-xs text-brand-pale">
                                <span class="opacity-75">{{ t('popular_label') }}</span>
                                <button onclick="quickFilterTag('Laravel')" class="px-3 py-1 rounded-full bg-white/10 hover:bg-brand-primary/80 border border-white/20 hover:-translate-y-0.5 transition">Laravel Developer</button>
                                <button onclick="quickFilterTag('UI/UX')" class="px-3 py-1 rounded-full bg-white/10 hover:bg-brand-primary/80 border border-white/20 hover:-translate-y-0.5 transition">UI/UX Designer</button>
                                <button onclick="quickFilterTag('Data')" class="px-3 py-1 rounded-full bg-white/10 hover:bg-brand-primary/80 border border-white/20 hover:-translate-y-0.5 transition">Data Analyst</button>
                            </div>
                        </div>

                        <!-- Floating Glassmorphism Cards di Hero Kanan -->
                        <div class="hidden lg:flex lg:col-span-4 flex-col gap-4" data-aos="fade-left" data-aos-delay="150">
                            <div class="animate-float bg-white/15 backdrop-blur-md border border-white/25 p-5 rounded-2xl text-white shadow-xl">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-11 h-11 rounded-xl bg-brand-sky/30 flex items-center justify-center text-brand-soft text-lg">
                                        <i class="fa-solid fa-building-circle-check"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs text-brand-pale">Mitra Terverifikasi</p>
                                        <p class="font-display font-bold text-lg">100% Legal & Berbayar</p>
                                    </div>
                                </div>
                            </div>

                            <div class="animate-float-delayed bg-white/15 backdrop-blur-md border border-white/25 p-5 rounded-2xl text-white shadow-xl ms-6">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-11 h-11 rounded-xl bg-emerald-400/25 flex items-center justify-center text-emerald-300 text-lg">
                                        <i class="fa-solid fa-certificate"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs text-brand-pale">Konversi Akademik</p>
                                        <p class="font-display font-bold text-lg">Sertifikat & SKS Resmi</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ANIMATED COUNTER STATISTIK -->
            <div class="bg-brand-frost border-b border-brand-pale/70 py-10">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center" id="stats-counter-section">
                        <div class="bg-white p-5 rounded-2xl border border-brand-pale shadow-sm card-hover" data-aos="zoom-in" data-aos-delay="0">
                            <p class="font-display font-extrabold text-2xl sm:text-3xl text-brand-primary">
                                <span class="counter-value" data-target="1250">0</span>+
                            </p>
                            <p class="text-xs sm:text-sm text-slate-600 font-medium mt-1">Lowongan Magang Aktif</p>
                        </div>
                        <div class="bg-white p-5 rounded-2xl border border-brand-pale shadow-sm card-hover" data-aos="zoom-in" data-aos-delay="100">
                            <p class="font-display font-extrabold text-2xl sm:text-3xl text-brand-navy">
                                <span class="counter-value" data-target="340">0</span>+
                            </p>
                            <p class="text-xs sm:text-sm text-slate-600 font-medium mt-1">Perusahaan Mitra</p>
                        </div>
                        <div class="bg-white p-5 rounded-2xl border border-brand-pale shadow-sm card-hover" data-aos="zoom-in" data-aos-delay="200">
                            <p class="font-display font-extrabold text-2xl sm:text-3xl text-brand-azure">
                                <span class="counter-value" data-target="8500">0</span>+
                            </p>
                            <p class="text-xs sm:text-sm text-slate-600 font-medium mt-1">Mahasiswa Diterima</p>
                        </div>
                        <div class="bg-white p-5 rounded-2xl border border-brand-pale shadow-sm card-hover" data-aos="zoom-in" data-aos-delay="300">
                            <p class="font-display font-extrabold text-2xl sm:text-3xl text-emerald-600">
                                <span class="counter-value" data-target="98">0</span>%
                            </p>
                            <p class="text-xs sm:text-sm text-slate-600 font-medium mt-1">Tingkat Kepuasan Kampus</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- VALUE PROPOSITION -->
            <div class="py-16 md:py-24 bg-white overflow-hidden">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                        <div class="lg:col-span-6 space-y-5" data-aos="fade-right">
                            <span class="inline-block px-3.5 py-1 rounded-full bg-brand-ice text-brand-primary font-semibold text-xs uppercase tracking-wider">{{ t('why_badge') }}</span>
                            <h2 class="font-display font-bold text-2xl sm:text-3xl md:text-4xl text-brand-navy leading-tight">{{ t('why_title') }}</h2>
                            <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
                                {{ t('why_desc') }}
                            </p>
                            <ul class="space-y-3 pt-1">
                                <li class="flex items-center gap-3 text-sm text-brand-navy font-medium"><span class="w-6 h-6 rounded-full bg-brand-ice text-brand-primary flex items-center justify-center text-xs"><i class="fa-solid fa-check"></i></span>{{ t('why_point_1') }}</li>
                                <li class="flex items-center gap-3 text-sm text-brand-navy font-medium"><span class="w-6 h-6 rounded-full bg-brand-ice text-brand-primary flex items-center justify-center text-xs"><i class="fa-solid fa-check"></i></span>{{ t('why_point_2') }}</li>
                                <li class="flex items-center gap-3 text-sm text-brand-navy font-medium"><span class="w-6 h-6 rounded-full bg-brand-ice text-brand-primary flex items-center justify-center text-xs"><i class="fa-solid fa-check"></i></span>{{ t('why_point_3') }}</li>
                            </ul>
                            <div class="pt-3">
                                <button onclick="navigateTo('jobs')" class="btn-shimmer px-6 py-3.5 rounded-xl bg-brand-primary hover:bg-brand-azure text-white font-semibold text-sm shadow-blue-glow transition inline-flex items-center gap-2 group">
                                    <span>{{ t('btn_explore') }}</span>
                                    <i class="fa-solid fa-compass group-hover:rotate-45 transition-transform duration-300"></i>
                                </button>
                            </div>
                        </div>
                        <div class="lg:col-span-6" data-aos="fade-left">
                            <div class="relative group">
                                <div class="absolute -inset-3 rounded-3xl bg-gradient-to-tr from-brand-pale to-brand-ice -rotate-2 group-hover:rotate-0 transition-transform duration-500"></div>
                                <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=900&q=80" alt="Mahasiswa Bekerja" class="relative rounded-2xl w-full h-[340px] sm:h-[400px] object-cover shadow-soft border border-brand-pale">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KATEGORI UNGGULAN -->
            <div class="py-16 md:py-24 soft-gradient-bg border-y border-brand-pale/60">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center max-w-2xl mx-auto mb-12" data-aos="fade-up">
                        <span class="inline-block px-3.5 py-1 rounded-full bg-white text-brand-primary font-semibold text-xs uppercase tracking-wider border border-brand-pale mb-3">{{ t('cat_badge') }}</span>
                        <h2 class="font-display font-bold text-2xl sm:text-3xl md:text-4xl text-brand-navy">{{ t('cat_title') }}</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div class="card-hover bg-white rounded-2xl p-6 shadow-card border border-brand-pale/80 flex flex-col justify-between group" data-aos="fade-up" data-aos-delay="0">
                            <div>
                                <div class="h-44 rounded-xl blue-gradient-card p-6 flex flex-col justify-between text-white mb-6 overflow-hidden relative">
                                    <span class="self-start px-3 py-1 rounded-full bg-white/20 text-xs font-semibold">IT & Software</span>
                                    <div><i class="fa-solid fa-laptop-code text-3xl mb-2 group-hover:scale-110 transition-transform inline-block"></i><p class="font-display font-bold text-lg">Software & Web Engineering</p></div>
                                </div>
                                <h3 class="font-display font-bold text-xl text-brand-navy mb-2">Fullstack & Backend Developer</h3>
                                <p class="text-slate-600 text-sm mb-6">Bangun aplikasi web berskala industri menggunakan Laravel, React, dan cloud modern.</p>
                            </div>
                            <button onclick="quickFilterCategory('IT & Software')" class="btn-shimmer w-full py-3.5 rounded-xl bg-brand-primary hover:bg-brand-azure text-white font-semibold text-sm shadow-blue-glow transition">{{ t('btn_apply_now') }}</button>
                        </div>

                        <div class="card-hover bg-white rounded-2xl p-6 shadow-card border border-brand-pale/80 flex flex-col justify-between group" data-aos="fade-up" data-aos-delay="120">
                            <div>
                                <div class="h-44 rounded-xl bg-gradient-to-br from-brand-azure via-brand-sky to-brand-soft p-6 flex flex-col justify-between text-white mb-6 overflow-hidden relative">
                                    <span class="self-start px-3 py-1 rounded-full bg-brand-navy/25 text-xs font-semibold">Desain & Kreatif</span>
                                    <div><i class="fa-solid fa-layer-group text-3xl mb-2 group-hover:scale-110 transition-transform inline-block"></i><p class="font-display font-bold text-lg">UI/UX & Product Design</p></div>
                                </div>
                                <h3 class="font-display font-bold text-xl text-brand-navy mb-2">Product Designer & Researcher</h3>
                                <p class="text-slate-600 text-sm mb-6">Rancang pengalaman pengguna yang intuitif mulai dari wireframing hingga design system di Figma.</p>
                            </div>
                            <button onclick="quickFilterCategory('Desain & Kreatif')" class="btn-shimmer w-full py-3.5 rounded-xl bg-brand-primary hover:bg-brand-azure text-white font-semibold text-sm shadow-blue-glow transition">{{ t('btn_apply_now') }}</button>
                        </div>

                        <div class="card-hover bg-white rounded-2xl p-6 shadow-card border border-brand-pale/80 flex flex-col justify-between group" data-aos="fade-up" data-aos-delay="240">
                            <div>
                                <div class="h-44 rounded-xl bg-gradient-to-br from-brand-navy via-brand-darkBlue to-brand-primary p-6 flex flex-col justify-between text-white mb-6 overflow-hidden relative">
                                    <span class="self-start px-3 py-1 rounded-full bg-white/20 text-xs font-semibold">Data & AI</span>
                                    <div><i class="fa-solid fa-chart-line text-3xl mb-2 group-hover:scale-110 transition-transform inline-block"></i><p class="font-display font-bold text-lg">Data Science & Analytics</p></div>
                                </div>
                                <h3 class="font-display font-bold text-xl text-brand-navy mb-2">Data Analyst & BI Intern</h3>
                                <p class="text-slate-600 text-sm mb-6">Olah data transaksi dan bangun dashboard insight bisnis untuk mendukung keputusan strategis.</p>
                            </div>
                            <button onclick="quickFilterCategory('Data & AI')" class="btn-shimmer w-full py-3.5 rounded-xl bg-brand-primary hover:bg-brand-azure text-white font-semibold text-sm shadow-blue-glow transition">{{ t('btn_apply_now') }}</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- GAMBAR 1: ALUR PENDAFTARAN (6 LANGKAH MUDAH MEMULAI MAGANG IMPIANMU) -->
            <div class="py-16 md:py-24 bg-white">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="mb-10" data-aos="fade-up">
                        <span class="inline-block px-3.5 py-1 rounded-full bg-brand-ice text-brand-primary font-semibold text-xs uppercase tracking-wider mb-3">ALUR PENDAFTARAN</span>
                        <h2 class="font-display font-extrabold text-2xl sm:text-3xl md:text-4xl text-brand-navy">6 Langkah Mudah Memulai Magang Impianmu</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                        <!-- Langkah 1 -->
                        <div class="card-hover bg-brand-frost/80 rounded-2xl p-6 border border-brand-pale/80" data-aos="fade-up" data-aos-delay="0">
                            <span class="w-9 h-9 rounded-full bg-brand-navy text-white font-display font-bold text-sm flex items-center justify-center mb-4 shadow-sm">1</span>
                            <h3 class="font-display font-bold text-base text-brand-navy mb-2">Buat Profil & CV</h3>
                            <p class="text-xs text-slate-600 leading-relaxed">Lengkapi data akademik, keahlian, tautan portofolio, dan unggah CV terbaru dalam format PDF.</p>
                        </div>

                        <!-- Langkah 2 -->
                        <div class="card-hover bg-brand-frost/80 rounded-2xl p-6 border border-brand-pale/80" data-aos="fade-up" data-aos-delay="60">
                            <span class="w-9 h-9 rounded-full bg-brand-darkBlue text-white font-display font-bold text-sm flex items-center justify-center mb-4 shadow-sm">2</span>
                            <h3 class="font-display font-bold text-base text-brand-navy mb-2">Cari Lowongan</h3>
                            <p class="text-xs text-slate-600 leading-relaxed">Gunakan filter kategori, lokasi, sistem kerja (WFH/WFO), dan uang saku sesuai kebutuhanmu.</p>
                        </div>

                        <!-- Langkah 3 -->
                        <div class="card-hover bg-brand-frost/80 rounded-2xl p-6 border border-brand-pale/80" data-aos="fade-up" data-aos-delay="120">
                            <span class="w-9 h-9 rounded-full bg-brand-primary text-white font-display font-bold text-sm flex items-center justify-center mb-4 shadow-sm">3</span>
                            <h3 class="font-display font-bold text-base text-brand-navy mb-2">Kirim Lamaran</h3>
                            <p class="text-xs text-slate-600 leading-relaxed">Ajukan lamaran hanya dengan satu klik dan sertakan surat pengantar singkat untuk HRD.</p>
                        </div>

                        <!-- Langkah 4 -->
                        <div class="card-hover bg-brand-frost/80 rounded-2xl p-6 border border-brand-pale/80" data-aos="fade-up" data-aos-delay="180">
                            <span class="w-9 h-9 rounded-full bg-brand-azure text-white font-display font-bold text-sm flex items-center justify-center mb-4 shadow-sm">4</span>
                            <h3 class="font-display font-bold text-base text-brand-navy mb-2">Seleksi & Interview</h3>
                            <p class="text-xs text-slate-600 leading-relaxed">Pantau progres lamaran secara real-time saat profilmu direview hingga undangan wawancara.</p>
                        </div>

                        <!-- Langkah 5 -->
                        <div class="card-hover bg-brand-frost/80 rounded-2xl p-6 border border-brand-pale/80" data-aos="fade-up" data-aos-delay="240">
                            <span class="w-9 h-9 rounded-full bg-brand-sky text-white font-display font-bold text-sm flex items-center justify-center mb-4 shadow-sm">5</span>
                            <h3 class="font-display font-bold text-base text-brand-navy mb-2">Terima Offering</h3>
                            <p class="text-xs text-slate-600 leading-relaxed">Dapatkan surat penerimaan resmi (LoA) untuk kebutuhan administrasi kampus dan mulai magang.</p>
                        </div>

                        <!-- Langkah 6 -->
                        <div class="card-hover bg-brand-frost/80 rounded-2xl p-6 border border-brand-pale/80" data-aos="fade-up" data-aos-delay="300">
                            <span class="w-9 h-9 rounded-full bg-brand-primary text-white font-display font-bold text-sm flex items-center justify-center mb-4 shadow-sm">6</span>
                            <h3 class="font-display font-bold text-base text-brand-navy mb-2">Mulai Berkarier</h3>
                            <p class="text-xs text-slate-600 leading-relaxed">Selesaikan proyek nyata bersama mentor dan raih peluang direkrut sebagai karyawan tetap.</p>
                        </div>

                        <!-- Kartu Sorotan Biru (3-6 Bln, 20 SKS, 24 Jam) -->
                        <div class="sm:col-span-2 grid grid-cols-3 gap-3 sm:gap-4" data-aos="zoom-in" data-aos-delay="350">
                            <div class="card-hover rounded-2xl bg-brand-navy text-white p-4 sm:p-5 flex flex-col items-center justify-center text-center shadow-card">
                                <span class="font-display font-extrabold text-xl sm:text-2xl">3–6 Bln</span>
                                <span class="text-[11px] text-brand-pale mt-1">Durasi Fleksibel</span>
                            </div>
                            <div class="card-hover rounded-2xl bg-brand-primary text-white p-4 sm:p-5 flex flex-col items-center justify-center text-center shadow-blue-glow">
                                <span class="font-display font-extrabold text-xl sm:text-2xl">20 SKS</span>
                                <span class="text-[11px] text-brand-pale mt-1">Dukungan Konversi</span>
                            </div>
                            <div class="card-hover rounded-2xl bg-brand-azure text-white p-4 sm:p-5 flex flex-col items-center justify-center text-center shadow-card">
                                <span class="font-display font-extrabold text-xl sm:text-2xl">24 Jam</span>
                                <span class="text-[11px] text-brand-pale mt-1">Respon Cepat HRD</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- GAMBAR 2: KEMITRAAN INDUSTRI -->
            <div class="py-16 md:py-24 soft-gradient-bg border-y border-brand-pale/60 overflow-hidden">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                        <div class="lg:col-span-6" data-aos="fade-right">
                            <div class="relative group">
                                <div class="absolute -inset-3 rounded-3xl bg-brand-pale/60 rotate-2 group-hover:rotate-0 transition-transform duration-500"></div>
                                <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=900&q=80" 
                                     onerror="this.src='https://placehold.co/900x600/062857/8FD3FF?text=Kemitraan+Industri'"
                                     alt="Diskusi Rekruter dan Kandidat" 
                                     class="relative rounded-2xl w-full h-[330px] sm:h-[390px] object-cover shadow-soft border border-brand-pale">
                            </div>
                        </div>

                        <div class="lg:col-span-6 space-y-5" data-aos="fade-left">
                            <span class="inline-block px-3.5 py-1 rounded-full bg-white text-brand-primary font-semibold text-xs uppercase tracking-wider border border-brand-pale">KEMITRAAN INDUSTRI</span>
                            <h2 class="font-display font-extrabold text-2xl sm:text-3xl md:text-4xl text-brand-navy leading-tight">Terhubung Langsung dengan Rekruter & Praktisi Terbaik</h2>
                            <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                                Magang.id bekerja sama langsung dengan divisi Human Capital perusahaan teknologi, perbankan digital, agensi kreatif, hingga instansi riset. Proses seleksi dilakukan secara transparan tanpa perantara.
                            </p>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                                <div class="card-hover bg-white p-5 rounded-2xl border border-brand-pale shadow-sm">
                                    <div class="w-9 h-9 rounded-xl bg-brand-ice text-brand-primary flex items-center justify-center text-sm mb-3">
                                        <i class="fa-solid fa-comments"></i>
                                    </div>
                                    <h4 class="font-display font-bold text-sm text-brand-navy mb-1">Feedback Konstruktif</h4>
                                    <p class="text-xs text-slate-500 leading-relaxed">Catatan langsung dari rekruter pada setiap tahap evaluasi lamaran.</p>
                                </div>
                                <div class="card-hover bg-white p-5 rounded-2xl border border-brand-pale shadow-sm">
                                    <div class="w-9 h-9 rounded-xl bg-brand-ice text-brand-azure flex items-center justify-center text-sm mb-3">
                                        <i class="fa-solid fa-bolt"></i>
                                    </div>
                                    <h4 class="font-display font-bold text-sm text-brand-navy mb-1">Jalur Fast-Track</h4>
                                    <p class="text-xs text-slate-500 leading-relaxed">Kandidat berprestasi berkesempatan mendapat tawaran kerja penuh waktu.</p>
                                </div>
                            </div>

                            <div class="pt-3">
                                <button onclick="navigateTo('companies')" class="btn-shimmer px-6 py-3.5 rounded-xl bg-brand-navy hover:bg-brand-darkBlue text-white font-semibold text-sm shadow-card transition inline-flex items-center gap-2 group">
                                    <span>Lihat Daftar Perusahaan Mitra</span>
                                    <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- GAMBAR 3: CERITA SUKSES (ALUMNI MAGANG & MENTOR INDUSTRI) -->
            <div class="py-16 md:py-24 bg-white">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center max-w-2xl mx-auto mb-14" data-aos="fade-up">
                        <span class="inline-block px-3.5 py-1 rounded-full bg-brand-ice text-brand-primary font-semibold text-xs uppercase tracking-wider mb-3">CERITA SUKSES</span>
                        <h2 class="font-display font-extrabold text-2xl sm:text-3xl md:text-4xl text-brand-navy">Alumni Magang & Mentor Industri</h2>
                        <p class="text-slate-600 text-sm sm:text-base mt-3">Dengarkan pengalaman mahasiswa yang berhasil memulai karier profesional mereka melalui Magang.id.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <!-- Testimoni 1 -->
                        <div class="card-hover bg-brand-frost/70 rounded-3xl p-8 border border-brand-pale text-center flex flex-col justify-between" data-aos="fade-up" data-aos-delay="0">
                            <div>
                                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=300&q=80" alt="Andi Pratama" class="w-20 h-20 rounded-full object-cover mx-auto mb-5 border-4 border-white shadow-md">
                                <h3 class="font-display font-bold text-lg text-brand-navy">Andi Pratama</h3>
                                <p class="text-xs font-semibold text-brand-primary mt-0.5">Backend Engineer Intern @ Tokopedia</p>
                                <p class="text-xs sm:text-sm text-slate-600 italic leading-relaxed mt-4">
                                    "Lewat Magang.id, saya mendapat kesempatan magang di semester 6 dan langsung direkrut menjadi Junior Engineer setelah lulus."
                                </p>
                            </div>
                            <div class="flex items-center justify-center gap-2.5 mt-6">
                                <a href="javascript:void(0)" class="w-8 h-8 rounded-full bg-white border border-brand-pale text-brand-navy hover:bg-brand-primary hover:text-white flex items-center justify-center text-xs transition"><i class="fa-brands fa-linkedin-in"></i></a>
                                <a href="javascript:void(0)" class="w-8 h-8 rounded-full bg-white border border-brand-pale text-brand-navy hover:bg-brand-primary hover:text-white flex items-center justify-center text-xs transition"><i class="fa-brands fa-github"></i></a>
                            </div>
                        </div>

                        <!-- Testimoni 2 -->
                        <div class="card-hover bg-brand-frost/70 rounded-3xl p-8 border border-brand-pale text-center flex flex-col justify-between" data-aos="fade-up" data-aos-delay="120">
                            <div>
                                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=300&q=80" alt="Nadia Maharani" class="w-20 h-20 rounded-full object-cover mx-auto mb-5 border-4 border-white shadow-md">
                                <h3 class="font-display font-bold text-lg text-brand-navy">Nadia Maharani</h3>
                                <p class="text-xs font-semibold text-brand-primary mt-0.5">UI/UX Designer Intern @ Traveloka</p>
                                <p class="text-xs sm:text-sm text-slate-600 italic leading-relaxed mt-4">
                                    "Fitur pelacakan status lamaran sangat membantu. Saya tidak perlu menebak-nebak apakah CV sudah dibaca HRD atau belum."
                                </p>
                            </div>
                            <div class="flex items-center justify-center gap-2.5 mt-6">
                                <a href="javascript:void(0)" class="w-8 h-8 rounded-full bg-white border border-brand-pale text-brand-navy hover:bg-brand-primary hover:text-white flex items-center justify-center text-xs transition"><i class="fa-brands fa-linkedin-in"></i></a>
                                <a href="javascript:void(0)" class="w-8 h-8 rounded-full bg-white border border-brand-pale text-brand-navy hover:bg-brand-primary hover:text-white flex items-center justify-center text-xs transition"><i class="fa-solid fa-globe"></i></a>
                            </div>
                        </div>

                        <!-- Testimoni 3 -->
                        <div class="card-hover bg-brand-frost/70 rounded-3xl p-8 border border-brand-pale text-center flex flex-col justify-between" data-aos="fade-up" data-aos-delay="240">
                            <div>
                                <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=300&q=80" alt="Rizky Kurniawan" class="w-20 h-20 rounded-full object-cover mx-auto mb-5 border-4 border-white shadow-md">
                                <h3 class="font-display font-bold text-lg text-brand-navy">Rizky Kurniawan</h3>
                                <p class="text-xs font-semibold text-brand-primary mt-0.5">Tech Lead & Mentor @ GoTo Group</p>
                                <p class="text-xs sm:text-sm text-slate-600 italic leading-relaxed mt-4">
                                    "Kualitas kandidat dari Magang.id sangat siap belajar. Dashboard perusahaannya memudahkan tim kami menyaring talenta."
                                </p>
                            </div>
                            <div class="flex items-center justify-center gap-2.5 mt-6">
                                <a href="javascript:void(0)" class="w-8 h-8 rounded-full bg-white border border-brand-pale text-brand-navy hover:bg-brand-primary hover:text-white flex items-center justify-center text-xs transition"><i class="fa-brands fa-linkedin-in"></i></a>
                                <a href="javascript:void(0)" class="w-8 h-8 rounded-full bg-white border border-brand-pale text-brand-navy hover:bg-brand-primary hover:text-white flex items-center justify-center text-xs transition"><i class="fa-brands fa-x-twitter"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- GAMBAR 4 (BAGIAN ATAS): KOMUNITAS TALENTA NASIONAL CTA -->
            <div class="py-16 md:py-24 bg-brand-frost border-t border-brand-pale/70">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                        <!-- Kolase Foto 4x2 dengan Badge 45K+ Mahasiswa -->
                        <div class="lg:col-span-5" data-aos="zoom-in">
                            <div class="grid grid-cols-4 gap-3 max-w-md mx-auto">
                                <img src="https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&w=250&q=80" alt="Talenta 1" class="w-full h-24 rounded-2xl object-cover shadow-sm">
                                <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=250&q=80" alt="Talenta 2" class="w-full h-24 rounded-2xl object-cover shadow-sm">
                                <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=250&q=80" alt="Talenta 3" class="w-full h-24 rounded-2xl object-cover shadow-sm">
                                <img src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=250&q=80" alt="Talenta 4" class="w-full h-24 rounded-2xl object-cover shadow-sm">

                                <img src="https://images.unsplash.com/photo-1488426862026-3ee34a7d66df?auto=format&fit=crop&w=250&q=80" alt="Talenta 5" class="w-full h-24 rounded-2xl object-cover shadow-sm">
                                <div class="w-full h-24 rounded-2xl blue-gradient-card text-white flex flex-col items-center justify-center text-center p-2 shadow-blue-glow animate-float">
                                    <span class="font-display font-extrabold text-base sm:text-lg leading-none">45K+</span>
                                    <span class="text-[10px] font-medium text-brand-pale mt-1">Mahasiswa</span>
                                </div>
                                <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=250&q=80" alt="Talenta 6" class="w-full h-24 rounded-2xl object-cover shadow-sm">
                                <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=250&q=80" alt="Talenta 7" class="w-full h-24 rounded-2xl object-cover shadow-sm">
                            </div>
                        </div>

                        <!-- Ajakan Bergabung -->
                        <div class="lg:col-span-7 space-y-5" data-aos="fade-left">
                            <span class="inline-block px-3.5 py-1 rounded-full bg-white text-brand-primary font-semibold text-xs uppercase tracking-wider border border-brand-pale">KOMUNITAS TALENTA NASIONAL</span>
                            <h2 class="font-display font-extrabold text-2xl sm:text-3xl md:text-4xl text-brand-navy leading-tight">
                                Siap Memulai Perjalanan Karier Profesionalmu Hari Ini?
                            </h2>
                            <p class="text-slate-600 text-sm sm:text-base leading-relaxed max-w-2xl">
                                Bergabunglah bersama lebih dari 45.000 mahasiswa dari 300+ perguruan tinggi di seluruh Indonesia, atau daftarkan perusahaan Anda untuk menemukan kandidat magang terbaik.
                            </p>
                            <div class="flex flex-wrap items-center gap-3 pt-2">
                                <a href="{{ route('register') }}" class="btn-shimmer px-6 py-3.5 rounded-xl bg-brand-primary hover:bg-brand-azure text-white font-semibold text-sm shadow-blue-glow transition">
                                    Daftar Sebagai Mahasiswa
                                </a>
                                <a href="{{ route('register') }}" class="px-6 py-3.5 rounded-xl bg-white hover:bg-brand-ice text-brand-navy font-semibold text-sm border border-brand-pale shadow-sm transition">
                                    Rekrut Talenta Magang
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- HALAMAN 2: CARI LOWONGAN -->
        <section id="page-jobs" class="page-section hidden py-10 md:py-14 bg-brand-frost min-h-screen">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="mb-8">
                    <h1 class="font-display font-extrabold text-2xl sm:text-3xl text-brand-navy">{{ t('jobs_title') }}</h1>
                    <p class="text-slate-600 text-sm mt-1">{{ t('jobs_subtitle') }}</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                    <aside class="lg:col-span-4 xl:col-span-3">
                        <div class="bg-white rounded-2xl p-6 shadow-card border border-brand-pale sticky top-24 space-y-5">
                            <div class="flex items-center justify-between border-b border-brand-pale pb-3">
                                <h2 class="font-display font-bold text-base text-brand-navy"><i class="fa-solid fa-sliders text-brand-primary mx-1"></i> {{ t('filter_title') }}</h2>
                                <button onclick="resetJobFilters()" class="text-xs font-semibold text-brand-primary hover:underline">Reset</button>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-brand-navy mb-1.5">Posisi / Keahlian</label>
                                <input id="filter-keyword" oninput="applyJobFilters()" type="text" placeholder="Contoh: Laravel, Figma..." class="w-full px-3.5 py-2.5 rounded-xl bg-brand-frost border border-brand-pale text-sm focus:border-brand-primary focus:outline-none transition">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-brand-navy mb-1.5">Lokasi / Kota</label>
                                <select id="filter-city" onchange="applyJobFilters()" class="w-full px-3.5 py-2.5 rounded-xl bg-brand-frost border border-brand-pale text-sm">
                                    <option value="">Semua Kota</option>
                                    <option value="Banda Aceh">Banda Aceh</option>
                                    <option value="Jakarta">Jakarta</option>
                                    <option value="Bandung">Bandung</option>
                                    <option value="Yogyakarta">Yogyakarta</option>
                                    <option value="Surabaya">Surabaya</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-brand-navy mb-1.5">Kategori Bidang</label>
                                <select id="filter-category" onchange="applyJobFilters()" class="w-full px-3.5 py-2.5 rounded-xl bg-brand-frost border border-brand-pale text-sm">
                                    <option value="">Semua Kategori</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-brand-navy mb-2">Sistem Kerja</label>
                                <div class="grid grid-cols-3 gap-2">
                                    <label class="cursor-pointer"><input type="radio" name="work_type" value="" checked onchange="applyJobFilters()" class="peer hidden"><span class="block text-center py-2 rounded-xl border border-brand-pale text-xs font-semibold text-slate-600 peer-checked:bg-brand-primary peer-checked:text-white transition">Semua</span></label>
                                    <label class="cursor-pointer"><input type="radio" name="work_type" value="WFH" onchange="applyJobFilters()" class="peer hidden"><span class="block text-center py-2 rounded-xl border border-brand-pale text-xs font-semibold text-slate-600 peer-checked:bg-brand-primary peer-checked:text-white transition">WFH</span></label>
                                    <label class="cursor-pointer"><input type="radio" name="work_type" value="Hybrid" onchange="applyJobFilters()" class="peer hidden"><span class="block text-center py-2 rounded-xl border border-brand-pale text-xs font-semibold text-slate-600 peer-checked:bg-brand-primary peer-checked:text-white transition">Hybrid</span></label>
                                    <label class="cursor-pointer col-span-3"><input type="radio" name="work_type" value="WFO" onchange="applyJobFilters()" class="peer hidden"><span class="block text-center py-2 rounded-xl border border-brand-pale text-xs font-semibold text-slate-600 peer-checked:bg-brand-primary peer-checked:text-white transition">WFO (Kantor)</span></label>
                                </div>
                            </div>

                            <div>
                                <label class="flex items-center gap-2.5 cursor-pointer p-3 rounded-xl bg-brand-ice/70 border border-brand-pale">
                                    <input id="filter-paid" type="checkbox" onchange="applyJobFilters()" class="w-4 h-4 accent-brand-primary rounded">
                                    <span class="text-xs font-semibold text-brand-navy">Hanya Magang Berbayar (Paid)</span>
                                </label>
                            </div>
                        </div>
                    </aside>

                    <div class="lg:col-span-8 xl:col-span-9">
                        <div class="flex items-center justify-between mb-5">
                            <p class="text-sm text-slate-600">Menampilkan <span id="jobs-count" class="font-bold text-brand-navy">{{ $internships->count() }}</span> lowongan magang tersedia</p>
                        </div>

                        <div id="jobs-list-container" class="space-y-4">
                            @foreach($internships as $index => $job)
                                @php $isSaved = in_array($job->id, $savedJobIds); @endphp
                                <div class="job-card card-hover stagger-item bg-white rounded-2xl p-6 shadow-card border border-brand-pale hover:border-brand-sky flex flex-col sm:flex-row justify-between gap-5"
                                     style="animation-delay: {{ $index * 60 }}ms"
                                     data-title="{{ strtolower($job->title) }}"
                                     data-company="{{ strtolower($job->company->name) }}"
                                     data-city="{{ $job->city }}"
                                     data-category="{{ $job->category }}"
                                     data-worktype="{{ $job->work_type }}"
                                     data-paid="{{ $job->is_paid ? '1' : '0' }}"
                                     data-skills="{{ strtolower(implode(',', $job->skills ?? [])) }}">
                                    <div class="space-y-3">
                                        <div class="flex items-start gap-3.5">
                                            <div class="w-12 h-12 rounded-xl blue-gradient-card text-white font-display font-bold flex items-center justify-center text-lg shrink-0">
                                                {{ strtoupper(substr($job->company->name, 0, 2)) }}
                                            </div>
                                            <div>
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <h3 class="font-display font-bold text-lg text-brand-navy hover:text-brand-primary cursor-pointer transition" onclick="openJobDetailModal({{ $job->id }})">{{ $job->title }}</h3>
                                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $job->is_paid ? 'bg-brand-ice text-brand-primary' : 'bg-slate-100 text-slate-600' }}">
                                                        {{ $job->is_paid ? 'Paid Internship' : 'Unpaid' }}
                                                    </span>
                                                </div>
                                                <p class="text-xs sm:text-sm text-slate-600 font-medium mt-0.5">
                                                    {{ $job->company->name }} <i class="fa-solid fa-circle-check text-brand-primary text-xs mx-1"></i>
                                                </p>
                                            </div>
                                        </div>

                                        <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-slate-600">
                                            <span><i class="fa-solid fa-location-dot text-brand-primary mx-1"></i>{{ $job->city }} ({{ $job->work_type }})</span>
                                            <span><i class="fa-solid fa-wallet text-brand-azure mx-1"></i>{{ $job->allowance }}</span>
                                            <span><i class="fa-regular fa-clock text-brand-sky mx-1"></i>Durasi: {{ $job->duration }}</span>
                                        </div>

                                        <div class="flex flex-wrap gap-1.5 pt-1">
                                            @foreach(($job->skills ?? []) as $skill)
                                                <span class="px-2.5 py-1 rounded-lg bg-brand-frost border border-brand-pale text-brand-darkBlue text-xs font-medium">{{ $skill }}</span>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="flex sm:flex-col justify-between items-end shrink-0 border-t sm:border-t-0 pt-4 sm:pt-0 border-brand-pale">
                                        @auth
                                            <form method="POST" action="{{ route('internships.save', $job->id) }}">
                                                @csrf
                                                <button type="submit" class="p-2.5 rounded-xl border {{ $isSaved ? 'bg-brand-ice border-brand-primary text-brand-primary' : 'bg-white border-brand-pale text-slate-400 hover:text-brand-primary' }} hover:scale-105 transition" title="Simpan Lowongan">
                                                    <i class="{{ $isSaved ? 'fa-solid' : 'fa-regular' }} fa-bookmark"></i>
                                                </button>
                                            </form>
                                        @else
                                            <a href="{{ route('login') }}" class="p-2.5 rounded-xl border bg-white border-brand-pale text-slate-400 hover:text-brand-primary hover:scale-105 transition" title="Login untuk menyimpan">
                                                <i class="fa-regular fa-bookmark"></i>
                                            </a>
                                        @endauth

                                        <div class="text-end">
                                            <p class="text-[11px] text-slate-400 mb-2">Tenggat: {{ $job->deadline }}</p>
                                            <button onclick="openJobDetailModal({{ $job->id }})" class="btn-shimmer px-5 py-2.5 rounded-xl bg-brand-primary hover:bg-brand-azure text-white text-xs font-semibold shadow-blue-glow transition">
                                                {{ t('btn_detail_apply') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- HALAMAN 3: PERUSAHAAN MITRA -->
        <section id="page-companies" class="page-section hidden py-10 md:py-14 bg-brand-frost min-h-screen">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="mb-10">
                    <span class="inline-block px-3 py-1 rounded-full bg-brand-ice text-brand-primary font-semibold text-xs mb-2">Mitra Terverifikasi</span>
                    <h1 class="font-display font-extrabold text-2xl sm:text-3xl text-brand-navy">Perusahaan Mitra Magang.id</h1>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($companies as $index => $comp)
                        <div class="card-hover stagger-item bg-white rounded-2xl p-6 shadow-card border border-brand-pale flex flex-col justify-between" style="animation-delay: {{ $index * 70 }}ms">
                            <div>
                                <div class="flex items-start justify-between gap-3 mb-4">
                                    <div class="w-12 h-12 rounded-xl blue-gradient-card text-white font-display font-bold flex items-center justify-center text-lg">
                                        {{ strtoupper(substr($comp->name, 0, 2)) }}
                                    </div>
                                    <span class="px-2.5 py-1 rounded-full bg-brand-ice text-brand-primary text-xs font-semibold">
                                        <i class="fa-solid fa-circle-check mx-1"></i>Terverifikasi
                                    </span>
                                </div>
                                <h3 class="font-display font-bold text-lg text-brand-navy">{{ $comp->name }}</h3>
                                <p class="text-xs text-brand-azure font-medium mt-0.5">{{ $comp->industry }} • {{ $comp->city }}</p>
                                <p class="text-xs sm:text-sm text-slate-600 mt-3 leading-relaxed">{{ $comp->description }}</p>
                            </div>
                            <div class="pt-5 mt-5 border-t border-brand-pale flex items-center justify-between">
                                <span class="text-xs font-bold text-brand-navy">{{ $comp->internships_count }} Lowongan Aktif</span>
                                <button onclick="navigateTo('jobs')" class="text-xs font-semibold text-brand-primary hover:underline group">Lihat Posisi <i class="fa-solid fa-arrow-right mx-1 group-hover:translate-x-1 transition-transform"></i></button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- HALAMAN 4: DASHBOARD MAHASISWA -->
        @auth
            @if(Auth::user()->role === 'candidate')
                <section id="page-candidate" class="page-section hidden py-10 md:py-14 bg-brand-frost min-h-screen">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-card border border-brand-pale mb-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                            <div class="flex items-center gap-4">
                                <div class="w-16 h-16 rounded-2xl blue-gradient-card text-white font-display font-bold text-2xl flex items-center justify-center">
                                    {{ strtoupper(substr($student->name ?? 'MH', 0, 2)) }}
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h1 class="font-display font-bold text-xl sm:text-2xl text-brand-navy">{{ $student->name }}</h1>
                                        <span class="px-2.5 py-0.5 rounded-full bg-brand-ice text-brand-primary text-xs font-semibold">Mahasiswa Aktif</span>
                                    </div>
                                    <p class="text-sm text-slate-600 mt-0.5">
                                        {{ $candidateProfile->major ?? 'Belum diisi' }} • Semester {{ $candidateProfile->semester ?? '-' }} • IPK {{ $candidateProfile->gpa ?? '-' }}
                                    </p>
                                </div>
                            </div>
                            <button onclick="navigateTo('jobs')" class="btn-shimmer px-5 py-2.5 rounded-xl bg-brand-primary hover:bg-brand-azure text-white text-sm font-semibold shadow-blue-glow transition">
                                <i class="fa-solid fa-plus mx-1"></i> {{ t('nav_jobs') }}
                            </button>
                        </div>

                        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                            <div class="card-hover bg-white p-5 rounded-2xl border border-brand-pale shadow-sm">
                                <p class="text-xs text-slate-500 font-medium">Total Lamaran Terkirim</p>
                                <p class="font-display font-extrabold text-2xl text-brand-navy mt-1">{{ $candidateApplications->count() }}</p>
                            </div>
                            <div class="card-hover bg-white p-5 rounded-2xl border border-brand-pale shadow-sm">
                                <p class="text-xs text-slate-500 font-medium">Sedang Direview HRD</p>
                                <p class="font-display font-extrabold text-2xl text-brand-primary mt-1">{{ $candidateApplications->where('status', 'reviewed')->count() }}</p>
                            </div>
                            <div class="card-hover bg-white p-5 rounded-2xl border border-brand-pale shadow-sm">
                                <p class="text-xs text-slate-500 font-medium">Tahap Interview</p>
                                <p class="font-display font-extrabold text-2xl text-amber-500 mt-1">{{ $candidateApplications->where('status', 'interview')->count() }}</p>
                            </div>
                            <div class="card-hover bg-white p-5 rounded-2xl border border-brand-pale shadow-sm">
                                <p class="text-xs text-slate-500 font-medium">Lowongan Tersimpan</p>
                                <p class="font-display font-extrabold text-2xl text-brand-azure mt-1">{{ count($savedJobIds) }}</p>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2 mb-6 border-b border-brand-pale pb-3">
                            <button onclick="switchCandidateTab('applications')" id="tab-btn-applications" class="cand-tab-btn px-4 py-2 rounded-xl text-sm font-semibold bg-brand-primary text-white transition">Status Lamaran Saya</button>
                            <button onclick="switchCandidateTab('saved')" id="tab-btn-saved" class="cand-tab-btn px-4 py-2 rounded-xl text-sm font-semibold bg-white text-slate-600 hover:bg-brand-ice transition">Lowongan Tersimpan</button>
                            <button onclick="switchCandidateTab('profile')" id="tab-btn-profile" class="cand-tab-btn px-4 py-2 rounded-xl text-sm font-semibold bg-white text-slate-600 hover:bg-brand-ice transition">Edit Profil & CV</button>
                        </div>

                        <div id="cand-tab-applications" class="bg-white rounded-2xl shadow-card border border-brand-pale overflow-hidden">
                            <div class="overflow-x-auto">
                                <table class="w-full text-start border-collapse">
                                    <thead>
                                        <tr class="bg-brand-ice/70 text-brand-navy text-xs uppercase tracking-wider border-b border-brand-pale">
                                            <th class="py-4 px-6 font-bold">Posisi & Perusahaan</th>
                                            <th class="py-4 px-6 font-bold">Tanggal Lamar</th>
                                            <th class="py-4 px-6 font-bold">Status Seleksi</th>
                                            <th class="py-4 px-6 font-bold">Catatan Rekruter</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-brand-pale/60 text-sm">
                                        @forelse($candidateApplications as $app)
                                            <tr class="hover:bg-brand-frost/70 transition">
                                                <td class="py-4 px-6">
                                                    <p class="font-bold text-brand-navy">{{ $app->internship->title }}</p>
                                                    <p class="text-xs text-slate-500">{{ $app->internship->company->name }}</p>
                                                </td>
                                                <td class="py-4 px-6 text-xs text-slate-600">{{ $app->created_at->format('d M Y') }}</td>
                                                <td class="py-4 px-6">
                                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-brand-ice text-brand-primary uppercase">{{ $app->status }}</span>
                                                </td>
                                                <td class="py-4 px-6 text-xs text-slate-600 max-w-xs">{{ $app->recruiter_notes }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="4" class="py-8 text-center text-slate-500">Belum ada lamaran terkirim.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div id="cand-tab-saved" class="hidden grid grid-cols-1 md:grid-cols-2 gap-4">
                            @forelse($internships->whereIn('id', $savedJobIds) as $saved)
                                <div class="card-hover bg-white p-5 rounded-2xl border border-brand-pale flex items-center justify-between gap-4">
                                    <div>
                                        <h4 class="font-bold text-sm text-brand-navy">{{ $saved->title }}</h4>
                                        <p class="text-xs text-slate-500">{{ $saved->company->name }} • {{ $saved->city }}</p>
                                    </div>
                                    <button onclick="openJobDetailModal({{ $saved->id }})" class="px-4 py-2 rounded-xl bg-brand-primary text-white text-xs font-semibold">Lamar</button>
                                </div>
                            @empty
                                <p class="text-sm text-slate-500 col-span-2 bg-white p-6 rounded-2xl border border-brand-pale">Belum ada lowongan yang disimpan.</p>
                            @endforelse
                        </div>

                        <div id="cand-tab-profile" class="hidden bg-white rounded-2xl p-6 sm:p-8 shadow-card border border-brand-pale">
                            <h2 class="font-display font-bold text-lg text-brand-navy mb-6">Lengkapi Profil Akademik & CV</h2>
                            <form method="POST" action="{{ route('candidate.profile.update') }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                @csrf
                                <div>
                                    <label class="block text-xs font-semibold text-brand-navy mb-1.5">Nama Lengkap</label>
                                    <input name="name" type="text" value="{{ $student->name }}" required class="w-full px-4 py-2.5 rounded-xl bg-brand-frost border border-brand-pale text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-brand-navy mb-1.5">Universitas / Perguruan Tinggi</label>
                                    <input name="university" type="text" value="{{ $candidateProfile->university ?? '' }}" required class="w-full px-4 py-2.5 rounded-xl bg-brand-frost border border-brand-pale text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-brand-navy mb-1.5">Program Studi / Jurusan</label>
                                    <input name="major" type="text" value="{{ $candidateProfile->major ?? '' }}" required class="w-full px-4 py-2.5 rounded-xl bg-brand-frost border border-brand-pale text-sm">
                                </div>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-brand-navy mb-1.5">Semester</label>
                                        <input name="semester" type="number" value="{{ $candidateProfile->semester ?? 6 }}" min="1" max="14" class="w-full px-4 py-2.5 rounded-xl bg-brand-frost border border-brand-pale text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-brand-navy mb-1.5">IPK Terakhir</label>
                                        <input name="gpa" type="text" value="{{ $candidateProfile->gpa ?? '' }}" class="w-full px-4 py-2.5 rounded-xl bg-brand-frost border border-brand-pale text-sm">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-brand-navy mb-1.5">Tautan Portofolio / GitHub</label>
                                    <input name="portfolio_url" type="url" value="{{ $candidateProfile->portfolio_url ?? '' }}" class="w-full px-4 py-2.5 rounded-xl bg-brand-frost border border-brand-pale text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-brand-navy mb-1.5">Unggah File CV (PDF Maks. 2MB)</label>
                                    <input name="cv_file" type="file" accept=".pdf" class="w-full px-3 py-2 rounded-xl bg-brand-frost border border-brand-pale text-xs file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-brand-primary file:text-white file:font-semibold">
                                    @if($candidateProfile?->cv_path)
                                        <a href="{{ asset('storage/' . $candidateProfile->cv_path) }}" target="_blank" class="inline-block mt-1.5 text-xs text-brand-primary font-semibold hover:underline">
                                            <i class="fa-solid fa-file-pdf mx-1"></i>Lihat CV Tersimpan
                                        </a>
                                    @endif
                                </div>
                                <div class="md:col-span-2 flex justify-end pt-2">
                                    <button type="submit" class="btn-shimmer px-6 py-3 rounded-xl bg-brand-primary hover:bg-brand-azure text-white font-semibold text-sm shadow-blue-glow transition">
                                        Simpan Perubahan Profil
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </section>
            @endif
        @endauth

        <!-- HALAMAN 5: DASHBOARD PERUSAHAAN -->
        @auth
            @if(Auth::user()->role === 'company')
                <section id="page-company" class="page-section hidden py-10 md:py-14 bg-brand-frost min-h-screen">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                            <div>
                                <div class="flex items-center gap-2">
                                    <h1 class="font-display font-extrabold text-2xl sm:text-3xl text-brand-navy">Dashboard Rekruter</h1>
                                    <span class="px-2.5 py-0.5 rounded-full bg-brand-primary text-white text-xs font-semibold"><i class="fa-solid fa-circle-check mx-1"></i>Terverifikasi</span>
                                </div>
                                <p class="text-slate-600 text-sm mt-1">{{ $myCompany->name ?? 'Perusahaan Mitra' }} • Kelola lowongan & seleksi kandidat magang.</p>
                            </div>
                            <button onclick="openNewJobModal()" class="btn-shimmer px-5 py-3 rounded-xl bg-brand-primary hover:bg-brand-azure text-white font-semibold text-sm shadow-blue-glow transition flex items-center gap-2 self-start">
                                <i class="fa-solid fa-plus"></i>
                                <span>Buat Lowongan Baru</span>
                            </button>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
                            <div class="card-hover bg-white p-6 rounded-2xl border border-brand-pale shadow-sm flex items-center justify-between">
                                <div>
                                    <p class="text-xs text-slate-500 font-medium">Lowongan Aktif</p>
                                    <p class="font-display font-extrabold text-3xl text-brand-navy mt-1">{{ $myCompany ? $myCompany->internships->count() : 0 }}</p>
                                </div>
                                <div class="w-12 h-12 rounded-xl bg-brand-ice text-brand-primary flex items-center justify-center text-xl"><i class="fa-solid fa-briefcase"></i></div>
                            </div>
                            <div class="card-hover bg-white p-6 rounded-2xl border border-brand-pale shadow-sm flex items-center justify-between">
                                <div>
                                    <p class="text-xs text-slate-500 font-medium">Total Pelamar Masuk</p>
                                    <p class="font-display font-extrabold text-3xl text-brand-azure mt-1">{{ $companyApplicants->count() }}</p>
                                </div>
                                <div class="w-12 h-12 rounded-xl bg-brand-ice text-brand-azure flex items-center justify-center text-xl"><i class="fa-solid fa-users"></i></div>
                            </div>
                            <div class="card-hover bg-white p-6 rounded-2xl border border-brand-pale shadow-sm flex items-center justify-between">
                                <div>
                                    <p class="text-xs text-slate-500 font-medium">Kandidat Lolos / Accepted</p>
                                    <p class="font-display font-extrabold text-3xl text-emerald-600 mt-1">{{ $companyApplicants->where('status', 'accepted')->count() }}</p>
                                </div>
                                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl"><i class="fa-solid fa-user-check"></i></div>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl shadow-card border border-brand-pale overflow-hidden">
                            <div class="p-6 border-b border-brand-pale">
                                <h2 class="font-display font-bold text-lg text-brand-navy">Manajemen Pelamar Masuk</h2>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-start border-collapse">
                                    <thead>
                                        <tr class="bg-brand-ice/70 text-brand-navy text-xs uppercase tracking-wider border-b border-brand-pale">
                                            <th class="py-4 px-6 font-bold">Nama Kandidat & Kampus</th>
                                            <th class="py-4 px-6 font-bold">Posisi Dilamar</th>
                                            <th class="py-4 px-6 font-bold">IPK & CV</th>
                                            <th class="py-4 px-6 font-bold">Status Saat Ini</th>
                                            <th class="py-4 px-6 font-bold">Ubah Status Seleksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-brand-pale/60 text-sm">
                                        @forelse($companyApplicants as $candApp)
                                            <tr class="hover:bg-brand-frost/70 transition">
                                                <td class="py-4 px-6">
                                                    <p class="font-bold text-brand-navy">{{ $candApp->user->name }}</p>
                                                    <p class="text-xs text-slate-500">{{ $candApp->user->candidateProfile->university ?? '-' }} — {{ $candApp->user->candidateProfile->major ?? '-' }}</p>
                                                </td>
                                                <td class="py-4 px-6 text-xs font-semibold text-brand-darkBlue">{{ $candApp->internship->title }}</td>
                                                <td class="py-4 px-6">
                                                    <span class="text-xs font-bold text-brand-navy mx-2">IPK {{ $candApp->user->candidateProfile->gpa ?? '-' }}</span>
                                                    @if($candApp->user->candidateProfile?->cv_path)
                                                        <a href="{{ asset('storage/' . $candApp->user->candidateProfile->cv_path) }}" target="_blank" class="text-xs text-brand-primary hover:underline">
                                                            <i class="fa-solid fa-file-arrow-down mx-1"></i>CV PDF
                                                        </a>
                                                    @endif
                                                </td>
                                                <td class="py-4 px-6">
                                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-brand-ice text-brand-primary uppercase">{{ $candApp->status }}</span>
                                                </td>
                                                <td class="py-4 px-6">
                                                    <form method="POST" action="{{ route('company.applications.status', $candApp->id) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <select name="status" onchange="this.form.submit()" class="px-3 py-1.5 rounded-xl bg-brand-frost border border-brand-pale text-xs font-semibold text-brand-navy">
                                                            @foreach(['pending', 'reviewed', 'interview', 'accepted', 'rejected'] as $st)
                                                                <option value="{{ $st }}" {{ $candApp->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                                            @endforeach
                                                        </select>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="5" class="py-8 text-center text-slate-500">Belum ada pelamar masuk.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>
            @endif
        @endauth

        <!-- HALAMAN 6: PANEL ADMIN -->
        @auth
            @if(Auth::user()->role === 'admin')
                <section id="page-admin" class="page-section hidden py-10 md:py-14 bg-brand-frost min-h-screen">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="mb-8">
                            <span class="inline-block px-3 py-1 rounded-full bg-brand-navy text-white font-semibold text-xs mb-2">Super Admin Panel</span>
                            <h1 class="font-display font-extrabold text-2xl sm:text-3xl text-brand-navy">Moderasi Perusahaan & Master Data</h1>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                            <div class="lg:col-span-8 bg-white rounded-2xl shadow-card border border-brand-pale overflow-hidden">
                                <div class="p-6 border-b border-brand-pale">
                                    <h2 class="font-display font-bold text-lg text-brand-navy">Daftar Verifikasi Perusahaan</h2>
                                </div>
                                <div class="divide-y divide-brand-pale/70">
                                    @foreach($pendingCompanies as $comp)
                                        <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <h3 class="font-bold text-base text-brand-navy">{{ $comp->name }}</h3>
                                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $comp->status === 'verified' ? 'bg-emerald-100 text-emerald-700' : ($comp->status === 'rejected' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">
                                                        {{ ucfirst($comp->status) }}
                                                    </span>
                                                </div>
                                                <p class="text-xs text-slate-500 mt-1">Industri: {{ $comp->industry }} • Kota: {{ $comp->city }} • NPWP: {{ $comp->npwp }}</p>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <form method="POST" action="{{ route('admin.companies.verify', $comp->id) }}">
                                                    @csrf @method('PATCH')
                                                    <input type="hidden" name="status" value="verified">
                                                    <button type="submit" class="px-4 py-2 rounded-xl bg-brand-primary hover:bg-brand-azure text-white text-xs font-semibold transition">Setujui</button>
                                                </form>
                                                <form method="POST" action="{{ route('admin.companies.verify', $comp->id) }}">
                                                    @csrf @method('PATCH')
                                                    <input type="hidden" name="status" value="rejected">
                                                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-semibold transition">Tolak</button>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="lg:col-span-4 space-y-6">
                                <div class="bg-white rounded-2xl p-6 shadow-card border border-brand-pale">
                                    <h3 class="font-display font-bold text-base text-brand-navy mb-4">Master Kategori Lowongan</h3>
                                    <div class="flex flex-wrap gap-2 mb-4">
                                        @foreach($categories as $cat)
                                            <span class="px-3 py-1.5 rounded-xl bg-brand-ice text-brand-primary text-xs font-semibold">{{ $cat->name }}</span>
                                        @endforeach
                                    </div>
                                    <form method="POST" action="{{ route('admin.categories.store') }}" class="flex gap-2">
                                        @csrf
                                        <input name="name" type="text" placeholder="Tambah kategori..." required class="flex-grow px-3.5 py-2 rounded-xl bg-brand-frost border border-brand-pale text-xs">
                                        <button type="submit" class="px-4 py-2 rounded-xl bg-brand-primary text-white text-xs font-semibold hover:bg-brand-azure transition">Tambah</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            @endif
        @endauth

    </main>

    <!-- GAMBAR 4 (BAGIAN BAWAH): FOOTER LENGKAP DENGAN ALAMAT BANDA ACEH & PEMILIH BAHASA -->
    <footer class="bg-brand-navy text-white pt-16 pb-10 border-t border-brand-darkBlue">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-12 border-b border-white/10">
                <!-- Kolom 1: Identitas & Alamat -->
                <div class="md:col-span-5 space-y-4">
                    <div class="flex items-center gap-2.5">
                        <div class="w-10 h-10 rounded-xl blue-gradient-card flex items-center justify-center text-white shadow-blue-glow">
                            <i class="fa-solid fa-graduation-cap text-lg"></i>
                        </div>
                        <span class="font-display font-extrabold text-xl tracking-tight text-white">Magang<span class="text-brand-sky">.id</span></span>
                    </div>
                    <p class="text-xs sm:text-sm text-brand-pale/80 leading-relaxed max-w-sm">
                        Platform penghubung talenta mahasiswa Indonesia dengan ribuan peluang magang terverifikasi di perusahaan digital, startup, dan korporasi nasional.
                    </p>
                    <ul class="space-y-2 text-xs text-brand-pale/90 pt-1">
                        <li class="flex items-center gap-2.5">
                            <i class="fa-solid fa-location-dot text-brand-sky"></i>
                            <span>Jl. Lintas Sumatra, Banda Aceh</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fa-solid fa-envelope text-brand-sky"></i>
                            <span>halo@magang.id • kemitraan@magang.id</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fa-solid fa-phone text-brand-sky"></i>
                            <span>(0651) 5088-9910</span>
                        </li>
                    </ul>
                </div>

                <!-- Kolom 2: Navigasi Platform -->
                <div class="md:col-span-3 space-y-3">
                    <h4 class="font-display font-bold text-sm text-white">Navigasi Platform</h4>
                    <ul class="space-y-2.5 text-xs text-brand-pale/80">
                        <li><button onclick="navigateTo('home')" class="hover:text-brand-sky transition">Beranda Utama</button></li>
                        <li><button onclick="navigateTo('jobs')" class="hover:text-brand-sky transition">Cari Lowongan Magang</button></li>
                        <li><button onclick="navigateTo('companies')" class="hover:text-brand-sky transition">Perusahaan Mitra</button></li>
                        <li><a href="{{ route('login') }}" class="hover:text-brand-sky transition">Portal Mahasiswa</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-brand-sky transition">Portal Rekruter</a></li>
                    </ul>
                </div>

                <!-- Kolom 3: Berlangganan Info Lowongan -->
                <div class="md:col-span-4 space-y-3">
                    <h4 class="font-display font-bold text-sm text-white">Berlangganan Info Lowongan</h4>
                    <p class="text-xs text-brand-pale/80 leading-relaxed">
                        Dapatkan rekomendasi lowongan magang terbaru dan tips lolos interview HRD langsung di kotak masuk emailmu setiap minggu.
                    </p>
                    <form onsubmit="event.preventDefault(); showToast('Terima kasih! Email kamu telah terdaftar untuk info lowongan mingguan.'); this.reset();" class="flex gap-2 pt-1">
                        <input type="email" required placeholder="Masukkan alamat email..." class="flex-grow px-4 py-2.5 rounded-xl bg-white text-brand-navy text-xs placeholder-slate-400 focus:outline-none">
                        <button type="submit" class="btn-shimmer px-4 py-2.5 rounded-xl bg-brand-primary hover:bg-brand-azure text-white text-xs font-semibold shadow-blue-glow transition">
                            Subscribe
                        </button>
                    </form>
                    <div class="flex items-center gap-2.5 pt-2">
                        <a href="javascript:void(0)" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-brand-primary text-white flex items-center justify-center text-xs transition"><i class="fa-brands fa-instagram"></i></a>
                        <a href="javascript:void(0)" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-brand-primary text-white flex items-center justify-center text-xs transition"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="javascript:void(0)" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-brand-primary text-white flex items-center justify-center text-xs transition"><i class="fa-brands fa-x-twitter"></i></a>
                        <a href="javascript:void(0)" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-brand-primary text-white flex items-center justify-center text-xs transition"><i class="fa-brands fa-youtube"></i></a>
                    </div>
                </div>
            </div>

            <!-- Baris Paling Bawah: Hak Cipta, Tombol Ganti Bahasa (ID / EN / MS / AR), & Top -->
            <div class="pt-8 flex flex-col lg:flex-row items-center justify-between gap-5 text-xs text-brand-pale/80">
                <p>&copy; 2026 Magang.id — {{ t('footer_rights') }}</p>

                <!-- Tombol Ganti Bahasa (ID / EN / MS / AR) -->
                <div class="flex flex-wrap items-center justify-center gap-2 bg-brand-darkBlue/80 p-1.5 rounded-2xl border border-white/10">
                    <span class="px-2 text-brand-soft font-medium"><i class="fa-solid fa-globe mx-1"></i>Bahasa:</span>
                    <a href="{{ route('language.switch', 'id') }}"
                       class="px-3 py-1.5 rounded-xl font-semibold transition {{ app()->getLocale() === 'id' ? 'bg-brand-primary text-white shadow-sm' : 'text-brand-pale hover:bg-white/10' }}">
                        🇮🇩 Indonesia
                    </a>
                    <a href="{{ route('language.switch', 'en') }}"
                       class="px-3 py-1.5 rounded-xl font-semibold transition {{ app()->getLocale() === 'en' ? 'bg-brand-primary text-white shadow-sm' : 'text-brand-pale hover:bg-white/10' }}">
                        🇬🇧 English
                    </a>
                    <a href="{{ route('language.switch', 'ms') }}"
                       class="px-3 py-1.5 rounded-xl font-semibold transition {{ app()->getLocale() === 'ms' ? 'bg-brand-primary text-white shadow-sm' : 'text-brand-pale hover:bg-white/10' }}">
                        🇲🇾 Melayu
                    </a>
                    <a href="{{ route('language.switch', 'ar') }}"
                       class="px-3 py-1.5 rounded-xl font-semibold transition {{ app()->getLocale() === 'ar' ? 'bg-brand-primary text-white shadow-sm' : 'text-brand-pale hover:bg-white/10' }}">
                        🇸🇦 العربية
                    </a>
                </div>

                <div class="flex items-center gap-4">
                    <a href="javascript:void(0)" class="hover:text-white transition">Syarat & Ketentuan</a>
                    <a href="javascript:void(0)" class="hover:text-white transition">Kebijakan Privasi</a>
                    <button onclick="window.scrollTo({top:0, behavior:'smooth'})" class="px-3.5 py-2 rounded-xl bg-white/10 hover:bg-brand-primary text-white transition group">
                        {{ t('back_to_top') }} <i class="fa-solid fa-arrow-up mx-1 group-hover:-translate-y-0.5 transition-transform"></i>
                    </button>
                </div>
            </div>
        </div>
    </footer>

    <!-- MODAL 1: DETAIL LOWONGAN & FORM LAMAR -->
    <div id="job-detail-modal" class="fixed inset-0 z-50 hidden bg-brand-navy/70 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
        <div class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl border border-brand-pale relative my-8 page-section">
            <button onclick="closeModal('job-detail-modal')" class="absolute top-5 right-5 w-9 h-9 rounded-full bg-brand-frost hover:bg-brand-ice text-brand-navy flex items-center justify-center transition">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <div id="job-modal-content"></div>
        </div>
    </div>

    <!-- MODAL 2: BUAT LOWONGAN BARU -->
    <div id="new-job-modal" class="fixed inset-0 z-50 hidden bg-brand-navy/70 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
        <div class="bg-white rounded-3xl max-w-xl w-full p-6 sm:p-8 shadow-2xl border border-brand-pale relative my-8 page-section">
            <button onclick="closeModal('new-job-modal')" class="absolute top-5 right-5 w-9 h-9 rounded-full bg-brand-frost hover:bg-brand-ice text-brand-navy flex items-center justify-center transition">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <h2 class="font-display font-bold text-xl text-brand-navy mb-1">Posting Lowongan Magang Baru</h2>
            <p class="text-xs text-slate-500 mb-5">Data akan langsung tersimpan ke database.</p>
            
            <form method="POST" action="{{ route('company.internships.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1">Judul Posisi Magang</label>
                    <input name="title" type="text" required placeholder="Contoh: Laravel Backend Developer Intern" class="w-full px-4 py-2.5 rounded-xl bg-brand-frost border border-brand-pale text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">Kategori</label>
                        <select name="category" class="w-full px-3.5 py-2.5 rounded-xl bg-brand-frost border border-brand-pale text-sm">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">Sistem Kerja</label>
                        <select name="work_type" class="w-full px-3.5 py-2.5 rounded-xl bg-brand-frost border border-brand-pale text-sm">
                            <option value="Hybrid">Hybrid</option>
                            <option value="WFH">WFH (Remote)</option>
                            <option value="WFO">WFO (Kantor)</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">Lokasi Kota</label>
                        <input name="city" type="text" required value="Banda Aceh" class="w-full px-4 py-2.5 rounded-xl bg-brand-frost border border-brand-pale text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">Uang Saku / Bulan</label>
                        <input name="allowance" type="text" required value="Rp 2.500.000 / bln" class="w-full px-4 py-2.5 rounded-xl bg-brand-frost border border-brand-pale text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1">Keahlian Dibutuhkan (pisahkan koma)</label>
                    <input name="skills" type="text" required value="Laravel, MySQL, REST API, Git" class="w-full px-4 py-2.5 rounded-xl bg-brand-frost border border-brand-pale text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1">Deskripsi Pekerjaan</label>
                    <textarea name="description" rows="2" class="w-full px-4 py-2.5 rounded-xl bg-brand-frost border border-brand-pale text-sm"></textarea>
                </div>
                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" onclick="closeModal('new-job-modal')" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:bg-brand-frost">Batal</button>
                    <button type="submit" class="btn-shimmer px-6 py-2.5 rounded-xl bg-brand-primary hover:bg-brand-azure text-white text-sm font-semibold shadow-blue-glow">Publikasikan Lowongan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- AOS Script -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

    <!-- JAVASCRIPT -->
    <script>
        const internshipsJson = @json($internships);
        const isLoggedIn = @json(Auth::check());
        const loginUrl = @json(route('login'));
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Inisialisasi AOS Scroll Reveal
        AOS.init({
            once: true,
            offset: 60,
            duration: 650,
            easing: 'ease-out-cubic'
        });

        function navigateTo(pageId) {
            const target = document.getElementById(`page-${pageId}`);
            if (!target) return;

            document.querySelectorAll('.page-section').forEach(sec => sec.classList.add('hidden'));
            target.classList.remove('hidden');
            window.scrollTo({ top: 0, behavior: 'smooth' });

            target.querySelectorAll('.stagger-item').forEach((item, idx) => {
                item.style.animation = 'none';
                item.offsetHeight;
                item.style.animation = `staggerReveal 0.4s cubic-bezier(0.16, 1, 0.3, 1) ${idx * 60}ms both`;
            });

            document.querySelectorAll('.nav-link').forEach(link => {
                if (link.dataset.nav === pageId) {
                    link.classList.add('text-brand-primary', 'bg-brand-ice', 'font-semibold');
                    link.classList.remove('text-slate-600', 'font-medium');
                } else {
                    link.classList.remove('text-brand-primary', 'bg-brand-ice', 'font-semibold');
                    link.classList.add('text-slate-600', 'font-medium');
                }
            });
        }

        function toggleMobileMenu() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        }

        function searchFromHero() {
            const keyword = document.getElementById('hero-search-input').value;
            navigateTo('jobs');
            document.getElementById('filter-keyword').value = keyword;
            applyJobFilters();
        }

        function quickFilterTag(tag) {
            navigateTo('jobs');
            document.getElementById('filter-keyword').value = tag;
            applyJobFilters();
        }

        function quickFilterCategory(cat) {
            navigateTo('jobs');
            document.getElementById('filter-category').value = cat;
            applyJobFilters();
        }

        function applyJobFilters() {
            const keyword = document.getElementById('filter-keyword').value.toLowerCase();
            const city = document.getElementById('filter-city').value;
            const category = document.getElementById('filter-category').value;
            const workType = document.querySelector('input[name="work_type"]:checked').value;
            const paidOnly = document.getElementById('filter-paid').checked;

            let visibleCount = 0;
            document.querySelectorAll('.job-card').forEach(card => {
                const matchKeyword = !keyword || card.dataset.title.includes(keyword) || card.dataset.company.includes(keyword) || card.dataset.skills.includes(keyword);
                const matchCity = !city || card.dataset.city.toLowerCase() === city.toLowerCase();
                const matchCategory = !category || card.dataset.category === category;
                const matchWorkType = !workType || card.dataset.worktype === workType;
                const matchPaid = !paidOnly || card.dataset.paid === '1';

                if (matchKeyword && matchCity && matchCategory && matchWorkType && matchPaid) {
                    card.classList.remove('hidden');
                    card.style.animation = 'none';
                    card.offsetHeight;
                    card.style.animation = `staggerReveal 0.35s cubic-bezier(0.16, 1, 0.3, 1) ${visibleCount * 50}ms both`;
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                }
            });
            document.getElementById('jobs-count').textContent = visibleCount;
        }

        function resetJobFilters() {
            document.getElementById('filter-keyword').value = '';
            document.getElementById('filter-city').value = '';
            document.getElementById('filter-category').value = '';
            document.querySelector('input[name="work_type"][value=""]').checked = true;
            document.getElementById('filter-paid').checked = false;
            applyJobFilters();
        }

        function openJobDetailModal(jobId) {
            const job = internshipsJson.find(j => j.id === jobId);
            if (!job) return;

            const applySection = isLoggedIn ? `
                <form method="POST" action="/internships/${job.id}/apply" class="pt-4 border-t border-brand-pale space-y-3">
                    <input type="hidden" name="_token" value="${csrfToken}">
                    <h4 class="font-display font-bold text-sm text-brand-navy">Formulir Lamar Cepat</h4>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Surat Pengantar Singkat (Cover Letter)</label>
                        <textarea name="cover_letter" rows="3" required placeholder="Jelaskan secara singkat mengapa kamu cocok untuk posisi ini..." class="w-full px-3.5 py-2.5 rounded-xl bg-brand-frost border border-brand-pale text-xs"></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" onclick="closeModal('job-detail-modal')" class="px-5 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-brand-frost">Tutup</button>
                        <button type="submit" class="btn-shimmer px-6 py-2.5 rounded-xl bg-brand-primary hover:bg-brand-azure text-white text-xs font-semibold shadow-blue-glow">Kirim Lamaran Sekarang</button>
                    </div>
                </form>
            ` : `
                <div class="pt-4 border-t border-brand-pale flex flex-col sm:flex-row items-center justify-between gap-3 bg-brand-frost p-4 rounded-2xl">
                    <p class="text-xs text-slate-600">Silakan login sebagai Mahasiswa untuk melamar posisi ini.</p>
                    <a href="${loginUrl}" class="btn-shimmer px-5 py-2.5 rounded-xl bg-brand-primary hover:bg-brand-azure text-white text-xs font-semibold shadow-blue-glow whitespace-nowrap">Masuk untuk Lamar</a>
                </div>
            `;

            document.getElementById('job-modal-content').innerHTML = `
                <div class="space-y-5">
                    <div>
                        <span class="px-3 py-1 rounded-full bg-brand-ice text-brand-primary text-xs font-semibold">${job.category}</span>
                        <h2 class="font-display font-bold text-2xl text-brand-navy mt-2">${job.title}</h2>
                        <p class="text-sm font-semibold text-brand-azure">${job.company.name} • ${job.city} (${job.work_type})</p>
                    </div>
                    <div class="grid grid-cols-3 gap-3 p-4 rounded-2xl bg-brand-frost border border-brand-pale text-center">
                        <div><p class="text-[11px] text-slate-500">Uang Saku</p><p class="text-xs sm:text-sm font-bold text-brand-navy mt-0.5">${job.allowance}</p></div>
                        <div><p class="text-[11px] text-slate-500">Durasi</p><p class="text-xs sm:text-sm font-bold text-brand-navy mt-0.5">${job.duration}</p></div>
                        <div><p class="text-[11px] text-slate-500">Batas Lamar</p><p class="text-xs sm:text-sm font-bold text-brand-primary mt-0.5">${job.deadline}</p></div>
                    </div>
                    <div><h4 class="font-bold text-sm text-brand-navy mb-1">Deskripsi Pekerjaan</h4><p class="text-xs sm:text-sm text-slate-600 leading-relaxed">${job.description}</p></div>
                    <div><h4 class="font-bold text-sm text-brand-navy mb-1">Kualifikasi Kandidat</h4><p class="text-xs sm:text-sm text-slate-600 leading-relaxed">${job.requirements}</p></div>
                    ${applySection}
                </div>
            `;
            document.getElementById('job-detail-modal').classList.remove('hidden');
        }

        function switchCandidateTab(tabName) {
            ['applications', 'saved', 'profile'].forEach(t => {
                document.getElementById(`cand-tab-${t}`).classList.add('hidden');
                const btn = document.getElementById(`tab-btn-${t}`);
                btn.classList.remove('bg-brand-primary', 'text-white');
                btn.classList.add('bg-white', 'text-slate-600');
            });
            document.getElementById(`cand-tab-${tabName}`).classList.remove('hidden');
            const activeBtn = document.getElementById(`tab-btn-${tabName}`);
            activeBtn.classList.add('bg-brand-primary', 'text-white');
            activeBtn.classList.remove('bg-white', 'text-slate-600');
        }

        function openNewJobModal() { document.getElementById('new-job-modal').classList.remove('hidden'); }
        function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = `pointer-events-auto flex items-center gap-3 px-4 py-3 rounded-2xl bg-brand-navy border-brand-sky text-white text-xs sm:text-sm font-medium shadow-2xl border transition-all duration-300 page-section`;
            toast.innerHTML = `<i class="fa-solid fa-circle-check text-brand-sky text-base"></i><span>${message}</span>`;
            container.appendChild(toast);
            setTimeout(() => { toast.remove(); }, 3500);
        }

        // Efek Ketik Otomatis (Typewriter Placeholder) di Search Bar Hero
        function startTypewriterPlaceholder() {
            const input = document.getElementById('hero-search-input');
            if (!input) return;
            const phrases = [
                'Laravel Backend Developer...',
                'UI/UX Product Designer...',
                'Data Analyst & BI Intern...',
                'Digital Marketing Specialist...'
            ];
            let phraseIdx = 0;
            let charIdx = 0;
            let isDeleting = false;

            setInterval(() => {
                if (document.activeElement === input || input.value.length > 0) return;
                const current = phrases[phraseIdx];
                if (!isDeleting) {
                    charIdx++;
                    input.setAttribute('placeholder', current.substring(0, charIdx));
                    if (charIdx === current.length) isDeleting = true;
                } else {
                    charIdx--;
                    input.setAttribute('placeholder', current.substring(0, charIdx));
                    if (charIdx === 0) {
                        isDeleting = false;
                        phraseIdx = (phraseIdx + 1) % phrases.length;
                    }
                }
            }, 95);
        }

        // Animasi Angka Statistik Berhitung Naik
        function initStatsCounter() {
            const section = document.getElementById('stats-counter-section');
            if (!section) return;
            let started = false;

            const observer = new IntersectionObserver((entries) => {
                if (entries[0].isIntersecting && !started) {
                    started = true;
                    document.querySelectorAll('.counter-value').forEach(el => {
                        const target = parseInt(el.dataset.target, 10);
                        const duration = 1400;
                        const stepTime = 20;
                        const increment = Math.max(1, Math.ceil(target / (duration / stepTime)));
                        let current = 0;

                        const timer = setInterval(() => {
                            current += increment;
                            if (current >= target) {
                                el.textContent = target.toLocaleString('id-ID');
                                clearInterval(timer);
                            } else {
                                el.textContent = current.toLocaleString('id-ID');
                            }
                        }, stepTime);
                    });
                }
            }, { threshold: 0.3 });

            observer.observe(section);
        }

        document.addEventListener('DOMContentLoaded', () => {
            const urlParams = new URLSearchParams(window.location.search);
            const activeTab = urlParams.get('tab');
            if (activeTab) navigateTo(activeTab);

            startTypewriterPlaceholder();
            initStatsCounter();

            @if(session('success'))
                showToast(@json(session('success')), 'success');
            @endif
            @if(session('info'))
                showToast(@json(session('info')), 'info');
            @endif
        });
    </script>
</body>
</html>