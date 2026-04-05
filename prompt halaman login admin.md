Berikut adalah **prompt siap copy-paste** yang bisa Anda gunakan ke AI code generator (ChatGPT, Claude, Grok, dll.) untuk menghasilkan kode **halaman login admin** yang terintegrasi dengan project Laravel website Sekolah Dasar Islam (menggunakan Laravel Breeze untuk auth, Blade + Tailwind CSS).

### Prompt Utama (generate halaman login admin lengkap sekaligus)

```
Anda adalah full-stack Laravel developer ahli dalam authentication dan desain UI. Buatlah halaman login khusus untuk admin pada website Sekolah Dasar Islam menggunakan Laravel 11, Laravel Breeze (sudah terinstall dengan Blade + Tailwind), dan Tailwind CSS.

Persyaratan:
- Gunakan guard default Laravel Breeze, tapi buat route dan view login terpisah untuk admin di /admin/login (agar terpisah dari login publik jika ada).
- Setelah login sukses (dan role 'admin'), redirect ke /admin/dashboard.
- Jika user bukan admin, redirect kembali ke login dengan error "Akses hanya untuk admin".
- Tampilan harus sesuai tema website: ramah, islami, profesional.
  - Warna dominan: hijau tua (#1E5631), hijau muda (#A6D8A6), emas (#D4AF37), background putih/abu sangat muda
  - Font: Poppins untuk heading, Nunito untuk body
  - Background: gambar subtle anak-anak muslim belajar atau ornamen kaligrafi islami sederhana (tidak ada makhluk hidup di ornamen)
  - Logo sekolah di atas form
  - Judul: "Login Admin SD Islam [Nama Sekolah]"
  - Form: email, password, remember me, link "Lupa Password?" (jika Breeze sudah support)
  - Tombol login dengan warna hijau tua dan hover effect
  - Pesan error validation cantik dengan Tailwind
- Responsif mobile-first
- Gunakan elemen Breeze yang ada (AuthenticatedSessionController) tapi override view dan route jika perlu

Teknis:
- Buat route khusus di routes/web.php: group prefix 'admin' untuk login, dengan middleware guest
- Custom view: resources/views/admin/auth/login.blade.php yang extend layout sederhana atau mirip Breeze tapi tema Islami
- Jika perlu, override Fortify atau Breeze view path di config/fortify.php atau provider
- Tambahkan role check di AuthenticatedSessionController atau middleware custom
- Gunakan @error Blade directive untuk validation errors

Output yang diharapkan:
- Kode lengkap file view login admin (login.blade.php di folder admin/auth)
- Kode route tambahan di web.php untuk /admin/login, /admin/logout
- Kode middleware atau modifikasi controller untuk role check (hanya role 'admin' boleh akses dashboard)
- Kode layout sederhana jika diperlukan (admin-auth.blade.php)
- CSS Tailwind tambahan jika butuh custom class
- Instruksi integrasi:
  - Cara override view Breeze ke custom admin login
  - Tambahkan kolom role di users migration (enum 'admin','user')
  - Set redirect setelah login berdasarkan role
  - Test manual: login dengan user biasa → error, admin → dashboard

Pastikan tampilan bersih, modern, islami (ornamen arabesque subtle, ikon masjid sederhana), dan mudah dikustomisasi.
```

### Prompt Tambahan (jika ingin generate bertahap)

**1. View Login Admin Saja**
```
Buatlah custom Blade view untuk login admin di resources/views/admin/auth/login.blade.php menggunakan Tailwind CSS. Tema Islami dengan warna hijau (#1E5631, #A6D8A6, #D4AF37), background ornamen kaligrafi subtle, logo sekolah, form email/password/remember, tombol login hijau, dan pesan error validation.
```

**2. Route & Role Check**
```
Buatlah route khusus login admin di Laravel (/admin/login) menggunakan Breeze/Fortify, dengan middleware guest. Tambahkan role check: setelah login, jika role bukan 'admin' → redirect kembali dengan error. Redirect admin ke /admin/dashboard.
```

**3. Middleware Custom untuk Admin**
```
Buatlah middleware custom 'admin' di Laravel yang check auth()->user()->role === 'admin', jika tidak redirect ke /admin/login dengan error. Daftarkan middleware dan gunakan di route group admin.
```

Gunakan **prompt utama** untuk hasil paling lengkap sekaligus – ini akan membuat login admin yang terpisah, aman, dan sesuai tema website Anda.

Setelah generate, Anda tinggal:
1. Tambahkan kolom `role` di tabel users jika belum ada.
2. Sesuaikan redirect di `RouteServiceProvider` atau controller.
3. Test dengan user admin dan non-admin.

Jika ingin login admin pakai guard terpisah (multi-auth) atau tambahan fitur (2FA, CAPTCHA), beri tahu saya, saya refine promptnya!