<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DompetKu - Aplikasi Manajemen Keuangan Pribadi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 antialiased">
    <div class="min-h-screen flex flex-col justify-between">
        <header class="bg-white shadow-sm">
            <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
                <span class="text-xl font-bold text-indigo-600">DompetKu</span>
                <div class="space-x-3">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">Buka Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-indigo-600">Masuk</a>
                        <a href="{{ route('register') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">Daftar Gratis</a>
                    @endauth
                </div>
            </div>
        </header>

        <main class="max-w-5xl mx-auto px-6 py-16 text-center">
            <span class="px-3 py-1 text-xs font-semibold bg-indigo-100 text-indigo-700 rounded-full">Dibangun dengan Laravel 13</span>
            <h1 class="mt-4 text-4xl md:text-5xl font-extrabold text-gray-900 tracking-tight">
                Kelola Keuangan Pribadi Lebih Terencana & Terukur
            </h1>
            <p class="mt-4 text-lg text-gray-600 max-w-2xl mx-auto">
                Catat pemasukan dan pengeluaran harian, pantau arus kas lewat grafik interaktif, dan kendalikan batas anggaran bulananmu dalam satu aplikasi.
            </p>
            <div class="mt-8 flex justify-center gap-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg shadow hover:bg-indigo-700">Ke Dashboard Saya →</a>
                @else
                    <a href="{{ route('register') }}" class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg shadow hover:bg-indigo-700">Mulai Sekarang</a>
                    <a href="{{ route('login') }}" class="px-6 py-3 bg-white text-gray-700 font-semibold rounded-lg border hover:bg-gray-50">Sudah Punya Akun</a>
                @endauth
            </div>

            <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-6 text-left">
                <div class="bg-white p-6 rounded-xl shadow-sm border">
                    <h3 class="font-bold text-gray-900 text-lg">Pencatatan Transaksi</h3>
                    <p class="mt-2 text-sm text-gray-600">Catat setiap pemasukan dan pengeluaran lengkap dengan kategori khusus, tanggal, dan filter riwayat bulanan.</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border">
                    <h3 class="font-bold text-gray-900 text-lg">Visualisasi Grafik</h3>
                    <p class="mt-2 text-sm text-gray-600">Pantau distribusi pengeluaran per kategori secara visual menggunakan grafik interaktif berbasis Chart.js.</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border">
                    <h3 class="font-bold text-gray-900 text-lg">Target Anggaran</h3>
                    <p class="mt-2 text-sm text-gray-600">Tetapkan batas pengeluaran bulanan per kategori dan dapatkan indikator peringatan otomatis saat mendekati limit.</p>
                </div>
            </div>
        </main>

        <footer class="bg-white border-t py-6 text-center text-sm text-gray-500">
            &copy; {{ date('Y') }} DompetKu — Personal Project Pengembangan Aplikasi Web (Laravel 13) oleh Iqbal Nashrullah.
        </footer>
    </div>
</body>
</html>