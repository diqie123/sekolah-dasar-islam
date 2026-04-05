Berikut adalah **prompt unit test untuk database** yang siap Anda copy-paste ke AI code generator (ChatGPT, Claude, Grok, dll.) untuk menghasilkan suite testing lengkap yang fokus pada aspek **database** (models, relationships, factories, seeders, migrations, dan integritas data) di project Laravel website Sekolah Dasar Islam dengan SQLite.

### Prompt Utama (generate seluruh suite database test sekaligus)

```
Anda adalah Laravel testing expert yang sangat mahir dengan PHPUnit (default Laravel 11). Buatlah suite test lengkap yang fokus pada **database** untuk project website Sekolah Dasar Islam yang menggunakan SQLite untuk development/testing.

Tabel dan model yang sudah ada:
- users (dengan role enum)
- news (title, slug, content, featured_image, published_at, status enum)
- galleries (title, description, category)
- gallery_images (gallery_id foreign, image_path, caption) → relasi hasMany
- teachers (name, position, photo, short_bio, subject)
- programs (name, description, icon_or_image, category)
- contacts (nama, email, phone, subject, message)
- registrations (data pendaftaran siswa lengkap)

Fitur database:
- Semua tabel punya timestamps() dan softDeletes()
- Foreign key dengan constrained() dan cascadeOnDelete() jika ada
- Index pada slug, name, dll.
- Factory dan Seeder untuk data dummy

Test yang wajib dicakup:
1. Unit Tests untuk Models (tests/Unit/Models):
   - Test fillable/guarded attributes
   - Test casts (enum, date, nullable)
   - Test soft deletes (assertSoftDeleted, assertDeleted)
   - Test relationships:
     - Gallery hasMany GalleryImage
     - GalleryImage belongsTo Gallery
     - Lainnya jika ada relasi tambahan
   - Test accessor/mutator (misalnya slug otomatis dari title)
2. Unit Tests untuk Factories:
   - Test bahwa factory menghasilkan data valid dan realistis (nama Islami, program "Tahfizh Al-Qur'an", dll.)
   - Test state custom jika ada (misalnya published news)
3. Feature Tests untuk Database Integrity & Queries:
   - Test foreign key constraints (gagal insert jika parent tidak ada)
   - Test soft deletes cascade jika ada
   - Test scopes jika ada (misalnya News::published())
   - Test pagination dan query dasar (count, latest, where)
   - Test seeding: jalankan seeder → assertDatabaseCount dan assertDatabaseHas data spesifik
4. Migration Tests (opsional tapi direkomendasikan):
   - Test bahwa migration membuat tabel dengan kolom dan index yang benar (gunakan Schema::hasTable, Schema::hasColumn, Schema::hasIndex)

Teknis:
- Gunakan PHPUnit dengan trait RefreshDatabase (SQLite in-memory untuk cepat).
- Gunakan factory untuk create data dummy.
- AssertDatabaseHas/Count/Missing, assertSoftDeleted.
- Struktur folder: tests/Unit/Models, tests/Unit/Factories, tests/Feature/Database
- Data dummy harus realistis dan Islami (nama guru "Ust. Ahmad", program "Pramuka Islami")

Output yang diharapkan:
- Kode lengkap semua file test (urutkan per kategori: ModelTest, FactoryTest, DatabaseIntegrityTest, dll.)
- Instruksi setup:
  - Konfigurasi .env.testing untuk SQLite in-memory (:memory:)
  - Perintah: php artisan test --filter=Database
  - Pastikan migrate dan seed dijalankan di test setup
- Coverage tinggi untuk models dan relationships
- Test harus clean dan mengikuti best practices Laravel testing
```

### Prompt Tambahan (jika ingin generate bertahap)

**1. Model & Relationship Tests**
```
Buatlah unit test lengkap untuk semua Model database Laravel (News, Gallery, GalleryImage, Teacher, Program, Contact, Registration). Test fillable, casts, soft deletes, dan relationships (hasMany, belongsTo) menggunakan PHPUnit dan RefreshDatabase.
```

**2. Factory & Seeder Tests**
```
Buatlah test untuk semua Factory dan DatabaseSeeder: test bahwa factory create data valid, state custom berfungsi, dan setelah seed assertDatabaseHas data dummy realistis (contoh: 5 berita published, 8 guru).
```

**3. Database Integrity & Constraint Tests**
```
Buatlah feature test untuk integritas database: test foreign key constraint gagal jika data parent tidak ada, test soft deletes cascade, test index bekerja (query performance sederhana), dan test unique constraints (slug unique di news).
```

**4. Migration Schema Tests**
```
Buatlah test untuk memverifikasi semua migration: setelah migrate, check Schema::hasTable, hasColumn (tipe benar), hasIndex pada kolom yang di-index. Gunakan RefreshDatabase.
```

Gunakan **prompt utama** untuk hasil paling lengkap sekaligus. Test ini akan melengkapi test backend sebelumnya dengan fokus khusus pada keandalan dan integritas database (sangat penting saat menggunakan SQLite untuk percobaan dan nanti migrasi ke MySQL).

Setelah generate, jalankan:
```bash
php artisan test --filter=Model
# atau
php artisan test
```

Jika ingin tambahan (misalnya test untuk query complex atau polymorphic relations), beri tahu saya ya!