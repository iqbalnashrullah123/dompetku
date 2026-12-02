<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DompetKu — Kelola Keuangan Pribadi Lebih Cerdas</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-indigo-600 selection:text-white">
    <div class="min-h-screen flex flex-col justify-between bg-gradient-to-br from-indigo-50/70 via-white to-emerald-50/50">
        <!-- Navbar -->
        <header class="sticky top-0 z-30 bg-white/80 backdrop-blur-md border-b border-slate-200/70">
            <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
                <a href="/" class="flex items-center gap-2.5">
                    <div class="p-2 bg-indigo-600 rounded-xl shadow-sm shadow-indigo-200">
                        <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <rect x="2" y="5" width="20" height="14" rx="3" />
                            <path d="M2 10h20" />
                            <circle cx="17" cy="14.5" r="1.5" fill="currentColor" />
                        </svg>
                    </div>
                    <span class="font-extrabold text-xl tracking-tight text-slate-900">Dompet<span class="text-indigo-600">Ku</span></span>
                </a>
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg shadow-sm hover:bg-indigo-700 transition">Buka Dashboard →</a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-semibold text-slate-600 hover:text-indigo-600 transition">Masuk</a>
                        <a href="{{ route('register') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg shadow-sm shadow-indigo-200 hover:bg-indigo-700 transition">Daftar Gratis</a>
                    @endauth
                </div>
            </div>
        </header>

        <!-- Hero Section -->
        <main class="max-w-6xl mx-auto px-6 py-16">
            <div class="text-center max-w-3xl mx-auto">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-indigo-600 animate-pulse"></span>
                    Aplikasi Manajemen Keuangan Pribadi • Laravel 13
                </div>
                <h1 class="mt-6 text-4xl md:text-6xl font-extrabold text-slate-900 tracking-tight leading-tight">
                    Kendalikan Arus Kas, <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-violet-600">Wujudkan Target Finansial</span>
                </h1>
                <p class="mt-5 text-lg text-slate-600 leading-relaxed">
                    Catat setiap pemasukan dan pengeluaran harian secara rapi, pantau pola belanja lewat grafik interaktif, dan jaga anggaran bulanan tetap aman.
                </p>
                <div class="mt-8 flex flex-wrap justify-center gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-7 py-3.5 bg-indigo-600 text-white font-semibold rounded-xl shadow-lg shadow-indigo-200 hover:bg-indigo-700 hover:-translate-y-0.5 transition">Ke Dashboard Saya →</a>
                    @else
                        <a href="{{ route('register') }}" class="px-7 py-3.5 bg-indigo-600 text-white font-semibold rounded-xl shadow-lg shadow-indigo-200 hover:bg-indigo-700 hover:-translate-y-0.5 transition">Mulai Kelola Keuangan</a>
                        <a href="{{ route('login') }}" class="px-7 py-3.5 bg-white text-slate-700 font-semibold rounded-xl border border-slate-200 shadow-sm hover:bg-slate-50 transition">Masuk ke Akun</a>
                    @endauth
                </div>
            </div>

            <!-- Visual Mockup Preview -->
            <div class="mt-14 bg-white/90 backdrop-blur border border-slate-200/80 rounded-2xl shadow-xl shadow-slate-200/50 p-6 md:p-8">
                <div class="flex items-center justify-between pb-4 mb-6 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-rose-400"></span>
                        <span class="w-3 h-3 rounded-full bg-amber-400"></span>
                        <span class="w-3 h-3 rounded-full bg-emerald-400"></span>
                        <span class="ml-2 text-xs font-medium text-slate-400">Pratinjau Ringkasan DompetKu</span>
                    </div>
                    <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full">● Real-time Tracking</span>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="p-4 rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 text-white">
                        <p class="text-xs text-indigo-100">Total Saldo Aktif</p>
                        <p class="text-2xl font-bold mt-1">Rp 1.720.000</p>
                        <p class="text-xs text-indigo-200 mt-2">Terkendali dengan baik bulan ini</p>
                    </div>
                    <div class="p-4 rounded-xl bg-emerald-50/70 border border-emerald-100">
                        <p class="text-xs font-medium text-emerald-700">Total Pemasukan</p>
                        <p class="text-2xl font-bold text-emerald-700 mt-1">+ Rp 2.500.000</p>
                        <p class="text-xs text-emerald-600 mt-2">Uang Saku / Gaji Bulanan</p>
                    </div>
                    <div class="p-4 rounded-xl bg-rose-50/70 border border-rose-100">
                        <p class="text-xs font-medium text-rose-700">Total Pengeluaran</p>
                        <p class="text-2xl font-bold text-rose-700 mt-1">- Rp 780.000</p>
                        <p class="text-xs text-rose-600 mt-2">31.2% dari total pemasukan</p>
                    </div>
                </div>
            </div>

            <!-- Fitur Utama dengan Ikon -->
            <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-7 rounded-2xl shadow-sm border border-slate-200/80 hover:shadow-md hover:-translate-y-1 transition">
                    <div class="w-11 h-11 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                    </div>
                    <h3 class="font-bold text-slate-900 text-lg">Pencatatan Transaksi</h3>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">Catat pemasukan dan pengeluaran harian lengkap dengan kategori berwarna, tanggal, dan filter riwayat per bulan.</p>
                </div>

                <div class="bg-white p-7 rounded-2xl shadow-sm border border-slate-200/80 hover:shadow-md hover:-translate-y-1 transition">
                    <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
                    </div>
                    <h3 class="font-bold text-slate-900 text-lg">Visualisasi Grafik</h3>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">Analisis porsi pengeluaran terbesar secara instan lewat grafik donat interaktif berbasis Chart.js.</p>
                </div>

                <div class="bg-white p-7 rounded-2xl shadow-sm border border-slate-200/80 hover:shadow-md hover:-translate-y-1 transition">
                    <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="font-bold text-slate-900 text-lg">Target Anggaran</h3>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">Tetapkan batas belanja per kategori setiap bulan dengan indikator peringatan otomatis saat mendekati limit.</p>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-slate-200/80 py-6 text-center text-sm text-slate-500">
            &copy; {{ date('Y') }} <span class="font-semibold text-slate-700">DompetKu</span> — Personal Project Pengembangan Aplikasi Web (Laravel 13) oleh Iqbal Nashrullah.
        </footer>
    </div>
</body>
</html>