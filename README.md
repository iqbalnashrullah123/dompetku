# DompetKu — Aplikasi Manajemen Keuangan Pribadi

**DompetKu** adalah aplikasi web manajemen keuangan pribadi berbasis **Laravel 13** yang membantu pengguna mencatat pemasukan dan pengeluaran harian, mengelompokkan transaksi ke dalam kategori khusus, memantau arus kas melalui grafik interaktif, serta menetapkan batas anggaran (*budgeting*) bulanan.

Proyek ini dikembangkan secara individu sebagai tugas **Personal Project Pengembangan Aplikasi Web Menggunakan Laravel 13**.

---

## Fitur Utama

1. **Autentikasi Pengguna (Login & Register):** Setiap pengguna memiliki akun dan privasi data keuangan masing-masing menggunakan Laravel Breeze.
2. **Dashboard Ringkasan & Visualisasi Grafik:** Menampilkan total saldo saat ini, total pemasukan dan pengeluaran bulan berjalan, 5 transaksi terbaru, serta grafik donat distribusi pengeluaran per kategori menggunakan **Chart.js**.
3. **Manajemen Kategori (CRUD):** Pengguna dapat menambah, mengubah, dan menghapus kategori pemasukan maupun pengeluaran lengkap dengan warna label khusus.
4. **Pencatatan & Filter Transaksi (CRUD):** Pencatatan transaksi pemasukan/pengeluaran dengan validasi input, paginasi, serta fitur pencarian/filter berdasarkan bulan, tahun, dan kategori.
5. **Target Anggaran Bulanan (*Budgeting*):** Pengguna dapat menetapkan batas maksimal pengeluaran bulanan per kategori dengan indikator *progress bar* otomatis (Aman, Mendekati Limit >=80%, dan Overbudget >100%).

---

## Teknologi yang Digunakan

- **Backend Framework:** Laravel 13 (PHP 8.3)
- **Database:** MySQL (Eloquent ORM & Database Migrations)
- **Frontend & Styling:** Blade Templating Engine, Tailwind CSS, Alpine.js
- **Autentikasi:** Laravel Breeze
- **Visualisasi Data:** Chart.js
- **Build Tool:** Vite

---

## Langkah-Langkah Instalasi dan Menjalankan Aplikasi

1. **Clone Repository**
   - Jalankan perintah: git clone [https://github.com/iqbalnashrullah123/dompetku.git](https://github.com/iqbalnashrullah123/dompetku.git)
   - Masuk ke direktori proyek: cd dompetku

2. **Instal Dependensi PHP & Node.js**
   - Jalankan: composer install
   - Jalankan: npm install

3. **Konfigurasi Environment**
   - Salin file .env.example menjadi .env (cp .env.example .env)
   - Generate application key: php artisan key:generate

4. **Atur Koneksi Database**
   - Buka file .env dan atur DB_CONNECTION=mysql, DB_HOST=127.0.0.1, DB_PORT=3306, DB_DATABASE=db_dompetku, DB_USERNAME=root, dan DB_PASSWORD sesuai konfigurasi MySQL lokal Anda.

5. **Jalankan Migrasi Database**
   - Jalankan: php artisan migrate

6. **Build Aset Frontend & Jalankan Server Lokal**
   - Jalankan: npm run build
   - Jalankan: php artisan serve
   - Buka browser dan akses [http://127.0.0.1:8000](http://127.0.0.1:8000)

---

## Pengembang

- **Nama:** Iqbal Nashrullah
- **GitHub:** [https://github.com/iqbalnashrullah123](https://github.com/iqbalnashrullah123)