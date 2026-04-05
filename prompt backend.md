Berikut adalah **prompt backend yang siap Anda copy-paste** ke AI code generator (ChatGPT, Claude, Grok, dll.) untuk menghasilkan kode backend Laravel yang lengkap dan terintegrasi dengan frontend website Sekolah Dasar Islam yang sudah kita rencanakan sebelumnya.

### Prompt Utama (untuk generate seluruh backend sekaligus)

```
Anda adalah seorang full-stack Laravel developer yang sangat ahli di backend. Buatlah backend lengkap untuk website Sekolah Dasar Islam menggunakan Laravel 11 (atau versi terbaru) dengan struktur yang bersih, modern, dan mudah dikembangkan.

Fitur backend yang wajib ada:
1. Authentication untuk admin (gunakan Laravel Breeze atau Fortify + Sanctum jika butuh API). Admin bisa login ke dashboard (/admin).
2. CRUD lengkap untuk:
   - Berita & Pengumuman (title, slug, content, featured_image, published_at, status)
   - Galeri Foto (title, description, category, multiple images upload)
   - Guru & Staf (name, position, photo, short_bio, subject)
   - Program Pendidikan / Ekstrakurikuler (name, description, icon/image, category seperti Akademik, Tahfizh, Hadroh, Pramuka Islami)
3. Form handling:
   - Kontak (nama, email, telepon, subjek, pesan) → simpan ke database dan kirim email notifikasi ke admin
   - Pendaftaran Siswa (nama lengkap, nama panggilan, tempat/tanggal lahir, jenis kelamin, alamat, nama orang tua, telepon, kelas yang dituju, pesan tambahan) → simpan ke database dan kirim email konfirmasi ke orang tua + notifikasi ke admin
4. Dashboard admin sederhana dengan statistik (jumlah berita, galeri, pendaftaran baru, pesan kontak).

Teknis:
- Gunakan Eloquent models dengan soft deletes.
- Migrations lengkap dengan timestamps dan softDeletes.
- Controllers: Resource controllers untuk CRUD, serta controller khusus untuk ContactController dan RegistrationController.
- Validation rules yang ketat di request form (buat Form Request classes).
- Upload gambar menggunakan Laravel Storage (public disk) dengan intervention/image untuk resize thumbnail.
- Kirim email menggunakan Mailables (buat mailable untuk notifikasi kontak dan pendaftaran).
- Routes: web routes publik untuk frontend (menampilkan data), admin routes dengan middleware auth dan prefix 'admin'.
- Factory dan Seeder untuk data dummy (minimal 5 berita, 10 galeri, 8 guru, 6 program, 3 pendaftaran dummy).
- Gunakan pagination di index admin dan frontend.

Struktur folder:
- app/Models
- app/Http/Controllers/Admin
- app/Http/Controllers (untuk frontend)
- app/Http/Requests
- app/Mail
- database/migrations
- database/factories
- database/seeders
- routes/web.php

Output yang diharapkan:
- Kode lengkap semua migration
- Kode semua Model dengan fillable, relationships jika perlu
- Kode semua Form Request validation
- Kode semua Controller (Admin dan Frontend)
- Kode Mailables
- Kode routes di web.php (termasuk group admin)
- Kode Seeder dan Factory
- Penjelasan langkah-langkah setup:
  - Install package yang dibutuhkan (breeze, intervention/image, dll.)
  - Jalankan migration & seeder
  - Konfigurasi .env untuk mail
  - Cara menambah menu admin di frontend (jika perlu)

Pastikan kode mengikuti best practices Laravel: clean code, naming convention, dan mudah diintegrasikan dengan frontend Blade + Tailwind yang sudah ada.
```

### Prompt Tambahan (jika ingin generate per modul agar lebih terkontrol)

**1. Authentication + Dashboard Admin**
```
Buatlah sistem authentication admin menggunakan Laravel Breeze untuk website SD Islam. Sertakan dashboard admin sederhana di /admin/dashboard dengan statistik (jumlah berita, galeri, guru, program, pendaftaran baru, pesan kontak). Gunakan middleware auth dan route group prefix 'admin'.
```

**2. CRUD Berita & Pengumuman**
```
Buatlah CRUD lengkap untuk Berita & Pengumuman di Laravel: migration, model, factory, seeder (5 data dummy), form request validation, resource controller di folder Admin, routes admin, serta controller frontend untuk menampilkan list dan detail berita dengan pagination.
```

**3. Upload Galeri Foto (multiple images)**
```
Buatlah fitur galeri foto dengan multiple image upload di Laravel. Migration untuk tabel galleries dan gallery_images, model dengan relationship, controller admin untuk CRUD, penyimpanan menggunakan Storage dan resize thumbnail dengan intervention/image.
```

**4. Form Pendaftaran & Kontak + Email**
```
Buatlah dua fitur form di Laravel: 
1. Kontak (nama, email, telepon, subjek, pesan)
2. Pendaftaran Siswa (nama lengkap, nama panggilan, ttl, jenis kelamin, alamat, nama ortu, telepon, kelas dituju, pesan)
Simpan ke database, buat migration & model, controller dengan validation, serta kirim email notifikasi ke admin dan konfirmasi ke user menggunakan Mailables.
```

Gunakan prompt utama jika ingin hasil lengkap sekaligus, atau prompt tambahan jika ingin bertahap. Setelah kode di-generate, Anda tinggal integrasikan ke project Laravel yang sama dengan frontend sebelumnya.

Jika ada bagian tertentu yang ingin lebih detail (misalnya hanya pendaftaran atau integrasi dengan frontend), beri tahu saya, saya bantu refine promptnya!