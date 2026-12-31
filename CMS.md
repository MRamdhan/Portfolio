# Portfolio CMS

## Produksi

- Portofolio: https://mramdhan.vercel.app/
- Admin: https://mramdhan-api.vercel.app/admin
- API: https://mramdhan-api.vercel.app/api/portfolio

Gunakan akun admin cloud untuk mengubah situs online. XAMPP memakai database terpisah. Perubahan konten yang sudah diterbitkan tampil setelah halaman dimuat ulang. Deployment pertama memakai Vercel CLI. Untuk deployment Git berikutnya, sertakan perubahan frontend dan backend dalam repo, dengan root project Vercel `mramdhan` di `.` dan `mramdhan-api` di `backend`.

## Menjalankan di Windows dengan XAMPP

Aktifkan MySQL melalui XAMPP. Jalankan perintah berikut dari folder utama di PowerShell.
`xampp.cmd` memakai PHP dari PATH dan memuat `intl` khusus proses ini. Jika `intl` sudah aktif di `php.ini`, gunakan `php artisan` langsung dari folder `backend`.

Untuk membuat akun administrator pertama, jalankan sekali:

```powershell
.\backend\xampp.cmd portfolio:admin
```

Masukkan email dan password minimal 12 karakter. Tidak ada registrasi publik. Untuk menjalankan server, buka dua terminal:

```powershell
.\backend\xampp.cmd serve --no-reload
```

```powershell
npm run dev
```

- Admin: http://127.0.0.1:8000/admin
- Data publik: http://127.0.0.1:8000/api/portfolio
- Portofolio: http://localhost:5173

Di **Projects** atau **Skills**, buat entri, isi form, lalu aktifkan **Published** agar masuk ke API. Urutan dimulai dari angka terkecil. Refresh portofolio untuk melihat perubahan. Gambar baru: PNG, JPG atau WebP; CV: PDF. Maksimal 2 MB per file. File di disk publik bisa dibuka siapa saja yang memiliki URL.

**Profiles** mengubah nama, profesi, kontak, dan CV. **Experiences** mengatur kartu pada bagian Experience. **Social Links** mendukung Instagram, LinkedIn dan GitHub.

## Instalasi di komputer baru

Gunakan PHP 8.2 dengan ekstensi intl, zip, pdo_mysql, Composer, Node, dan MySQL/MariaDB. Buat database kosong `portfolio_cms`, lalu:

```powershell
npm ci
Copy-Item backend/.env.example backend/.env
# Sesuaikan DB_* di backend/.env sebelum migrasi
.\backend\xampp.cmd install
.\backend\xampp.cmd key:generate
.\backend\xampp.cmd migrate --seed
.\backend\xampp.cmd storage:link
.\backend\xampp.cmd filament:assets
```

Seeder membaca `src/projects.json`, `src/portfolio.json` dan menyalin file dari `public/`. Jalankan dari checkout lengkap. Seeder melewati impor bila profil sudah ada. Lanjutkan dengan langkah pembuatan akun di atas.

## Vercel Hobby + TiDB Cloud Starter (tanpa kartu)

Pakai dua project Vercel terpisah untuk penggunaan pribadi. Backend memakai runtime komunitas `vercel-php` dengan PHP 8.4 di server. PHP XAMPP tetap 8.2. File hingga 2 MB dan upload sementara Livewire disimpan di database. Paket gratis memiliki kuota; jangan aktifkan billing, trial berbayar, atau upgrade otomatis.

1. Di [TiDB Cloud](https://tidbcloud.com/), pilih **Starter**, mode **MySQL**, lokasi terdekat dengan region fungsi Vercel. Gunakan satu instance gratis dengan spending limit nol. Dari **Connect** ambil host, port, nama database kosong, user lengkap dan password.
2. Di Vercel Hobby buat project baru dari repo yang sudah memuat folder `backend` ini. Pilih Root Directory `backend`, Framework **Other**, tanpa akses file di luar root. Pilih nama project berbeda dari frontend. Bisa juga gunakan CLI dari folder `backend` dengan `npx vercel@latest link` untuk membuat project baru tanpa push. Catat URL produksi, bukan URL preview.
3. Di PowerShell dari root repo, buat `backend/.env.cloud` sekali:

```powershell
if (!(Test-Path backend/.env.cloud)) {
    Copy-Item backend/.env.cloud.example backend/.env.cloud -ErrorAction Stop
    .\backend\xampp.cmd key:generate --env=cloud --force
}
```

Isi `APP_URL` dan `FRONTEND_ORIGINS` memakai URL HTTPS backend dan frontend tanpa slash akhir. Lengkapi `DB_*` di `.env.cloud`. File ini diabaikan Git dan Vercel. Biarkan `MYSQL_ATTR_SSL_CA` menunjuk ke berkas CA XAMPP untuk koneksi dari laptop.

4. Aktifkan MySQL XAMPP. Dari root jalankan perintah di bawah sekali untuk database cloud kosong. Perintah impor menyalin data aktif **dan draft** serta file yang dirujuk dari database lokal, tanpa akun, sesi, atau password lokal. Jangan jalankan `--seed` sebelum impor.

```powershell
.\backend\xampp.cmd migrate --env=cloud --force
.\backend\xampp.cmd portfolio:import-local --env=cloud
.\backend\xampp.cmd portfolio:admin --env=cloud
```

5. Di **Settings → Environment Variables** project backend Vercel, masukkan `APP_KEY`, `APP_URL`, `FRONTEND_ORIGINS`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` dari `.env.cloud` untuk **Production** tanpa tanda kutip. Port default 4000. Jangan salin path CA Windows. Nilai default serverless ada di `backend/api/index.php`. Deploy ulang melalui dashboard setelah source terbaru tersedia di GitHub.
6. Cek `/up`, `/api/portfolio`, `/admin/login`, lalu coba login dan unggah gambar. Pastikan URL gambar dan CV bisa dibuka. Jika sudah berhasil, masukkan `VITE_PORTFOLIO_API=https://BACKEND.vercel.app/api/portfolio` di project **frontend** dan deploy ulang versi frontend yang berisi integrasi CMS. Jangan masukkan rahasia backend di frontend.

## Hosting PHP biasa

Frontend tetap memakai root repository. Tanpa `VITE_PORTFOLIO_API`, build produksi menggunakan JSON. Mode development otomatis meminta API lokal. Jika API gagal atau timeout setelah 6 detik, JSON lama ditampilkan kembali, termasuk entri lama yang sudah dihapus atau disembunyikan di CMS.

1. Siapkan hosting PHP dengan HTTPS, MySQL, dan penyimpanan persisten untuk `backend/storage/app/public`. Document root harus `backend/public`. Gunakan `composer install --no-dev --optimize-autoloader` di `backend`.
2. Atur `.env` server: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://alamat-backend`, `FRONTEND_ORIGINS=https://nama-situs.vercel.app` tanpa slash akhir, dan kredensial `DB_*`. Buat `APP_KEY` sekali. Jalankan `php artisan migrate --seed --force`, `php artisan storage:link`, `php artisan filament:assets`, `php artisan portfolio:admin` pada instalasi baru. Jika membawa data lokal, pindahkan juga database dan seluruh file upload.
3. Di Vercel, tambahkan `VITE_PORTFOLIO_API=https://alamat-backend/api/portfolio`, lalu redeploy sekali. Perubahan konten berikutnya cukup lewat admin.
