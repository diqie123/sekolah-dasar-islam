Berikut adalah **prompt database yang siap Anda copy-paste** ke AI code generator (ChatGPT, Claude, Grok, dll.) untuk menghasilkan kode migrations Laravel yang kompatibel dengan **SQLite** (cocok untuk percobaan/development).

### Prompt Utama (generate semua migrations + setup SQLite sekaligus)

```
Anda adalah seorang Laravel expert yang sangat paham database. Buatlah semua migration Laravel 11 untuk website Sekolah Dasar Islam dengan struktur database yang mendukung fitur-fitur berikut. Karena ini hanya untuk percobaan, gunakan SQLite sebagai database (pastikan migration kompatibel dengan SQLite: hindari fitur MySQL-only seperti full-text search atau certain index types).

Tabel-tabel yang wajib dibuat:
1. users (default dari Laravel auth, tambahkan kolom role enum('admin','user') default 'user')
2. news (berita & pengumuman): 
   - title (string)
   - slug (string, unique)
   - content (longText)
   - featured_image (string, nullable)
   - published_at (timestamp, nullable)
   - status (enum: 'draft','published') default 'draft'
3. galleries (kategori galeri):
   - title (string)
   - description (text, nullable)
   - category (string, nullable)
4. gallery_images (multiple images per galeri, polymorphic atau separate table):
   - gallery_id (foreignId)
   - image_path (string)
   - caption (string, nullable)
5. teachers (guru & staf):
   - name (string)
   - position (string)
   - photo (string, nullable)
   - short_bio (text, nullable)
   - subject (string, nullable)
6. programs (program pendidikan & ekstrakurikuler):
   - name (string)
   - description (text)
   - icon_or_image (string, nullable)
   - category (string, contoh: 'Akademik','Tahfizh','Hadroh','Pramuka Islami')
7. contacts (pesan kontak):
   - name, email, phone, subject, message (text)
8. registrations (pendaftaran siswa):
   - full_name, nickname, birthplace, birthdate (date), gender (enum: 'Laki-laki','Perempuan'), address (text), parent_name, parent_phone, desired_class (string), additional_message (text, nullable)

Tambahan teknis:
- Semua tabel wajib punya timestamps() dan softDeletes().
- Gunakan foreignId()->constrained()->cascadeOnDelete() jika ada relasi.
- Index yang diperlukan: slug di news, name di teachers/programs.
- Hindari tipe data atau constraint yang tidak didukung SQLite (misalnya jangan gunakan JSON jika tidak perlu, atau full-text index).
- Buat migration terpisah per tabel dengan nama yang jelas (contoh: create_news_table).

Output yang diharapkan:
- Kode lengkap semua file migration (urutkan sesuai dependency, misalnya users dulu)
- Kode Model Eloquent untuk setiap tabel (dengan fillable, casts untuk enum/date, dan relationships jika ada, seperti Gallery hasMany GalleryImage)
- Factory untuk setiap model (minimal 5–10 data dummy per tabel)
- DatabaseSeeder yang memanggil semua factory
- Instruksi setup SQLite di Laravel:
  - Cara membuat file database.sqlite
  - Konfigurasi .env (DB_CONNECTION=sqlite, hapus DB_HOST dll, DB_DATABASE=/absolute/path/to/database.sqlite)
  - Perintah yang harus dijalankan: php artisan migrate --seed
- Catatan jika ada perbedaan SQLite vs MySQL yang perlu diperhatikan saat nanti pindah ke production

Pastikan kode clean, mengikuti best practices Laravel, dan langsung bisa dijalankan di project Laravel baru untuk testing.
```

### Prompt Tambahan (jika ingin generate per tabel agar lebih terkontrol)

**1. Setup SQLite + Users Table**
```
Buatlah migration untuk tabel users default Laravel, tambahkan kolom role enum('admin','user'). Sertakan juga instruksi lengkap setup database SQLite di Laravel untuk development/percobaan (buat file sqlite, konfigurasi .env, perintah migrate).
```

**2. Migration Berita & Galeri**
```
Buatlah dua migration Laravel yang kompatibel SQLite:
1. create_news_table: kolom title, slug (unique), content (longText), featured_image, published_at, status enum.
2. create_galleries_table dan create_gallery_images_table dengan relasi hasMany.
Sertakan index yang diperlukan dan softDeletes.
```

**3. Migration Guru, Program, Kontak, & Pendaftaran**
```
Buatlah migration Laravel untuk:
- teachers (name, position, photo, short_bio, subject)
- programs (name, description, icon_or_image, category)
- contacts (form kontak)
- registrations (form pendaftaran siswa lengkap)
Semua dengan timestamps, softDeletes, dan kompatibel SQLite.
```

**4. Factory & Seeder**
```
Buatlah Factory Laravel untuk semua model (users, news, galleries, gallery_images, teachers, programs, contacts, registrations) dengan data dummy yang realistis untuk website SD Islam. Kemudian buat DatabaseSeeder yang menjalankan semua factory (minimal 5–10 record per tabel).
```

Gunakan **prompt utama** jika ingin semua sekaligus, atau prompt tambahan jika ingin bertahap. Setelah migration di-generate, cukup:

1. Buat file `database/database.sqlite` (bisa dengan command `touch database/database.sqlite`)
2. Ubah `.env`:
   ```
   DB_CONNECTION=sqlite
   # DB_HOST=127.0.0.1
   # DB_PORT=3306
   # DB_DATABASE=laravel
   # DB_USERNAME=root
   # DB_PASSWORD=
   DB_DATABASE=/path/ke/project/database/database.sqlite
   ```
3. Jalankan `php artisan migrate --seed`

Nanti saat production, tinggal ganti ke MySQL/PostgreSQL tanpa ubah migration (kebanyakan kompatibel).

Jika butuh modifikasi (misalnya tambah tabel lain atau relasi spesifik), beri tahu saya ya!