# Website Sekolah Dasar Islam

Project website profil sekolah + panel admin berbasis Laravel (Breeze) dengan frontend Tailwind + Vite.

## Fitur Utama

- Halaman publik: home, profil, program, guru, galeri, berita, kontak, pendaftaran siswa
- Panel admin: kelola konten (berita, galeri, guru, siswa, program, pesan kontak, pendaftaran siswa)
- Login admin khusus: `/admin/login` → sukses redirect ke `/admin/dashboard`
- Site settings di dashboard admin:
  - CRUD title website (nama sekolah)
  - CRUD logo sekolah (ditampilkan di header)

## Prasyarat

- PHP 8.2+
- Composer
- Node.js + npm
- (Untuk Dusk) Google Chrome

## Setup Cepat (Local)

Di root project:

### Opsi 1 (disarankan): pakai script setup

```bash
composer run setup
```

### Opsi 2: manual

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --force
php artisan db:seed
npm install
npm run build
```

Catatan:
- Untuk Windows PowerShell, ganti `cp` jadi:

```powershell
copy .env.example .env
```

- Default database menggunakan SQLite (lihat `.env.example`). Jika memakai SQLite, pastikan file `database/database.sqlite` ada.
- Untuk reset data lokal:

```bash
php artisan migrate:fresh --seed
```

## Menjalankan Aplikasi

### Opsi 1 (disarankan): satu perintah dev

```bash
composer run dev
```

Perintah ini akan menjalankan:
- `php artisan serve`
- `php artisan queue:listen`
- `php artisan pail`
- `npm run dev`

### Opsi 2: manual

Terminal 1:

```bash
php artisan serve
```

Terminal 2:

```bash
npm run dev
```

## Akun Admin (Local)

Masuk melalui:
- URL: `http://localhost:8000/admin/login`

Kredensial default di local:
- Email: `admin@example.com`
- Password: `password`

Jika akun tidak ada/terhapus di database lokal, aplikasi akan otomatis membuat/restore akun tersebut saat environment `local`.

## Konfigurasi Environment (.env)

File contoh ada di `.env.example`. Hal yang biasanya perlu diubah saat setup:

- `APP_NAME`, `APP_URL`, `APP_ENV`, `APP_DEBUG`
- `DB_CONNECTION`
  - Default: SQLite (`DB_CONNECTION=sqlite`)
  - Jika pakai MySQL:
    - set `DB_CONNECTION=mysql` dan isi `DB_HOST/DB_PORT/DB_DATABASE/DB_USERNAME/DB_PASSWORD`
- `MAIL_*` (di local default `log`, di production biasanya `smtp`)

### Session / Cache / Queue berbasis Database

Di `.env.example`, driver default memakai database:

- `SESSION_DRIVER=database`
- `CACHE_STORE=database`
- `QUEUE_CONNECTION=database`

Tabel yang sudah ada migrasinya di repo:
- `jobs` (queue)
- `cache` (cache store)

Jika kamu memakai `SESSION_DRIVER=database` dan belum punya tabel `sessions`, generate migrasinya lalu migrate:

```bash
php artisan session:table
php artisan migrate
```

## Upload & File Storage

Upload disimpan ke disk `public` (folder `storage/app/public`).

Project ini punya route publik untuk file `public`:
- `/storage/{path}` (jadi tidak wajib menjalankan `php artisan storage:link` untuk development).

Di production, untuk performa terbaik biasanya:
- Jalankan `php artisan storage:link` dan biarkan web server serve file statik dari `public/storage`.
- Atau tetap pakai route `/storage/{path}` jika hosting tidak mendukung symlink.

## Testing

### PHPUnit

Jalankan semua test:

```bash
php artisan test
```

Jalankan test login admin saja:

```bash
php artisan test --filter=Tests\\Feature\\Admin\\Auth\\LoginTest
```

### Laravel Dusk (Browser Test)

Jika baru pertama kali setup Dusk:

```bash
php artisan dusk:install
```

Jalankan test login admin saja:

```bash
php artisan dusk --filter=Tests\\Browser\\Admin\\LoginTest
```

Catatan:
- Project sudah memakai `chromedriver` dari `node_modules`.
- Pastikan Chrome ter-install.

## Code Style

Format PHP:

```bash
php vendor/bin/pint
```

## Deployment (Production)

Checklist umum untuk VPS / server sendiri:

1) Set `.env` production:
- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL=https://domainkamu.tld`
- `APP_KEY` wajib di-generate (jangan pakai dari `.env.example`):

```bash
php artisan key:generate
```

2) Install dependencies:

```bash
composer install --no-dev --optimize-autoloader
npm install
npm run build
```

3) Migrasi database:

```bash
php artisan migrate --force
```

4) Cache config/routes/views (opsional tapi disarankan):

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

5) Storage & permission:
- Pastikan folder `storage` dan `bootstrap/cache` writable oleh web server.
- Jika pakai symlink public storage:

```bash
php artisan storage:link
```

6) Queue worker (karena default `QUEUE_CONNECTION=database`):
- Jalankan worker via supervisor / systemd:

```bash
php artisan queue:work --tries=1
```

7) Scheduler (jika suatu saat ada scheduled task):
- Setup cron agar menjalankan:

```bash
php artisan schedule:run
```

## Troubleshooting

- Tidak bisa login admin (local):
  - Pastikan akses dari `/admin/login` dan gunakan `admin@example.com` / `password`.
  - Jalankan `php artisan db:seed` atau `php artisan migrate:fresh --seed`.
- Error `no such table: sessions`:
  - Jika `SESSION_DRIVER=database`, jalankan `php artisan session:table` lalu `php artisan migrate`.
- Asset tidak berubah / CSS tidak muncul:
  - Jalankan `npm install` lalu `npm run dev` (development) atau `npm run build` (production).
- Dusk gagal jalan:
  - Pastikan Chrome ter-install.
  - Jalankan `php artisan dusk:chrome-driver` bila diperlukan.

## Lokasi Penting

- Routes: `routes/web.php`
- Login admin: `resources/views/admin/auth/login.blade.php`
- Panel admin layout: `resources/views/layouts/admin.blade.php`
- Middleware admin: `app/Http/Middleware/EnsureAdmin.php`
- Seeder akun admin: `database/seeders/DatabaseSeeder.php`
