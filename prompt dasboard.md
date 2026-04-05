Berikut adalah **prompt dashboard admin** yang siap Anda copy-paste ke AI code generator (ChatGPT, Claude, Grok, dll.) untuk menghasilkan kode dashboard admin Laravel yang lengkap dan terintegrasi dengan project website Sekolah Dasar Islam yang sudah kita bangun sebelumnya.

### Prompt Utama (generate seluruh dashboard admin sekaligus)

```
Anda adalah full-stack Laravel developer ahli dalam membuat dashboard admin yang modern dan user-friendly. Buatlah dashboard admin lengkap untuk website Sekolah Dasar Islam menggunakan Laravel 11, Blade Template, dan Tailwind CSS (style mirip Laravel Breeze/Jetstream).

Persyaratan utama:
- Gunakan authentication Laravel Breeze (sudah terinstall) dengan middleware 'auth'.
- Route dashboard di /admin/dashboard, dilindungi middleware auth.
- Buat layout admin terpisah (resources/views/layouts/admin.blade.php) yang berbeda dari layout frontend publik:
  - Sidebar kiri responsif (logo sekolah, menu: Dashboard, Berita, Galeri, Guru & Staf, Program, Pesan Kontak, Pendaftaran Siswa, Logout)
  - Topbar dengan nama admin dan foto profil
  - Main content area dengan background putih dan padding yang nyaman
  - Warna dominan: hijau tua (#1E5631) untuk sidebar dan aksen, hijau muda (#A6D8A6) untuk hover, emas (#D4AF37) untuk highlight
- Dashboard utama (/admin/dashboard) berisi:
  - Kartu statistik (card grid): Jumlah Berita, Jumlah Galeri, Jumlah Guru, Jumlah Program, Pesan Kontak Baru (belum dibaca), Pendaftaran Siswa Baru
  - Tabel ringkasan terbaru: 5 Berita terbaru, 5 Pendaftaran terbaru, 5 Pesan Kontak terbaru (dengan link ke halaman detail/CRUD)
  - Chart sederhana (gunakan Chart.js atau ApexCharts) untuk statistik bulanan pendaftaran siswa (dummy data dulu)
- Setiap menu sidebar mengarah ke halaman CRUD yang sudah ada (misalnya /admin/news, /admin/galleries, dll.)
- Tambahkan fitur kecil: tombol "Tandai semua pesan kontak sebagai dibaca"

Teknis:
- Buat AdminDashboardController dengan method index()
- View: resources/views/admin/dashboard.blade.php yang extend layout admin
- resources/views/admin/layouts/admin.blade.php
- resources/views/admin/components/sidebar.blade.php (opsional untuk reusable)
- Gunakan @auth dan @guest jika diperlukan
- Responsif mobile: sidebar collapse menjadi hamburger menu
- Gunakan ikon dari Heroicons atau Font Awesome (CDN)

Output yang diharapkan:
- Kode lengkap file layout admin (admin.blade.php)
- Kode lengkap sidebar component
- Kode lengkap dashboard.blade.php
- Kode AdminDashboardController
- Route tambahan di web.php (group prefix 'admin' dengan middleware auth)
- Kode JavaScript untuk chart sederhana (Chart.js)
- Instruksi cara mengintegrasikan:
  - Tambahkan route group admin
  - Link dari login Breeze ke /admin/dashboard setelah login berhasil (jika role admin)
  - Cara install Chart.js via npm atau CDN

Pastikan tampilan bersih, profesional, islami (hindari gambar yang tidak perlu, gunakan ornamen sederhana), dan mudah dikustomisasi lebih lanjut.
```

### Prompt Tambahan (jika ingin generate bertahap)

**1. Layout Admin + Sidebar**
```
Buatlah layout admin terpisah untuk dashboard Laravel menggunakan Blade dan Tailwind CSS. File: resources/views/layouts/admin.blade.php dengan sidebar kiri responsif (menu: Dashboard, Berita, Galeri, Guru, Program, Kontak, Pendaftaran, Logout), topbar dengan nama user, dan main content area. Gunakan warna hijau Islam (#1E5631, #A6D8A6, #D4AF37).
```

**2. Halaman Dashboard Utama**
```
Buatlah halaman dashboard admin di resources/views/admin/dashboard.blade.php yang extend layout admin. Tampilkan:
- 6 kartu statistik (jumlah berita, galeri, guru, program, pesan kontak baru, pendaftaran baru)
- Tabel 5 data terbaru untuk berita, pendaftaran, dan kontak
- Chart bulanan pendaftaran menggunakan Chart.js
Gunakan data dari controller (passing counts dan recent data).
```

**3. Controller & Route**
```
Buatlah AdminDashboardController di app/Http/Controllers/Admin dengan method index() yang mengambil statistik dari model (News::count(), Registration::where('new', true)->count(), dll.) dan recent data dengan latest()->take(5). Sertakan juga route group prefix 'admin' middleware auth di web.php.
```

Gunakan **prompt utama** untuk hasil paling lengkap sekaligus. Dashboard ini akan langsung nyambung dengan CRUD yang sudah Anda buat sebelumnya (tinggal tambahkan link di sidebar ke route CRUD masing-masing).

Jika ingin tambahan fitur (misalnya dark mode, notifikasi real-time, atau role-based access), beri tahu saya, saya refine promptnya lagi!