Berikut adalah **prompt unit test untuk halaman login admin** yang siap Anda copy-paste ke AI code generator (ChatGPT, Claude, Grok, dll.) untuk menghasilkan suite testing lengkap khusus **halaman login admin** pada project Laravel website Sekolah Dasar Islam.

### Prompt Utama (generate seluruh suite test login admin sekaligus)

```
Anda adalah Laravel testing expert yang sangat mahir dengan PHPUnit dan Laravel Dusk (default Laravel 11). Buatlah suite test lengkap untuk **halaman login admin** pada website Sekolah Dasar Islam yang menggunakan Laravel Breeze dengan custom login admin.

Fitur login admin yang sudah ada:
- Route khusus: GET /admin/login (middleware guest), POST /admin/login
- Custom view: resources/views/admin/auth/login.blade.php (tema Islami, Tailwind CSS)
- Kolom role di tabel users (enum 'admin','user' default 'user')
- Setelah login sukses: jika role 'admin' → redirect /admin/dashboard, jika bukan → kembali ke login dengan error "Akses hanya untuk admin"
- Validation: email required|email, password required
- Support "Remember Me" dan link forgot password (jika Breeze aktif)
- Middleware custom 'admin' untuk route dashboard dan admin area

Test yang wajib dicakup:
1. Feature Tests (PHPUnit - tests/Feature/Admin/Auth):
   - Guest akses GET /admin/login → status 200, render view login admin yang benar
   - User sudah login (admin) akses /admin/login → redirect ke /admin/dashboard
   - Submit POST /admin/login:
     - Data invalid (email kosong, password salah) → validation errors, session has errors, tetap di halaman login
     - Email/password benar tapi role bukan 'admin' → redirect kembali login dengan flash error "Akses hanya untuk admin"
     - Email/password benar dan role 'admin' → login sukses, authenticated, redirect /admin/dashboard, session has no errors
   - Test middleware role: akses /admin/dashboard tanpa login → redirect login, dengan user biasa → redirect login + error
2. View Tests:
   - Render view login: assertSee elemen penting (judul "Login Admin", form field email/password, tombol login hijau, logo, pesan error placeholder)
3. Browser Tests (Laravel Dusk - tests/Browser/Admin):
   - Instalasi Dusk jika perlu
   - Test form submission:
     - Invalid data → error message muncul di form (validation Tailwind red)
     - Valid non-admin → flash error muncul
     - Valid admin → redirect ke dashboard, lihat elemen dashboard (sidebar, kartu statistik)
   - Test responsif: viewport mobile → form tetap cantik dan bisa di-submit

Teknis:
- Gunakan PHPUnit dengan RefreshDatabase (SQLite in-memory)
- Factory untuk buat user dummy: admin (role 'admin') dan user biasa
- actingAs() untuk test authenticated
- AssertStatus(200/302), assertRedirect, assertSessionHasErrors, assertAuthenticatedAs, assertSee text Islami di view
- Storage fake jika ada (tidak perlu untuk login)
- Struktur folder: tests/Feature/Admin/Auth/LoginTest.php, tests/Browser/Admin/LoginTest.php

Output yang diharapkan:
- Instruksi setup Dusk (composer require --dev laravel/dusk, php artisan dusk:install)
- Kode lengkap semua file test (LoginFeatureTest.php, LoginDuskTest.php, dll.)
- Data dummy realistis (email 'admin@sd-islam.test', password 'password')
- Perintah jalankan: php artisan test --filter=Auth dan php artisan dusk --filter=Login
- Coverage tinggi untuk route login, controller auth, dan view rendering
- Test clean dan best practices Laravel testing
```

### Prompt Tambahan (jika ingin generate bertahap)

**1. Feature Tests (PHPUnit) – Access & Validation**
```
Buatlah feature test PHPUnit untuk route /admin/login: test guest dapat akses view login (200), submit invalid → validation errors, submit valid non-admin → flash error, submit valid admin → redirect dashboard dan authenticated.
```

**2. Feature Tests – Role Middleware**
```
Buatlah test untuk middleware role admin: akses /admin/dashboard tanpa login → redirect /admin/login, dengan user biasa → redirect login + error message.
```

**3. View Rendering Tests**
```
Buatlah test untuk view admin/auth/login.blade.php: visit /admin/login sebagai guest → assertSee elemen penting (logo sekolah, judul Islami, form field, tombol login hijau, link forgot password).
```

**4. Laravel Dusk – Form Submission**
```
Buatlah Laravel Dusk test untuk halaman login admin: isi form invalid → lihat error validation, isi valid non-admin → lihat flash error, isi valid admin → redirect dashboard dan lihat sidebar menu.
```

Gunakan **prompt utama** untuk suite paling lengkap sekaligus. Test ini akan memastikan halaman login admin aman (role check ketat), validation berfungsi, view render benar, dan pengalaman user (termasuk mobile) baik.

Setelah generate, jalankan:
```bash
php artisan test --filter=Auth
php artisan dusk --filter=Login
```

Ini melengkapi seluruh suite testing project Anda. Jika ingin tambahan (misalnya test forgot password atau 2FA), beri tahu saya!