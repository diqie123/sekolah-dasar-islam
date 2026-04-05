Berikut adalah **prompt unit test untuk dashboard admin** yang siap Anda copy-paste ke AI code generator (ChatGPT, Claude, Grok, dll.) untuk menghasilkan suite testing lengkap khusus **dashboard admin** pada project Laravel website Sekolah Dasar Islam.

### Prompt Utama (generate seluruh suite dashboard test sekaligus)

```
Anda adalah Laravel testing expert yang sangat mahir dengan PHPUnit (default Laravel 11). Buatlah suite test lengkap untuk **dashboard admin** website Sekolah Dasar Islam yang sudah dibangun dengan Laravel Blade + Tailwind CSS.

Fitur dashboard admin yang sudah ada:
- Route: /admin/dashboard (dilindungi middleware auth)
- Layout terpisah: resources/views/layouts/admin.blade.php (sidebar, topbar, main content)
- Controller: AdminDashboardController@index()
- Konten dashboard:
  - Kartu statistik: jumlah Berita, Galeri, Guru, Program, Pesan Kontak baru, Pendaftaran Siswa baru
  - Tabel recent data: 5 Berita terbaru, 5 Pendaftaran terbaru, 5 Pesan Kontak terbaru (dengan link)
  - Chart sederhana (Chart.js) untuk statistik bulanan pendaftaran (data dari controller)
- Sidebar menu dan responsif (hamburger di mobile)
- Hanya user dengan role 'admin' yang bisa akses

Test yang wajib dicakup:
1. Feature Tests (tests/Feature/Admin/Dashboard):
   - Unauthorized access: guest → redirect ke login
   - Non-admin user (jika ada role) → forbidden atau redirect
   - Admin login sukses → akses dashboard (status 200)
   - Test data statistik benar: count dari model (News::count(), Registration::where('new',true)->count(), dll.)
   - Test recent data: latest()->take(5) ditampilkan di view (assertViewHas)
   - Test chart data: controller passing data JSON yang benar untuk Chart.js
2. View Tests (PHPUnit + Blade assertions):
   - Render layout admin: sidebar, topbar, kartu statistik, tabel recent, chart canvas terlihat
   - Test elemen penting muncul: assertSee text kartu, link menu sidebar, nama user di topbar
   - Test flash message jika ada
3. Authentication & Middleware Tests:
   - Middleware auth dan role admin bekerja dengan benar
   - Setelah login admin → redirect ke /admin/dashboard

Teknis:
- Gunakan PHPUnit dengan trait RefreshDatabase (SQLite in-memory).
- Factory untuk seeding data dummy realistis (5 berita, 10 pendaftaran, dll.)
- Gunakan actingAs($adminUser) untuk test authenticated
- AssertViewHas('counts', 'recentNews', dll.), assertSee text spesifik, assertStatus(200), assertRedirect
- Struktur folder: tests/Feature/Admin/DashboardTest.php (atau pisah file)
- Data dummy Islami (program "Tahfizh", nama "Ust. Ahmad")

Output yang diharapkan:
- Kode lengkap semua file test (DashboardAccessTest.php, DashboardContentTest.php, dll.)
- Instruksi setup:
  - php artisan test --filter=Dashboard
  - Pastikan factory dan seeder berjalan di test
  - Konfigurasi .env.testing untuk SQLite :memory:
- Coverage tinggi untuk AdminDashboardController dan view rendering
- Test harus clean, mengikuti best practices Laravel testing
```

### Prompt Tambahan (jika ingin generate bertahap)

**1. Access & Authentication Tests**
```
Buatlah feature test PHPUnit untuk akses dashboard admin: test guest redirect login, non-admin forbidden, admin sukses akses /admin/dashboard dengan status 200 dan redirect setelah login.
```

**2. Statistik & Data Tests**
```
Buatlah test untuk AdminDashboardController@index(): test statistik count benar (jumlah berita, guru, pendaftaran baru, dll.) dan recent data (latest 5) dipassing ke view dengan assertViewHas.
```

**3. View Rendering Tests**
```
Buatlah test untuk view dashboard.blade.php: setelah actingAs admin, visit /admin/dashboard → assertSee elemen penting (kartu statistik, tabel recent, chart canvas, sidebar menu, topbar nama user).
```

**4. Chart Data Tests**
```
Buatlah test khusus untuk data chart di dashboard: controller passing data bulanan pendaftaran yang benar (array atau JSON) dan assertViewHas('chartData') dengan struktur yang diharapkan.
```

Gunakan **prompt utama** untuk hasil paling lengkap sekaligus. Test ini akan fokus memastikan dashboard admin aman, data akurat, dan view render dengan benar.

Setelah generate, jalankan:
```bash
php artisan test --filter=Dashboard
```

Ini melengkapi suite test sebelumnya (backend, database, frontend). Jika ingin tambahan (misalnya test responsif dengan Dusk untuk dashboard), beri tahu saya ya!