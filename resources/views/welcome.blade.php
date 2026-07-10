<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EkoMaju - Bank Sampah & Edukasi Pengelolaan Sampah Desa Sumbersari Pebayuran</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Leaflet.js CSS (Interactive Map) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    
    <!-- Tailwind CSS & Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-slate-50 text-slate-800 dark:bg-slate-950 dark:text-slate-100 transition-colors duration-300 antialiased selection:bg-emerald-500 selection:text-white">

    <!-- Ambient Decorative Gradients -->
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-emerald-300/20 dark:bg-emerald-900/10 rounded-full filter blur-3xl pointer-events-none"></div>
    <div class="absolute top-1/3 right-1/4 w-96 h-96 bg-teal-300/10 dark:bg-teal-900/10 rounded-full filter blur-3xl pointer-events-none"></div>

    <!-- Header / Glassmorphic Navigation -->
    <header class="sticky top-0 z-50 bg-white/70 dark:bg-slate-950/70 backdrop-blur-md border-b border-slate-200/50 dark:border-slate-800/50 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20">
                <!-- Logo -->
                <a href="#beranda" class="flex items-center gap-3 group">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo Desa Sumbersari" class="w-9 h-9 sm:w-11 sm:h-11 object-contain transition-transform duration-300 group-hover:scale-105">
                    <div class="flex flex-col">
                        <span class="block text-[10px] sm:text-xs font-semibold text-slate-500 uppercase tracking-widest -mt-0.5">Sumbersari Pebayuran</span>
                    </div>
                </a>

                <!-- Desktop Navigation Links -->
                <nav class="hidden md:flex items-center gap-8">
                    <a href="#beranda" class="text-sm font-medium hover:text-emerald-500 transition-colors">Beranda</a>
                    <a href="#alur-setor" class="text-sm font-medium hover:text-emerald-500 transition-colors">Alur Setor</a>
                    <a href="#panduan-pemilahan" class="text-sm font-medium hover:text-emerald-500 transition-colors">Panduan Pemilahan</a>
                    <a href="#kalkulator-sampah" class="text-sm font-medium hover:text-emerald-500 transition-colors">Kalkulator</a>
                    <a href="#jadwal-lokasi" class="text-sm font-medium hover:text-emerald-500 transition-colors">Jadwal & Peta</a>
                    <a href="#faq" class="text-sm font-medium hover:text-emerald-500 transition-colors">FAQ</a>
                </nav>

                <!-- Actions (Theme Toggle & CTA) -->
                <div class="flex items-center gap-3 sm:gap-4">
                    <!-- Theme Toggle Button -->
                    <button id="theme-toggle" class="p-2.5 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 rounded-xl transition-all cursor-pointer" aria-label="Toggle Dark Mode">
                        <i data-lucide="moon" class="w-5 h-5 hidden dark:block"></i>
                        <i data-lucide="sun" class="w-5 h-5 block dark:hidden"></i>
                    </button>

                    <!-- Primary CTA -->
                    <a href="#alur-setor" class="hidden sm:inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm rounded-xl shadow-lg shadow-emerald-600/20 hover:shadow-emerald-600/30 hover:scale-[1.02] active:scale-[0.98] transition-all cursor-pointer">
                        <i data-lucide="arrow-right-left" class="w-4 h-4"></i>
                        Mulai Menyetor
                    </a>

                    <!-- Mobile Menu Button -->
                    <button id="mobile-menu-button" class="md:hidden p-2.5 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl cursor-pointer" aria-label="Open Menu">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Menu (Overlay Drawer) -->
        <div id="mobile-menu" class="hidden md:hidden border-t border-slate-200/50 dark:border-slate-800/50 bg-white/95 dark:bg-slate-950/95 backdrop-blur-md py-4 px-6 space-y-3 shadow-inner">
            <a href="#beranda" class="mobile-nav-link block py-2 text-base font-medium hover:text-emerald-500">Beranda</a>
            <a href="#alur-setor" class="mobile-nav-link block py-2 text-base font-medium hover:text-emerald-500">Alur Setor</a>
            <a href="#panduan-pemilahan" class="mobile-nav-link block py-2 text-base font-medium hover:text-emerald-500">Panduan Pemilahan</a>
            <a href="#kalkulator-sampah" class="mobile-nav-link block py-2 text-base font-medium hover:text-emerald-500">Kalkulator</a>
            <a href="#jadwal-lokasi" class="mobile-nav-link block py-2 text-base font-medium hover:text-emerald-500">Jadwal & Peta</a>
            <a href="#faq" class="mobile-nav-link block py-2 text-base font-medium hover:text-emerald-500">FAQ</a>
            <a href="#alur-setor" class="mobile-nav-link flex items-center justify-center gap-2 w-full py-3 mt-4 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm rounded-xl">
                <i data-lucide="arrow-right-left" class="w-4 h-4"></i>
                Mulai Menyetor
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        <!-- Hero Section -->
        <section id="beranda" class="relative pt-12 pb-20 sm:pb-24 lg:pt-20 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
                    
                    <!-- Left: Hero Copy and CTAs -->
                    <div class="lg:col-span-7 space-y-6 sm:space-y-8 text-center lg:text-left z-10">
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-emerald-100/80 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-300 text-xs sm:text-sm font-semibold rounded-full border border-emerald-200/50 dark:border-emerald-800/30">
                            <span class="flex h-2 w-2 relative">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                            </span>
                            Program KKN - Pemberdayaan Lingkungan
                        </div>
                        
                        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight">
                            Desa Bersih,<br>
                            <span class="bg-gradient-to-r from-emerald-600 via-teal-500 to-emerald-400 bg-clip-text text-transparent">Warga Sehat,</span><br>
                            Tabungan Kuat!
                        </h1>
                        
                        <p class="max-w-xl mx-auto lg:mx-0 text-base sm:text-lg text-slate-600 dark:text-slate-300 leading-relaxed">
                            Mulai pilah sampah anorganikmu dari rumah dan setorkan ke Bank Sampah Desa Sumbersari Pebayuran. Ciptakan desa asri bebas sampah sekaligus tambahkan pundi-pundi tabungan keluarga Anda.
                        </p>
                        
                        <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                            <a href="#alur-setor" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-2xl shadow-xl shadow-emerald-600/25 hover:shadow-emerald-600/35 hover:scale-[1.03] active:scale-[0.97] transition-all cursor-pointer">
                                <i data-lucide="help-circle" class="w-5 h-5"></i>
                                Cara Mulai Menyetor
                            </a>
                            <a href="#kalkulator-sampah" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-4 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 font-bold rounded-2xl border border-slate-200 dark:border-slate-700 hover:scale-[1.03] active:scale-[0.97] transition-all cursor-pointer">
                                <i data-lucide="calculator" class="w-5 h-5"></i>
                                Hitung Estimasi Tabungan
                            </a>
                        </div>
                    </div>
                    
                    <!-- Right: Interactive Metrics & Achievements -->
                    <div class="lg:col-span-5 relative flex flex-col items-center justify-center">
                        <div class="w-full max-w-md p-6 sm:p-8 rounded-3xl glass-panel shadow-2xl relative overflow-hidden animate-float">
                            <!-- Background accent -->
                            <div class="absolute -top-12 -right-12 w-32 h-32 bg-emerald-500/10 rounded-full filter blur-xl"></div>
                            
                            <h3 class="text-lg font-bold mb-6 flex items-center gap-2 text-slate-700 dark:text-slate-200">
                                <i data-lucide="bar-chart-3" class="w-5 h-5 text-emerald-600"></i>
                                Pencapaian Bank Sampah Desa
                            </h3>
                            
                            <!-- Stats List -->
                            <div class="space-y-6 relative z-10">
                                <!-- Stat Item 1 -->
                                <div class="flex items-center gap-4 p-4 bg-white/50 dark:bg-slate-900/50 rounded-2xl border border-slate-200/50 dark:border-slate-800/50 hover:bg-white/80 dark:hover:bg-slate-900/80 transition-all">
                                    <div class="p-3 bg-emerald-100 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 rounded-xl">
                                        <i data-lucide="trash-2" class="w-6 h-6"></i>
                                    </div>
                                    <div>
                                        <span class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Total Sampah Terkelola</span>
                                        <span class="text-2xl font-extrabold text-slate-800 dark:text-white">
                                            <span class="stat-counter" data-target="12450">0</span> kg
                                        </span>
                                    </div>
                                </div>

                                <!-- Stat Item 2 -->
                                <div class="flex items-center gap-4 p-4 bg-white/50 dark:bg-slate-900/50 rounded-2xl border border-slate-200/50 dark:border-slate-800/50 hover:bg-white/80 dark:hover:bg-slate-900/80 transition-all">
                                    <div class="p-3 bg-teal-100 dark:bg-teal-950/60 text-teal-600 dark:text-teal-400 rounded-xl">
                                        <i data-lucide="users" class="w-6 h-6"></i>
                                    </div>
                                    <div>
                                        <span class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Nasabah Aktif</span>
                                        <span class="text-2xl font-extrabold text-slate-800 dark:text-white">
                                            <span class="stat-counter" data-target="342">0</span> Warga
                                        </span>
                                    </div>
                                </div>

                                <!-- Stat Item 3 -->
                                <div class="flex items-center gap-4 p-4 bg-white/50 dark:bg-slate-900/50 rounded-2xl border border-slate-200/50 dark:border-slate-800/50 hover:bg-white/80 dark:hover:bg-slate-900/80 transition-all">
                                    <div class="p-3 bg-amber-100 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 rounded-xl">
                                        <i data-lucide="wallet" class="w-6 h-6"></i>
                                    </div>
                                    <div>
                                        <span class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Total Tabungan Cair</span>
                                        <span class="text-2xl font-extrabold text-slate-800 dark:text-white">
                                            Rp <span class="stat-counter" data-target="24500000" data-format="currency">0</span>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Interactive Recent Activity Tick -->
                            <div class="mt-6 pt-4 border-t border-slate-200/50 dark:border-slate-800/50 text-xs text-slate-500 dark:text-slate-400 flex items-center justify-between">
                                <span class="flex items-center gap-1.5">
                                    <span class="flex h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                    Setoran terakhir: <strong>Ibu Ani (RT 03)</strong>
                                </span>
                                <span>10 Menit yang lalu</span>
                            </div>
                        </div>

                        <!-- Floating Micro-Badge -->
                        <div class="absolute -bottom-6 -left-4 sm:-left-8 bg-white dark:bg-slate-900 px-4 py-3 rounded-2xl shadow-xl border border-slate-200/50 dark:border-slate-800/50 flex items-center gap-3 max-w-[190px] animate-float-delayed">
                            <div class="p-2 bg-emerald-500 text-white rounded-lg">
                                <i data-lucide="shield-check" class="w-4 h-4"></i>
                            </div>
                            <span class="text-[11px] font-bold leading-tight text-slate-700 dark:text-slate-200">Mitra Resmi BUMDES Sumbersari</span>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Timeline: Alur Setor -->
        <section id="alur-setor" class="py-20 bg-slate-100/50 dark:bg-slate-900/20 border-y border-slate-200/40 dark:border-slate-800/40 transition-colors">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Section Header -->
                <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
                    <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Cara Mulai Menyetor Sampah</h2>
                    <p class="text-slate-600 dark:text-slate-400 text-base sm:text-lg">
                        Tidak perlu bingung, ikuti 4 langkah sederhana ini untuk menyumbang kebersihan desa dan mengisi saldo tabunganmu.
                    </p>
                </div>

                <!-- Steps Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <!-- Step 1 -->
                    <div class="bg-white dark:bg-slate-900 p-6 sm:p-7 rounded-3xl shadow-lg border border-slate-200/50 dark:border-slate-800/50 hover:shadow-xl hover:-translate-y-1 transition-all group flex flex-col justify-between">
                        <div>
                            <!-- Illustration Container -->
                            <div class="relative rounded-2xl overflow-hidden mb-6 aspect-[4/3] bg-slate-50 dark:bg-slate-950/50 border border-slate-100 dark:border-slate-800/50 flex items-center justify-center p-3">
                                <img src="{{ asset('images/step_sorting.png') }}" alt="Ilustrasi Pilah Sampah" class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-105">
                            </div>
                            
                            <!-- Number & Title -->
                            <div class="flex items-center gap-3 mb-3">
                                <span class="w-8 h-8 flex items-center justify-center bg-emerald-100 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 text-sm font-extrabold rounded-xl shrink-0">
                                    1
                                </span>
                                <h4 class="text-lg font-bold flex items-center gap-1.5 text-slate-800 dark:text-slate-200">
                                    Pilah Sampah
                                </h4>
                            </div>
                            <p class="text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                                Pisahkan sampah dari rumah menjadi kategori organik (sisa makanan, daun) dan anorganik (plastik, kertas, kaleng logam).
                            </p>
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="bg-white dark:bg-slate-900 p-6 sm:p-7 rounded-3xl shadow-lg border border-slate-200/50 dark:border-slate-800/50 hover:shadow-xl hover:-translate-y-1 transition-all group flex flex-col justify-between">
                        <div>
                            <!-- Illustration Container -->
                            <div class="relative rounded-2xl overflow-hidden mb-6 aspect-[4/3] bg-slate-50 dark:bg-slate-950/50 border border-slate-100 dark:border-slate-800/50 flex items-center justify-center p-3">
                                <img src="{{ asset('images/step_cleaning.png') }}" alt="Ilustrasi Cuci & Keringkan" class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-105">
                            </div>
                            
                            <!-- Number & Title -->
                            <div class="flex items-center gap-3 mb-3">
                                <span class="w-8 h-8 flex items-center justify-center bg-emerald-100 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 text-sm font-extrabold rounded-xl shrink-0">
                                    2
                                </span>
                                <h4 class="text-lg font-bold flex items-center gap-1.5 text-slate-800 dark:text-slate-200">
                                    Cuci & Keringkan
                                </h4>
                            </div>
                            <p class="text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                                Bilas sampah plastik/kaca dari sisa makanan atau cairan, lalu tiriskan. Sampah bersih memiliki nilai jual 2x lebih tinggi!
                            </p>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="bg-white dark:bg-slate-900 p-6 sm:p-7 rounded-3xl shadow-lg border border-slate-200/50 dark:border-slate-800/50 hover:shadow-xl hover:-translate-y-1 transition-all group flex flex-col justify-between">
                        <div>
                            <!-- Illustration Container -->
                            <div class="relative rounded-2xl overflow-hidden mb-6 aspect-[4/3] bg-slate-50 dark:bg-slate-950/50 border border-slate-100 dark:border-slate-800/50 flex items-center justify-center p-3">
                                <img src="{{ asset('images/step_shipping.png') }}" alt="Ilustrasi Setor Ke Petugas" class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-105">
                            </div>
                            
                            <!-- Number & Title -->
                            <div class="flex items-center gap-3 mb-3">
                                <span class="w-8 h-8 flex items-center justify-center bg-emerald-100 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 text-sm font-extrabold rounded-xl shrink-0">
                                    3
                                </span>
                                <h4 class="text-lg font-bold flex items-center gap-1.5 text-slate-800 dark:text-slate-200">
                                    Setor Ke Petugas
                                </h4>
                            </div>
                            <p class="text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                                Bawa sampah ke lokasi Bank Sampah Desa saat jam operasional, atau letakkan di depan rumah saat jadwal jemput RT Anda.
                            </p>
                        </div>
                    </div>

                    <!-- Step 4 -->
                    <div class="bg-white dark:bg-slate-900 p-6 sm:p-7 rounded-3xl shadow-lg border border-slate-200/50 dark:border-slate-800/50 hover:shadow-xl hover:-translate-y-1 transition-all group flex flex-col justify-between">
                        <div>
                            <!-- Illustration Container -->
                            <div class="relative rounded-2xl overflow-hidden mb-6 aspect-[4/3] bg-slate-50 dark:bg-slate-950/50 border border-slate-100 dark:border-slate-800/50 flex items-center justify-center p-3">
                                <img src="{{ asset('images/step_saving.png') }}" alt="Ilustrasi Timbang & Nabung" class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-105">
                            </div>
                            
                            <!-- Number & Title -->
                            <div class="flex items-center gap-3 mb-3">
                                <span class="w-8 h-8 flex items-center justify-center bg-emerald-100 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 text-sm font-extrabold rounded-xl shrink-0">
                                    4
                                </span>
                                <h4 class="text-lg font-bold flex items-center gap-1.5 text-slate-800 dark:text-slate-200">
                                    Timbang & Nabung
                                </h4>
                            </div>
                            <p class="text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                                Sampah ditimbang oleh petugas, lalu nilai rupiah dicatat langsung di buku rekening tabungan sampah Anda yang bisa dicairkan.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Call to Action Subtext -->
                <div class="mt-12 text-center">
                    <p class="text-sm text-slate-500 dark:text-slate-400 flex items-center justify-center gap-2">
                        <i data-lucide="info" class="w-4 h-4 text-emerald-600"></i>
                        Butuh buku rekening baru? Hubungi petugas BUMDES Sumbersari Pebayuran di Kantor Balai Desa secara gratis.
                    </p>
                </div>
            </div>
        </section>

        <!-- Panduan Pemilahan & Edukasi -->
        <section id="panduan-pemilahan" class="py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Section Header -->
                <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
                    <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Panduan Pemilahan Sampah</h2>
                    <p class="text-slate-600 dark:text-slate-400 text-base sm:text-lg">
                        Gunakan tab di bawah ini untuk melihat contoh sampah yang dapat dipilah dan tips pengelolaannya.
                    </p>
                </div>

                <!-- Interactive Tabs Container -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    
                    <!-- Tabs Navigation Selector -->
                    <div class="lg:col-span-4 flex flex-row lg:flex-col gap-2 overflow-x-auto pb-4 lg:pb-0 scrollbar-none snap-x">
                        <button onclick="switchTab('organik')" id="btn-organik" class="tab-btn w-full text-left px-5 py-4 rounded-2xl flex items-center gap-3 border transition-all cursor-pointer snap-center shrink-0 lg:shrink-1 tab-active border-emerald-600/20 bg-emerald-500/10 text-emerald-700 dark:text-emerald-300">
                            <span class="p-2 bg-emerald-500 text-white rounded-xl"><i data-lucide="apple" class="w-5 h-5"></i></span>
                            <span class="font-bold text-sm">Sampah Organik</span>
                        </button>
                        <button onclick="switchTab('plastik')" id="btn-plastik" class="tab-btn w-full text-left px-5 py-4 rounded-2xl flex items-center gap-3 border transition-all cursor-pointer snap-center shrink-0 lg:shrink-1 border-slate-200/50 dark:border-slate-800/50 bg-white dark:bg-slate-900 hover:bg-slate-50 dark:hover:bg-slate-850">
                            <span class="p-2 bg-blue-500 text-white rounded-xl"><i data-lucide="package" class="w-5 h-5"></i></span>
                            <span class="font-bold text-sm">Sampah Plastik (Anorganik)</span>
                        </button>
                        <button onclick="switchTab('kertas')" id="btn-kertas" class="tab-btn w-full text-left px-5 py-4 rounded-2xl flex items-center gap-3 border transition-all cursor-pointer snap-center shrink-0 lg:shrink-1 border-slate-200/50 dark:border-slate-800/50 bg-white dark:bg-slate-900 hover:bg-slate-50 dark:hover:bg-slate-850">
                            <span class="p-2 bg-amber-500 text-white rounded-xl"><i data-lucide="file-text" class="w-5 h-5"></i></span>
                            <span class="font-bold text-sm">Sampah Kertas</span>
                        </button>
                        <button onclick="switchTab('logam')" id="btn-logam" class="tab-btn w-full text-left px-5 py-4 rounded-2xl flex items-center gap-3 border transition-all cursor-pointer snap-center shrink-0 lg:shrink-1 border-slate-200/50 dark:border-slate-800/50 bg-white dark:bg-slate-900 hover:bg-slate-50 dark:hover:bg-slate-850">
                            <span class="p-2 bg-red-500 text-white rounded-xl"><i data-lucide="wrench" class="w-5 h-5"></i></span>
                            <span class="font-bold text-sm">Sampah Logam & Kaca</span>
                        </button>
                    </div>

                    <!-- Tabs Content Panels -->
                    <div class="lg:col-span-8 bg-white dark:bg-slate-900 rounded-3xl shadow-xl border border-slate-200/50 dark:border-slate-800/50 p-6 sm:p-8">
                        
                        <!-- Panel: Organik -->
                        <div id="tab-organik" class="tab-panel space-y-6">
                            <div class="flex items-center gap-3 pb-4 border-b border-slate-100 dark:border-slate-800">
                                <span class="p-3 bg-emerald-100 dark:bg-emerald-950 text-emerald-600 dark:text-emerald-400 rounded-2xl"><i data-lucide="apple" class="w-6 h-6"></i></span>
                                <div>
                                    <h3 class="text-xl font-bold">Sampah Organik</h3>
                                    <p class="text-xs text-slate-500">Sampah basah mudah terurai secara alami</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                                <div class="lg:col-span-7 space-y-6">
                                    <div>
                                        <h5 class="text-sm font-extrabold text-emerald-600 dark:text-emerald-400 uppercase tracking-wider mb-3">Contoh yang Diterima:</h5>
                                        <ul class="space-y-2.5">
                                            <li class="flex items-start gap-2 text-sm"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5"></i> Sisa sayuran dan buah-buahan</li>
                                            <li class="flex items-start gap-2 text-sm"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5"></i> Dedaunan kering dan rumput</li>
                                            <li class="flex items-start gap-2 text-sm"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5"></i> Sisa nasi, roti, dan ampas kopi</li>
                                            <li class="flex items-start gap-2 text-sm"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5"></i> Cangkang telur</li>
                                        </ul>
                                    </div>
                                    <div>
                                        <h5 class="text-sm font-extrabold text-emerald-600 dark:text-emerald-400 uppercase tracking-wider mb-3">Cara Mengolah (Edukasi):</h5>
                                        <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                                            Sampah organik sebaiknya <strong>tidak disetor ke Bank Sampah</strong>, melainkan diolah langsung di rumah menjadi <strong>Kompos Cair/Padat</strong> menggunakan lubang biopori atau wadah komposter. Petugas desa menyediakan bibit cairan EM4 gratis untuk mempercepat pengomposan.
                                        </p>
                                    </div>
                                </div>
                                <div class="lg:col-span-5">
                                    <div class="relative rounded-2xl overflow-hidden shadow-lg border border-slate-200/50 dark:border-slate-800/50 aspect-video lg:aspect-square bg-slate-100 dark:bg-slate-800">
                                        <img src="/images/waste_organic.png" alt="Sampah Organik" class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
                                        <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-black/60 to-transparent p-4 text-white">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-300">Contoh Visual</span>
                                            <h4 class="text-xs font-bold">Bahan Sampah Organik</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Panel: Plastik -->
                        <div id="tab-plastik" class="tab-panel hidden space-y-6">
                            <div class="flex items-center gap-3 pb-4 border-b border-slate-100 dark:border-slate-800">
                                <span class="p-3 bg-blue-100 dark:bg-blue-950 text-blue-600 dark:text-blue-400 rounded-2xl"><i data-lucide="package" class="w-6 h-6"></i></span>
                                <div>
                                    <h3 class="text-xl font-bold">Sampah Plastik</h3>
                                    <p class="text-xs text-slate-500">Sampah anorganik bernilai ekonomis tinggi</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                                <div class="lg:col-span-7 space-y-6">
                                    <div>
                                        <h5 class="text-sm font-extrabold text-blue-600 dark:text-blue-400 uppercase tracking-wider mb-3">Contoh yang Diterima:</h5>
                                        <ul class="space-y-2.5">
                                            <li class="flex items-start gap-2 text-sm"><i data-lucide="check-circle-2" class="w-4 h-4 text-blue-500 shrink-0 mt-0.5"></i> Botol minuman plastik bening (PET)</li>
                                            <li class="flex items-start gap-2 text-sm"><i data-lucide="check-circle-2" class="w-4 h-4 text-blue-500 shrink-0 mt-0.5"></i> Gelas plastik air mineral (PP)</li>
                                            <li class="flex items-start gap-2 text-sm"><i data-lucide="check-circle-2" class="w-4 h-4 text-blue-500 shrink-0 mt-0.5"></i> Wadah sampo, detergen, jerigen (HDPE)</li>
                                            <li class="flex items-start gap-2 text-sm"><i data-lucide="check-circle-2" class="w-4 h-4 text-blue-500 shrink-0 mt-0.5"></i> Baskom/ember plastik pecah</li>
                                        </ul>
                                    </div>
                                    <div>
                                        <h5 class="text-sm font-extrabold text-blue-600 dark:text-blue-400 uppercase tracking-wider mb-3">Tips "Cuci-Keringkan":</h5>
                                        <div class="p-4 bg-blue-50 dark:bg-blue-950/40 border border-blue-100 dark:border-blue-800 rounded-2xl space-y-2 text-sm">
                                            <span class="font-bold flex items-center gap-1.5 text-blue-700 dark:text-blue-300">
                                                <i data-lucide="lightbulb" class="w-4 h-4"></i>
                                                Nilai Jual Lebih Tinggi!
                                            </span>
                                            <p class="text-slate-600 dark:text-slate-350 leading-relaxed text-xs">
                                                Bilas botol dari sisa sirup, susu, atau minyak. Remas botol hingga kempes agar hemat ruang. Botol yang bersih dan kempes akan dinilai maksimal oleh petugas kami.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="lg:col-span-5">
                                    <div class="relative rounded-2xl overflow-hidden shadow-lg border border-slate-200/50 dark:border-slate-800/50 aspect-video lg:aspect-square bg-slate-100 dark:bg-slate-800">
                                        <img src="/images/waste_plastic.png" alt="Sampah Plastik" class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
                                        <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-black/60 to-transparent p-4 text-white">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-blue-300">Contoh Visual</span>
                                            <h4 class="text-xs font-bold">Botol & Wadah Plastik</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Panel: Kertas -->
                        <div id="tab-kertas" class="tab-panel hidden space-y-6">
                            <div class="flex items-center gap-3 pb-4 border-b border-slate-100 dark:border-slate-800">
                                <span class="p-3 bg-amber-100 dark:bg-amber-950 text-amber-600 dark:text-amber-400 rounded-2xl"><i data-lucide="file-text" class="w-6 h-6"></i></span>
                                <div>
                                    <h3 class="text-xl font-bold">Sampah Kertas</h3>
                                    <p class="text-xs text-slate-500">Koran, kardus tebal, dan kertas bekas kantor</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                                <div class="lg:col-span-7 space-y-6">
                                    <div>
                                        <h5 class="text-sm font-extrabold text-amber-600 dark:text-amber-400 uppercase tracking-wider mb-3">Contoh yang Diterima:</h5>
                                        <ul class="space-y-2.5">
                                            <li class="flex items-start gap-2 text-sm"><i data-lucide="check-circle-2" class="w-4 h-4 text-amber-500 shrink-0 mt-0.5"></i> Kardus bekas kemasan mie/elektronik</li>
                                            <li class="flex items-start gap-2 text-sm"><i data-lucide="check-circle-2" class="w-4 h-4 text-amber-500 shrink-0 mt-0.5"></i> Koran, majalah, dan katalog kertas</li>
                                            <li class="flex items-start gap-2 text-sm"><i data-lucide="check-circle-2" class="w-4 h-4 text-amber-500 shrink-0 mt-0.5"></i> Kertas HVS bekas print / buku sekolah</li>
                                            <li class="flex items-start gap-2 text-sm"><i data-lucide="check-circle-2" class="w-4 h-4 text-amber-500 shrink-0 mt-0.5"></i> Kantong kertas belanja (paperbag)</li>
                                        </ul>
                                    </div>
                                    <div>
                                        <h5 class="text-sm font-extrabold text-amber-600 dark:text-amber-400 uppercase tracking-wider mb-3">Tips Persiapan:</h5>
                                        <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                                            Lepaskan selotip plastik dari kardus. Lipat kardus hingga rata, lalu ikat menggunakan tali rafia agar rapi saat ditimbang. <strong>Pastikan kertas tidak basah</strong>, karena kertas basah dapat berjamur, merusak kualitas bubur kertas daur ulang, dan mengurangi berat harga timbangan.
                                        </p>
                                    </div>
                                </div>
                                <div class="lg:col-span-5">
                                    <div class="relative rounded-2xl overflow-hidden shadow-lg border border-slate-200/50 dark:border-slate-800/50 aspect-video lg:aspect-square bg-slate-100 dark:bg-slate-800">
                                        <img src="/images/waste_paper.png" alt="Sampah Kertas" class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
                                        <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-black/60 to-transparent p-4 text-white">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-amber-300">Contoh Visual</span>
                                            <h4 class="text-xs font-bold">Kardus & Kertas Daur Ulang</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Panel: Logam & Kaca -->
                        <div id="tab-logam" class="tab-panel hidden space-y-6">
                            <div class="flex items-center gap-3 pb-4 border-b border-slate-100 dark:border-slate-800">
                                <span class="p-3 bg-red-100 dark:bg-red-950 text-red-600 dark:text-red-400 rounded-2xl"><i data-lucide="wrench" class="w-6 h-6"></i></span>
                                <div>
                                    <h3 class="text-xl font-bold">Sampah Logam & Kaca</h3>
                                    <p class="text-xs text-slate-500">Bahan keras dengan ketahanan daur ulang tiada batas</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                                <div class="lg:col-span-7 space-y-6">
                                    <div>
                                        <h5 class="text-sm font-extrabold text-red-600 dark:text-red-400 uppercase tracking-wider mb-3">Contoh yang Diterima:</h5>
                                        <ul class="space-y-2.5">
                                            <li class="flex items-start gap-2 text-sm"><i data-lucide="check-circle-2" class="w-4 h-4 text-red-500 shrink-0 mt-0.5"></i> Kaleng susu, soda, sarden (Aluminium)</li>
                                            <li class="flex items-start gap-2 text-sm"><i data-lucide="check-circle-2" class="w-4 h-4 text-red-500 shrink-0 mt-0.5"></i> Besi tua, kawat, paku bekas</li>
                                            <li class="flex items-start gap-2 text-sm"><i data-lucide="check-circle-2" class="w-4 h-4 text-red-500 shrink-0 mt-0.5"></i> Botol kaca bekas sirup/kecap (Utuh)</li>
                                            <li class="flex items-start gap-2 text-sm"><i data-lucide="check-circle-2" class="w-4 h-4 text-red-500 shrink-0 mt-0.5"></i> Gelas beling utuh</li>
                                        </ul>
                                    </div>
                                    <div>
                                        <h5 class="text-sm font-extrabold text-red-600 dark:text-red-400 uppercase tracking-wider mb-3">Perhatian Keselamatan:</h5>
                                        <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                                            Bilas kaleng dari sisa cairan manis untuk mencegah lalat dan bau. Demi keselamatan petugas pengelola sampah desa, <strong>kami tidak menerima pecahan kaca berserakan</strong>. Botol kaca harus disetorkan dalam keadaan utuh.
                                        </p>
                                    </div>
                                </div>
                                <div class="lg:col-span-5">
                                    <div class="relative rounded-2xl overflow-hidden shadow-lg border border-slate-200/50 dark:border-slate-800/50 aspect-video lg:aspect-square bg-slate-100 dark:bg-slate-800">
                                        <img src="/images/waste_metal_glass.png" alt="Sampah Logam & Kaca" class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
                                        <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-black/60 to-transparent p-4 text-white">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-red-300">Contoh Visual</span>
                                            <h4 class="text-xs font-bold">Kaleng & Botol Kaca</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Campaign: Cuci-Keringkan Comparison Card -->
                <div class="mt-16 bg-gradient-to-br from-emerald-600 to-teal-700 rounded-3xl text-white p-6 sm:p-10 shadow-xl relative overflow-hidden">
                    <div class="absolute -right-24 -bottom-24 w-80 h-80 bg-teal-500/20 rounded-full filter blur-3xl pointer-events-none"></div>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
                        <div class="lg:col-span-8 space-y-4">
                            <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/10 rounded-full text-xs font-semibold uppercase tracking-wider">
                                Gerakan Cuci-Keringkan
                            </div>
                            <h3 class="text-2xl sm:text-3xl font-extrabold">Mengapa Harus Dicuci dan Dikeringkan?</h3>
                            <p class="text-sm sm:text-base text-emerald-50/90 leading-relaxed">
                                Sampah anorganik (botol plastik, gelas cup, kaleng) yang disetor dalam keadaan kotor dan basah akan membusuk di gudang penyimpanan. Hal ini menimbulkan bau menyengat, lalat, dan dapat menurunkan nilai jual sampah hingga 50% bahkan ditolak oleh pabrik daur ulang. Dengan mencuci dan mengeringkan sampah, Anda membantu meringankan kerja petugas dan mendapatkan harga tabungan tertinggi.
                            </p>
                        </div>
                        <div class="lg:col-span-4 flex flex-col sm:flex-row gap-4 justify-center">
                            <div class="flex items-center gap-3 bg-white/10 backdrop-blur px-5 py-4 rounded-2xl border border-white/10">
                                <i data-lucide="droplet-off" class="w-8 h-8 text-emerald-300"></i>
                                <div>
                                    <span class="block text-xs text-emerald-200">Kondisi Sampah</span>
                                    <span class="text-sm font-bold">100% Bebas Bau</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 bg-white/10 backdrop-blur px-5 py-4 rounded-2xl border border-white/10">
                                <i data-lucide="trending-up" class="w-8 h-8 text-emerald-300"></i>
                                <div>
                                    <span class="block text-xs text-emerald-200">Potensi Nilai Jual</span>
                                    <span class="text-sm font-bold">Meningkat 2 Kali Lipat</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Info: Ditolak / Tidak Diterima -->
                <div class="mt-16 border border-rose-200/50 dark:border-rose-950/30 bg-rose-50/50 dark:bg-rose-950/10 rounded-3xl p-6 sm:p-8 space-y-6">
                    <div class="flex items-center gap-3 text-rose-600 dark:text-rose-400">
                        <i data-lucide="alert-triangle" class="w-6 h-6 shrink-0"></i>
                        <h4 class="text-lg font-bold">Jenis Sampah yang TIDAK Diterima</h4>
                    </div>
                    <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                        Demi keselamatan kesehatan petugas bank sampah dan kelancaran proses daur ulang industri, kami berhak menolak beberapa kategori sampah berikut:
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="bg-white dark:bg-slate-900/50 p-4 rounded-2xl border border-slate-200/40 dark:border-slate-800/40">
                            <span class="block text-xs font-bold text-rose-600 dark:text-rose-400 mb-1">Sampah B3 & Medis</span>
                            <span class="text-xs text-slate-500 dark:text-slate-400">Baterai bekas, lampu TL, jarum suntik, obat kadaluarsa, termometer merkuri.</span>
                        </div>
                        <div class="bg-white dark:bg-slate-900/50 p-4 rounded-2xl border border-slate-200/40 dark:border-slate-800/40">
                            <span class="block text-xs font-bold text-rose-600 dark:text-rose-400 mb-1">Popok & Pembalut</span>
                            <span class="text-xs text-slate-500 dark:text-slate-400">Popok bayi sekali pakai, pembalut wanita bekas (mengandung gel penyerap air).</span>
                        </div>
                        <div class="bg-white dark:bg-slate-900/50 p-4 rounded-2xl border border-slate-200/40 dark:border-slate-800/40">
                            <span class="block text-xs font-bold text-rose-600 dark:text-rose-400 mb-1">Plastik Terkontaminasi</span>
                            <span class="text-xs text-slate-500 dark:text-slate-400">Plastik pembungkus minyak goreng curah yang masih basah, bekas bungkus aspal.</span>
                        </div>
                        <div class="bg-white dark:bg-slate-900/50 p-4 rounded-2xl border border-slate-200/40 dark:border-slate-800/40">
                            <span class="block text-xs font-bold text-rose-600 dark:text-rose-400 mb-1">Pecahan Beling</span>
                            <span class="text-xs text-slate-500 dark:text-slate-400">Pecahan kaca piring/gelas berserakan (karena risiko melukai petugas saat pemilahan).</span>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- Kalkulator Estimasi Tabungan -->
        <section id="kalkulator-sampah" class="py-20 bg-slate-100/50 dark:bg-slate-900/20 border-y border-slate-200/40 dark:border-slate-800/40 transition-colors">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                    
                    <!-- Left: Description and Rates -->
                    <div class="lg:col-span-5 space-y-6">
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-emerald-100/80 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-300 text-xs sm:text-sm font-semibold rounded-full border border-emerald-200/50 dark:border-emerald-800/30">
                            <i data-lucide="calculator" class="w-4 h-4"></i>
                            Kalkulator Simulasi Tabungan
                        </div>
                        <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Berapa Nilai Timbangan Sampah Anda?</h2>
                        <p class="text-slate-600 dark:text-slate-400 text-sm sm:text-base leading-relaxed">
                            Gunakan alat bantu simulasi ini untuk menghitung estimasi dana yang akan masuk ke buku rekening tabungan sampah Anda berdasarkan berat sampah yang Anda kumpulkan.
                        </p>
                        
                        <!-- Rates Cards -->
                        <div class="space-y-3">
                            <h5 class="text-xs font-extrabold text-slate-500 uppercase tracking-widest">Daftar Harga Beli Sampah Terpopuler:</h5>
                            <div class="grid grid-cols-2 gap-3">
                                <div class="bg-white dark:bg-slate-900 p-3.5 rounded-xl border border-slate-200/50 dark:border-slate-800/50 flex justify-between items-center text-xs">
                                    <span class="font-medium">Botol Plastik (PET)</span>
                                    <strong class="text-emerald-600">Rp 3.000/kg</strong>
                                </div>
                                <div class="bg-white dark:bg-slate-900 p-3.5 rounded-xl border border-slate-200/50 dark:border-slate-800/50 flex justify-between items-center text-xs">
                                    <span class="font-medium">Kardus / Kertas</span>
                                    <strong class="text-emerald-600">Rp 2.000/kg</strong>
                                </div>
                                <div class="bg-white dark:bg-slate-900 p-3.5 rounded-xl border border-slate-200/50 dark:border-slate-800/50 flex justify-between items-center text-xs">
                                    <span class="font-medium">Kaleng Kaleng</span>
                                    <strong class="text-emerald-600">Rp 8.000/kg</strong>
                                </div>
                                <div class="bg-white dark:bg-slate-900 p-3.5 rounded-xl border border-slate-200/50 dark:border-slate-800/50 flex justify-between items-center text-xs">
                                    <span class="font-medium">Botol Beling Utuh</span>
                                    <strong class="text-emerald-600">Rp 1.500/kg</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Calculator Interface -->
                    <div class="lg:col-span-7 bg-white dark:bg-slate-900 p-6 sm:p-8 rounded-3xl shadow-xl border border-slate-200/50 dark:border-slate-800/50 space-y-6">
                        <h4 class="text-lg font-bold text-slate-800 dark:text-white flex items-center gap-2">
                            <i data-lucide="sliders-horizontal" class="w-5 h-5 text-emerald-600"></i>
                            Input Berat Sampah Anda (Kilogram)
                        </h4>
                        
                        <!-- Inputs Grid -->
                        <div class="space-y-4">
                            <!-- Input 1 -->
                            <div class="space-y-1.5">
                                <div class="flex justify-between items-center text-sm">
                                    <label for="calc-plastic" class="font-semibold text-slate-700 dark:text-slate-300">Botol Plastik PET</label>
                                    <span class="text-xs text-slate-500 font-bold"><span id="val-plastic-lbl">0</span> kg (x Rp 3.000)</span>
                                </div>
                                <input type="range" id="calc-plastic" min="0" max="50" value="0" class="w-full h-2 bg-slate-200 dark:bg-slate-800 rounded-lg appearance-none cursor-pointer accent-emerald-600">
                            </div>
                            
                            <!-- Input 2 -->
                            <div class="space-y-1.5">
                                <div class="flex justify-between items-center text-sm">
                                    <label for="calc-paper" class="font-semibold text-slate-700 dark:text-slate-300">Kardus / Kertas Bekas</label>
                                    <span class="text-xs text-slate-500 font-bold"><span id="val-paper-lbl">0</span> kg (x Rp 2.000)</span>
                                </div>
                                <input type="range" id="calc-paper" min="0" max="50" value="0" class="w-full h-2 bg-slate-200 dark:bg-slate-800 rounded-lg appearance-none cursor-pointer accent-emerald-600">
                            </div>
                            
                            <!-- Input 3 -->
                            <div class="space-y-1.5">
                                <div class="flex justify-between items-center text-sm">
                                    <label for="calc-metal" class="font-semibold text-slate-700 dark:text-slate-300">Kaleng Aluminium & Besi</label>
                                    <span class="text-xs text-slate-500 font-bold"><span id="val-metal-lbl">0</span> kg (x Rp 8.000)</span>
                                </div>
                                <input type="range" id="calc-metal" min="0" max="50" value="0" class="w-full h-2 bg-slate-200 dark:bg-slate-800 rounded-lg appearance-none cursor-pointer accent-emerald-600">
                            </div>
                            
                            <!-- Input 4 -->
                            <div class="space-y-1.5">
                                <div class="flex justify-between items-center text-sm">
                                    <label for="calc-glass" class="font-semibold text-slate-700 dark:text-slate-300">Botol Kaca Utuh</label>
                                    <span class="text-xs text-slate-500 font-bold"><span id="val-glass-lbl">0</span> kg (x Rp 1.500)</span>
                                </div>
                                <input type="range" id="calc-glass" min="0" max="50" value="0" class="w-full h-2 bg-slate-200 dark:bg-slate-800 rounded-lg appearance-none cursor-pointer accent-emerald-600">
                            </div>
                        </div>

                        <!-- Results Container -->
                        <div class="p-6 bg-emerald-500/10 dark:bg-emerald-950/20 border border-emerald-500/20 rounded-2xl flex flex-col sm:flex-row justify-between items-center gap-4">
                            <div>
                                <span class="text-xs text-slate-500 dark:text-slate-400 uppercase tracking-widest font-semibold">Total Estimasi Pendapatan:</span>
                                <span class="block text-3xl font-extrabold text-emerald-600 dark:text-emerald-400">
                                    Rp <span id="calc-result-money">0</span>
                                </span>
                            </div>
                            
                            <!-- Ecological Impact Card -->
                            <div class="w-full sm:w-auto p-4 bg-white/80 dark:bg-slate-900 border border-emerald-500/10 dark:border-slate-800 rounded-xl text-center sm:text-left">
                                <span class="block text-[10px] font-bold text-emerald-600 dark:text-emerald-400 uppercase tracking-wider mb-1">Dampak Ekologis:</span>
                                <div class="flex items-center gap-2 justify-center sm:justify-start">
                                    <i data-lucide="co2" class="w-4 h-4 text-emerald-500"></i>
                                    <span class="text-xs text-slate-700 dark:text-slate-300 font-semibold">
                                        Mengurangi <span id="calc-result-co2" class="text-emerald-600 dark:text-emerald-400">0</span>g Emisi CO2
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </section>

        <!-- Jadwal & Lokasi -->
        <section id="jadwal-lokasi" class="py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Section Header -->
                <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
                    <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Jadwal & Lokasi Bank Sampah</h2>
                    <p class="text-slate-600 dark:text-slate-400 text-base sm:text-lg">
                        Lihat lokasi titik bank sampah pusat pada peta interaktif dan pilih RT/RW Anda untuk mengetahui jadwal penjemputan berkala.
                    </p>
                </div>

                <!-- Grid Map and Schedule Info -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
                    
                    <!-- Left: Interactive Leaflet Map -->
                    <div class="lg:col-span-7 flex flex-col">
                        <div class="bg-white dark:bg-slate-900 p-4 rounded-3xl shadow-xl border border-slate-200/50 dark:border-slate-800/50 flex-1 flex flex-col">
                            <h4 class="text-sm font-bold text-slate-700 dark:text-slate-200 mb-3 flex items-center gap-2">
                                <i data-lucide="map" class="w-4 h-4 text-emerald-600"></i>
                                Peta Operasional Bank Sampah Desa
                            </h4>
                            <div id="map" class="h-[350px] sm:h-[400px] w-full rounded-2xl z-10 border border-slate-200 dark:border-slate-800 shadow-inner"></div>
                            <div class="mt-3 flex gap-4 text-[10px] text-slate-500 font-medium justify-center sm:justify-start">
                                <span class="flex items-center gap-1"><i data-lucide="map-pin" class="w-3.5 h-3.5 text-emerald-600"></i> Bank Sampah Pusat</span>
                                <span class="flex items-center gap-1"><i data-lucide="map-pin" class="w-3.5 h-3.5 text-blue-500"></i> Titik Kumpul Sementara (TPS)</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Operating Info & RT Pick-up Checker -->
                    <div class="lg:col-span-5 flex flex-col gap-6">
                        <!-- Operational Info Card -->
                        <div class="bg-white dark:bg-slate-900 p-6 sm:p-8 rounded-3xl shadow-xl border border-slate-200/50 dark:border-slate-800/50">
                            <h4 class="text-lg font-bold mb-4 flex items-center gap-2">
                                <i data-lucide="clock" class="w-5 h-5 text-emerald-600"></i>
                                Jam Kerja Bank Sampah Pusat
                            </h4>
                            <div class="space-y-4">
                                <p class="text-sm text-slate-600 dark:text-slate-400">
                                    Lokasi Kantor Pusat berada di **Kompleks Balai Desa Sumbersari (BUMDES)**. Warga dapat menyetorkan sampah secara langsung ke kantor pada:
                                </p>
                                <div class="divide-y divide-slate-100 dark:divide-slate-800">
                                    <div class="flex justify-between py-2.5 text-sm">
                                        <span class="font-medium text-slate-600 dark:text-slate-450">Senin & Rabu</span>
                                        <span class="font-bold text-emerald-600">08:00 - 12:00 WIB</span>
                                    </div>
                                    <div class="flex justify-between py-2.5 text-sm">
                                        <span class="font-medium text-slate-600 dark:text-slate-450">Sabtu (Program Timbang Akbar)</span>
                                        <span class="font-bold text-emerald-600">08:00 - 14:00 WIB</span>
                                    </div>
                                    <div class="flex justify-between py-2.5 text-sm">
                                        <span class="font-medium text-slate-600 dark:text-slate-450">Minggu & Hari Libur Nasional</span>
                                        <span class="font-bold text-rose-500">Tutup</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Dropdown Check RT Pick-up Program -->
                        <div class="bg-white dark:bg-slate-900 p-6 sm:p-8 rounded-3xl shadow-xl border border-slate-200/50 dark:border-slate-800/50 flex-1">
                            <h4 class="text-lg font-bold mb-3 flex items-center gap-2">
                                <i data-lucide="calendar" class="w-5 h-5 text-emerald-600"></i>
                                Periksa Jadwal Jemput Rutin RT/RW
                            </h4>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mb-5 leading-relaxed">
                                Petugas pengelola sampah desa secara terjadwal melakukan jemput bola menggunakan armada Tossa/Motor Roda Tiga langsung ke rumah warga. Pilih RT tempat tinggal Anda:
                            </p>
                            
                            <div class="space-y-4">
                                <div>
                                    <label for="rt-selector" class="block text-xs font-extrabold text-slate-500 uppercase tracking-widest mb-1.5">Pilih Rukun Tetangga (RT):</label>
                                    <div class="relative">
                                        <select id="rt-selector" onchange="checkRtSchedule()" class="w-full pl-4 pr-10 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-emerald-500 cursor-pointer appearance-none">
                                            <option value="">-- Pilih RT Tempat Tinggal --</option>
                                            <option value="rt01">RT 01 (Dusun Sumbersari I)</option>
                                            <option value="rt02">RT 02 (Dusun Sumbersari I)</option>
                                            <option value="rt03">RT 03 (Dusun Sumbersari II)</option>
                                            <option value="rt04">RT 04 (Dusun Sumbersari II)</option>
                                            <option value="rt05">RT 05 (Dusun Sumbersari III)</option>
                                            <option value="rt06">RT 06 (Dusun Sumbersari III)</option>
                                        </select>
                                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-500">
                                            <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                        </div>
                                    </div>
                                </div>

                                <!-- Schedule Result Placeholder -->
                                <div id="schedule-result" class="p-4 bg-slate-50 dark:bg-slate-800/50 border border-slate-200/50 dark:border-slate-800 rounded-2xl hidden transition-all">
                                    <div class="flex items-start gap-3">
                                        <div class="p-2 bg-emerald-500 text-white rounded-lg shrink-0">
                                            <i data-lucide="truck" class="w-4 h-4"></i>
                                        </div>
                                        <div>
                                            <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest">Jadwal Penjemputan Anda:</span>
                                            <strong id="schedule-day-time" class="block text-sm text-slate-800 dark:text-white mt-0.5">Selasa, Jam 09:00 - 11:00 WIB</strong>
                                            <span id="schedule-note" class="block text-xs text-slate-500 mt-1 leading-relaxed">Letakkan wadah sampah anorganik yang sudah terikat rapi di teras depan halaman rumah.</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </section>

        <!-- Tanya Jawab (FAQ) -->
        <section id="faq" class="py-20 bg-slate-100/50 dark:bg-slate-900/20 border-t border-slate-200/40 dark:border-slate-800/40 transition-colors">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Section Header -->
                <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
                    <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Tanya Jawab (FAQ)</h2>
                    <p class="text-slate-600 dark:text-slate-400 text-base sm:text-lg">
                        Masih memiliki pertanyaan? Cari jawaban cepat pada accordion di bawah ini.
                    </p>
                </div>

                <!-- Live Search FAQ -->
                <div class="mb-8 relative max-w-xl mx-auto">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="search" class="w-5 h-5"></i>
                    </div>
                    <input type="text" id="faq-search" onkeyup="filterFaqs()" placeholder="Cari pertanyaan umum warga..." class="w-full pl-11 pr-4 py-3.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 shadow-md">
                </div>

                <!-- FAQ Accordion List -->
                <div class="space-y-4" id="faq-list">
                    <!-- FAQ 1 -->
                    <div class="faq-item bg-white dark:bg-slate-900 rounded-2xl shadow border border-slate-200/50 dark:border-slate-800/50 overflow-hidden transition-colors" data-search="sedikit berat timbangan aktual">
                        <button onclick="toggleFaq(this)" class="w-full text-left px-6 py-5 flex items-center justify-between gap-4 font-bold text-slate-800 dark:text-slate-200 cursor-pointer focus:outline-none">
                            <span>Bagaimana jika sampah anorganik saya hanya sedikit?</span>
                            <span class="p-1 bg-slate-100 dark:bg-slate-800 rounded-lg text-slate-500 transition-transform duration-300 transform"><i data-lucide="plus" class="w-4 h-4"></i></span>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                            <div class="px-6 pb-5 pt-1 text-sm text-slate-600 dark:text-slate-350 leading-relaxed border-t border-slate-100 dark:border-slate-800/50">
                                Tidak masalah! Berapapun sampah yang Anda pilah sangat berarti bagi lingkungan. Tabungan Anda akan dicatat sesuai timbangan aktual (bahkan jika di bawah 1 kg). Petugas tetap melayani dengan senang hati.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 2 -->
                    <div class="faq-item bg-white dark:bg-slate-900 rounded-2xl shadow border border-slate-200/50 dark:border-slate-800/50 overflow-hidden transition-colors" data-search="plastik jenis botol pet pp hdpe gelas kresek bersih">
                        <button onclick="toggleFaq(this)" class="w-full text-left px-6 py-5 flex items-center justify-between gap-4 font-bold text-slate-800 dark:text-slate-200 cursor-pointer focus:outline-none">
                            <span>Apakah semua jenis plastik bisa dijual ke Bank Sampah?</span>
                            <span class="p-1 bg-slate-100 dark:bg-slate-800 rounded-lg text-slate-500 transition-transform duration-300 transform"><i data-lucide="plus" class="w-4 h-4"></i></span>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                            <div class="px-6 pb-5 pt-1 text-sm text-slate-600 dark:text-slate-350 leading-relaxed border-t border-slate-100 dark:border-slate-800/50">
                                Hampir semua plastik bersih dapat dijual, terutama botol air mineral (PET), gelas plastik cup (PP), wadah kosmetik/detergen (HDPE), dan emberan plastik pecah. Namun, plastik lembaran/kresek tipis dan saset kopi multi-layer memiliki nilai yang sangat rendah atau ditolak. Pastikan semuanya dalam kondisi bersih dan kering.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 3 -->
                    <div class="faq-item bg-white dark:bg-slate-900 rounded-2xl shadow border border-slate-200/50 dark:border-slate-800/50 overflow-hidden transition-colors" data-search="cek saldo buku tabungan rekening whatsapp bot petugas">
                        <button onclick="toggleFaq(this)" class="w-full text-left px-6 py-5 flex items-center justify-between gap-4 font-bold text-slate-800 dark:text-slate-200 cursor-pointer focus:outline-none">
                            <span>Bagaimana cara mengecek saldo tabungan saya?</span>
                            <span class="p-1 bg-slate-100 dark:bg-slate-800 rounded-lg text-slate-500 transition-transform duration-300 transform"><i data-lucide="plus" class="w-4 h-4"></i></span>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                            <div class="px-6 pb-5 pt-1 text-sm text-slate-600 dark:text-slate-350 leading-relaxed border-t border-slate-100 dark:border-slate-800/50">
                                Setiap warga akan mendapatkan buku tabungan cetak yang mencatat nominal transaksi setiap menyetor. Selain itu, Anda juga dapat mengecek saldo melalui pesan otomatis di nomor WhatsApp bot resmi Bank Sampah Sumbersari Pebayuran (0812-3456-7890) secara praktis.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 4 -->
                    <div class="faq-item bg-white dark:bg-slate-900 rounded-2xl shadow border border-slate-200/50 dark:border-slate-800/50 overflow-hidden transition-colors" data-search="cuci keringkan bersihkan sisa air lalat bau">
                        <button onclick="toggleFaq(this)" class="w-full text-left px-6 py-5 flex items-center justify-between gap-4 font-bold text-slate-800 dark:text-slate-200 cursor-pointer focus:outline-none">
                            <span>Mengapa sampah harus dicuci dan dikeringkan terlebih dahulu?</span>
                            <span class="p-1 bg-slate-100 dark:bg-slate-800 rounded-lg text-slate-500 transition-transform duration-300 transform"><i data-lucide="plus" class="w-4 h-4"></i></span>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                            <div class="px-6 pb-5 pt-1 text-sm text-slate-600 dark:text-slate-350 leading-relaxed border-t border-slate-100 dark:border-slate-800/50">
                                Sampah yang bersih dan kering memiliki harga jual jauh lebih tinggi dari pabrik daur ulang karena siap langsung dipotong menjadi pelet plastik tanpa merusak mesin pencacah. Selain itu, langkah ini mencegah timbulnya bau busuk, belatung, dan sarang lalat di rumah Anda selama menumpuk sampah sebelum disetorkan.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 5 -->
                    <div class="faq-item bg-white dark:bg-slate-900 rounded-2xl shadow border border-slate-200/50 dark:border-slate-800/50 overflow-hidden transition-colors" data-search="uang tabungan cair ditarik ambil kas desa bumdes">
                        <button onclick="toggleFaq(this)" class="w-full text-left px-6 py-5 flex items-center justify-between gap-4 font-bold text-slate-800 dark:text-slate-200 cursor-pointer focus:outline-none">
                            <span>Di mana uang tabungan saya disimpan, dan kapan bisa diambil?</span>
                            <span class="p-1 bg-slate-100 dark:bg-slate-800 rounded-lg text-slate-500 transition-transform duration-300 transform"><i data-lucide="plus" class="w-4 h-4"></i></span>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                            <div class="px-6 pb-5 pt-1 text-sm text-slate-600 dark:text-slate-350 leading-relaxed border-t border-slate-100 dark:border-slate-800/50">
                                Uang tabungan nasabah disimpan dengan aman di rekening kas BUMDES Sumbersari. Anda dapat mencairkan saldo menjadi uang tunai setiap akhir bulan di kantor BUMDES, atau secara massal menjelang Hari Raya Lebaran melalui pengajuan ke bendahara desa.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Empty Search State -->
                <div id="faq-empty-state" class="hidden text-center py-10 text-slate-500">
                    <i data-lucide="help-circle" class="w-8 h-8 mx-auto text-slate-400 mb-2"></i>
                    <p class="text-sm font-medium">Pertanyaan tidak ditemukan. Coba gunakan kata kunci lainnya.</p>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-400 border-t border-slate-800 py-12 sm:py-16 transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                
                <!-- Brand Info -->
                <div class="space-y-4 md:col-span-2">
                    <div class="flex items-center gap-3 text-white">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo Desa Sumbersari" class="w-12 h-12 object-contain">
                        <div class="flex flex-col">
                            <span class="text-base sm:text-lg font-extrabold text-emerald-400 leading-tight tracking-tight">EkoMaju</span>
                            <span class="block text-[10px] sm:text-xs font-semibold text-slate-400 uppercase tracking-widest">Sumbersari Pebayuran</span>
                        </div>
                    </div>
                    <p class="text-xs sm:text-sm leading-relaxed max-w-sm">
                        Sebuah inisiatif digital oleh Tim KKN Mahasiswa guna memfasilitasi peningkatan partisipasi pemilahan sampah di Desa Sumbersari Pebayuran melalui penyediaan informasi interaktif.
                    </p>
                </div>

                <!-- Quick Navigation -->
                <div>
                    <h5 class="text-white text-sm font-semibold mb-4">Navigasi</h5>
                    <ul class="space-y-2.5 text-xs sm:text-sm">
                        <li><a href="#beranda" class="hover:text-emerald-400 transition-colors">Beranda</a></li>
                        <li><a href="#alur-setor" class="hover:text-emerald-400 transition-colors">Alur Setor</a></li>
                        <li><a href="#panduan-pemilahan" class="hover:text-emerald-400 transition-colors">Panduan Pemilahan</a></li>
                        <li><a href="#kalkulator-sampah" class="hover:text-emerald-400 transition-colors">Kalkulator</a></li>
                        <li><a href="#jadwal-lokasi" class="hover:text-emerald-400 transition-colors">Jadwal & Lokasi</a></li>
                    </ul>
                </div>

                <!-- Contact & Socials -->
                <div class="space-y-4">
                    <h5 class="text-white text-sm font-semibold">Hubungi Kami</h5>
                    <ul class="space-y-2.5 text-xs sm:text-sm">
                        <li class="flex items-center gap-2"><i data-lucide="phone" class="w-4 h-4 text-emerald-500"></i> +62 812-3456-7890</li>
                        <li class="flex items-center gap-2"><i data-lucide="mail" class="w-4 h-4 text-emerald-500"></i> bumdes@sumbersaridesa.id</li>
                        <li class="flex items-start gap-2">
                            <i data-lucide="map-pin" class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5"></i>
                            <span>Kompleks Kantor Balai Desa Sumbersari, Kec. Pebayuran</span>
                        </li>
                    </ul>
                </div>

            </div>

            <!-- Credits -->
            <div class="pt-8 border-t border-slate-800 text-center text-xs flex flex-col sm:flex-row items-center justify-between gap-4">
                <span>&copy; 2026 EkoMaju Desa Sumbersari Pebayuran. All Rights Reserved.</span>
                <span>Didesain dengan penuh semangat &hearts; untuk Pengabdian Masyarakat.</span>
            </div>
        </div>
    </footer>

    <!-- Leaflet.js JS (Interactive Map) -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Script Inline Initialization for Lucide Icons -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (window.lucide) {
                window.lucide.createIcons();
            }
        });
    </script>
</body>
</html>
