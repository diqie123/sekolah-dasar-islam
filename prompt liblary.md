Berikut adalah **prompt siap copy-paste** yang bisa Anda gunakan ke AI code generator (ChatGPT, Claude, Grok, dll.) untuk menghasilkan daftar lengkap semua library/package yang diperlukan di project Laravel website Sekolah Dasar Islam yang telah kita rencanakan (frontend, backend, database SQLite, dashboard admin).

### Prompt Utama (generate daftar lengkap + instruksi instalasi sekaligus)

```
Anda adalah seorang Laravel expert yang sangat berpengalaman. Buatlah panduan lengkap instalasi semua package dan library yang diperlukan untuk project website Sekolah Dasar Islam berbasis Laravel 11 dengan fitur-fitur berikut:

Fitur yang sudah direncanakan:
- Authentication admin dengan Laravel Breeze
- Frontend: Blade + Tailwind CSS
- Upload gambar dengan resize thumbnail
- Kirim email notifikasi (kontak & pendaftaran)
- Dashboard admin dengan chart statistik
- Database SQLite untuk development/percobaan
- CRUD untuk Berita, Galeri (multiple images), Guru, Program, Pesan Kontak, Pendaftaran Siswa

Package/library yang wajib dicakup (jika memang diperlukan berdasarkan fitur):
1. Laravel Breeze (untuk auth + scaffolding Blade + Tailwind)
2. Intervention Image (untuk upload dan resize gambar)
3. Chart.js atau ApexCharts (untuk chart di dashboard admin, pilih salah satu yang paling mudah via CDN atau npm)
4. Package lain yang relevan: misalnya Laravel Sanctum (jika butuh API), Spatie Laravel Permission (jika butuh role lebih kompleks), atau package galeri/lightbox untuk frontend
5. Dependencies Tailwind CSS (postcss, autoprefixer, dll.)
6. Font Google (Poppins & Nunito) via @import atau package

Output yang diharapkan:
- Daftar lengkap semua package Composer yang harus di-install beserta versi terbaru/rekomendasi
- Daftar library frontend (npm atau CDN) seperti Tailwind, Chart.js, Alpine.js (jika Breeze pakai), Heroicons/Font Awesome
- Urutan perintah instalasi lengkap:
  1. composer require ...
  2. php artisan breeze:install (dengan opsi Blade + Tailwind)
  3. npm install && npm run dev
  4. Instalasi Intervention Image dan konfigurasi
  5. Setup Chart.js (CDN atau npm)
  6. Konfigurasi .env untuk SQLite dan Mail (Mailtrap atau SMTP dummy untuk testing)
- File konfigurasi yang perlu diubah (config/filesystems.php untuk storage, config/mail.php, dll.)
- Langkah verifikasi setelah instalasi (php artisan migrate, php artisan serve, dll.)
- Catatan: jika ada package opsional, jelaskan kapan harus dipakai
- Catatan khusus untuk development dengan SQLite (tidak perlu MySQL server)

Pastikan panduan ini urut, step-by-step, mudah diikuti oleh developer pemula, dan sesuai best practices Laravel 11.
```

### Prompt Tambahan (jika ingin lebih terpisah)

**1. Hanya Package Composer**
```
Berikan daftar lengkap semua package Composer yang diperlukan untuk project Laravel website SD Islam dengan fitur auth (Breeze), upload gambar (Intervention Image), email notifikasi, dan CRUD. Sertakan perintah composer require beserta urutan instalasi dan konfigurasi dasar.
```

**2. Hanya Frontend Libraries (Tailwind + Chart)**
```
Buatlah panduan instalasi Tailwind CSS di Laravel via Breeze, termasuk npm dependencies. Tambahkan juga cara menambahkan Chart.js (via CDN atau npm) dan ikon Heroicons untuk dashboard admin yang modern.
```

**3. Konfigurasi Khusus SQLite & Mail**
```
Jelaskan cara setup database SQLite di Laravel untuk development, beserta konfigurasi mail driver (Mailtrap atau log untuk testing) agar fitur kirim email kontak/pendaftaran berfungsi tanpa server SMTP nyata.
```

Gunakan **prompt utama** untuk mendapatkan panduan instalasi yang paling lengkap dan terstruktur dalam satu kali generate. Setelah AI menghasilkan panduannya, Anda tinggal ikuti step-by-step untuk setup project Laravel dari nol.

Jika ada package spesifik yang ingin Anda tambahkan/hindari (misalnya ingin pakai Filament untuk admin panel alternatif), beri tahu saya, saya sesuaikan promptnya!