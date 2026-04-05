Berikut adalah **prompt unit test/frontend test yang siap Anda copy-paste** ke AI code generator (ChatGPT, Claude, Grok, dll.) untuk menghasilkan suite testing khusus frontend website Sekolah Dasar Islam yang berbasis Laravel Blade + Tailwind CSS (dengan Laravel Breeze).

Karena frontendnya adalah Blade templates (bukan SPA Vue/React), testing yang paling tepat adalah kombinasi:
- **Feature tests** (PHPUnit) untuk memeriksa bahwa controller mengembalikan view dengan konten yang benar (assertSee, assertViewHas, dll.).
- **Browser tests** dengan **Laravel Dusk** untuk end-to-end testing (klik tombol, isi form, cek responsif, dll.).

### Prompt Utama (generate seluruh suite frontend test sekaligus)

```
Anda adalah Laravel testing expert yang sangat mahir dengan PHPUnit dan Laravel Dusk. Buatlah suite testing lengkap untuk **frontend** website Sekolah Dasar Islam yang dibangun dengan Laravel 11, Blade Template, Tailwind CSS, dan Laravel Breeze.

Halaman dan fitur frontend yang sudah ada:
- Layout utama (app.blade.php): navbar responsif, hero section (homepage), footer
- Halaman: Home, Tentang Kami, Program Pendidikan, Guru & Staf, Galeri, Berita & Pengumuman, Kontak & Pendaftaran
- Form publik: Form Kontak dan Form Pendaftaran Siswa (POST ke controller masing-masing)
- Elemen penting: breadcrumb, card grid, lightbox galeri sederhana, tombol "Pendaftaran", link menu

Jenis test yang wajib dibuat:
1. Feature tests (PHPUnit):
   - Test setiap route publik mengembalikan status 200 dan render view yang benar
   - Test konten penting muncul: hero text, judul halaman, breadcrumb, footer (alamat, sosial media)
   - Test data dari database ditampilkan (misalnya list berita, guru, program, galeri) dengan pagination
   - Test form validation error muncul di view jika data invalid

2. Browser tests (Laravel Dusk):
   - Instalasi dan setup Dusk (jika belum)
   - Test navigasi: klik menu navbar → halaman berubah
   - Test responsif: ubah viewport mobile → sidebar/navbar collapse menjadi hamburger
   - Test form submission:
     - Form Kontak: isi valid → submit → lihat pesan sukses dan data tersimpan di database
     - Form Pendaftaran: isi valid/invalid → cek error message atau success flash
   - Test interaksi galeri (klik gambar → lightbox/magnify muncul, jika ada JS sederhana)
   - Test hero section dan elemen visual penting terlihat

Teknis:
- Gunakan trait RefreshDatabase untuk feature tests.
- Gunakan factory untuk seeding data dummy (berita, guru, program, galeri) sebelum test.
- Untuk Dusk: buat test file di tests/Browser (contoh: HomePageTest, FormTest, NavigationTest)
- Assert elemen dengan @see, @assertSeeInOrder, @assertVisible, @assertSourceHas (untuk CSS class Tailwind)
- Test responsif dengan resizeBrowser(width, height)
- Folder struktur: tests/Feature/Frontend, tests/Browser

Output yang diharapkan:
- Instruksi setup Laravel Dusk lengkap (composer require --dev laravel/dusk, php artisan dusk:install, npm install chromedriver, dll.)
- Kode lengkap semua file feature test (misalnya PagesTest.php, FormsValidationTest.php)
- Kode lengkap semua file Dusk test (misalnya NavigationTest.php, ContactFormTest.php, RegistrationFormTest.php)
- Contoh data dummy yang Islami (nama guru "Ust. Ahmad", program "Tahfizh Al-Qur'an")
- Perintah menjalankan test: php artisan test dan php artisan dusk
- Catatan: gunakan SQLite in-memory untuk testing agar cepat

Pastikan test realistis, mencakup 80%+ elemen frontend penting, dan mudah dijalankan di project yang sudah ada.
```

### Prompt Tambahan (jika ingin generate bertahap)

**1. Feature Tests (PHPUnit) – Konten Halaman**
```
Buatlah feature test PHPUnit untuk semua halaman publik website SD Islam Laravel (Home, Tentang, Program, Guru, Galeri, Berita, Kontak). Test bahwa route return 200, view benar, dan konten penting (hero text, judul, card grid, breadcrumb, footer) muncul dengan assertSee/assertViewHas. Gunakan RefreshDatabase dan factory dummy data.
```

**2. Feature Tests – Form Validation View**
```
Buatlah feature test untuk form Kontak dan Pendaftaran di frontend: kirim data invalid → test response memiliki session errors dan view menampilkan error message (assertSessionHasErrors dan assertSee error text).
```

**3. Laravel Dusk – Navigasi & Responsif**
```
Buatlah Laravel Dusk test untuk navigasi navbar dan responsif: klik setiap menu → halaman berubah, ubah viewport ke mobile → hamburger menu muncul dan bisa diklik.
```

**4. Laravel Dusk – Form Submission**
```
Buatlah Laravel Dusk test untuk form Kontak dan Pendaftaran Siswa: isi field valid → submit → lihat flash message sukses, data tersimpan di database, dan email terkirim (jika bisa di-assert). Juga test data invalid → error message muncul di form.
```

Gunakan **prompt utama** untuk mendapatkan suite lengkap sekaligus. Setelah kode test di-generate, Anda tinggal:

1. Install Dusk jika belum:
   ```bash
   composer require --dev laravel/dusk
   php artisan dusk:install
   npm install --save-dev chromedriver
   npm run dev
   ```
2. Jalankan:
   ```bash
   php artisan test                # untuk PHPUnit feature tests
   php artisan dusk                # untuk browser tests
   ```

Ini akan memastikan frontend Anda tidak hanya terlihat bagus, tapi juga berfungsi dengan benar di berbagai skenario.

Jika ingin fokus hanya Dusk atau hanya PHPUnit, atau tambahan testing untuk Alpine.js (jika ada), beri tahu saya ya!