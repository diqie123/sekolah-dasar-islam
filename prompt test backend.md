Berikut adalah **prompt unit test backend yang siap Anda copy-paste** ke AI code generator (ChatGPT, Claude, Grok, dll.) untuk menghasilkan suite testing lengkap khusus **backend** Laravel pada project website Sekolah Dasar Islam (fokus pada models, controllers, form requests, mailables, dan logic bisnis).

### Prompt Utama (generate seluruh suite backend test sekaligus)

```
Anda adalah Laravel testing expert yang sangat mahir dengan PHPUnit (default Laravel 11). Buatlah suite test lengkap untuk **backend** website Sekolah Dasar Islam dengan fitur-fitur berikut:

Fitur backend yang sudah ada:
- Authentication admin (Laravel Breeze)
- CRUD Resource: News (Berita & Pengumuman), Galleries + GalleryImages (multiple upload), Teachers (Guru & Staf), Programs (Program Pendidikan & Ekstrakurikuler)
- Form handling publik: ContactController (pesan kontak), RegistrationController (pendaftaran siswa) dengan validasi dan kirim email
- Upload gambar dengan Intervention Image (resize thumbnail)
- Mailables untuk notifikasi kontak dan pendaftaran
- Database SQLite (untuk development & testing)

Test yang wajib dicakup (kombinasi unit test & feature test):
1. Unit Tests (tests/Unit):
   - Model tests: News, Gallery, GalleryImage, Teacher, Program, Contact, Registration
     - Test fillable/guarded, casts (enum, date), soft deletes
     - Test relationships (Gallery hasMany GalleryImage, dll.)
     - Test accessor/mutator jika ada (misalnya slug otomatis)
2. Form Request Validation Tests:
   - StoreRequest & UpdateRequest untuk setiap CRUD (NewsRequest, GalleryRequest, dll.)
   - ContactRequest & RegistrationRequest
     - Test rules: data valid lolos, data invalid kembalikan errors spesifik (required, email, unique, file image, dll.)
3. Feature Tests (tests/Feature):
   - Admin CRUD Controllers (di folder Admin):
     - Unauthorized (redirect login)
     - Index (pagination, view data)
     - Store (valid/invalid data, upload gambar fake, redirect + flash)
     - Update & Destroy (termasuk soft delete)
     - Test Storage fake untuk upload gambar & resize
   - Public Controllers: ContactController@store & RegistrationController@store
     - Valid data → simpan DB + kirim email
     - Invalid data → validation errors
   - Mailables: Test content, subject, recipient, dan assertMailSent/assertQueued
   - Authentication: login admin sukses/gagal, middleware auth di route admin

Teknis:
- Gunakan PHPUnit (bukan Pest).
- Trait RefreshDatabase (kompatibel SQLite in-memory).
- Factory untuk data dummy realistis (nama Islami, program "Tahfizh Al-Qur'an", dll.).
- Storage::fake('public') untuk test upload gambar.
- AssertDatabaseHas/Count/Missing, assertRedirect, assertSessionHasErrors, assertMailSent.
- Struktur folder: tests/Unit/Models, tests/Unit/Requests, tests/Feature/Admin, tests/Feature/Public, tests/Feature/Mail
- Coverage tinggi untuk controller, model, dan request utama.

Output yang diharapkan:
- Kode lengkap semua file test (urutkan per kategori)
- Instruksi setup:
  - php artisan test
  - Konfigurasi .env.testing untuk SQLite in-memory dan mail driver 'log'
  - Pastikan Intervention Image terinstall untuk test upload
- Test harus bersih, mengikuti best practices Laravel testing, dan langsung bisa dijalankan.
```

### Prompt Tambahan (jika ingin generate bertahap)

**1. Model Unit Tests**
```
Buatlah unit test lengkap untuk semua Model backend Laravel (News, Gallery, GalleryImage, Teacher, Program, Contact, Registration). Test fillable, casts, relationships, soft deletes, dan accessor jika ada menggunakan PHPUnit dan RefreshDatabase.
```

**2. Form Request Validation Tests**
```
Buatlah test untuk semua Form Request backend: NewsRequest, GalleryRequest, TeacherRequest, ProgramRequest, ContactRequest, RegistrationRequest. Test data valid lolos, data invalid kembalikan errors spesifik (assertSessionHasErrors dengan key field).
```

**3. Feature Tests CRUD Admin**
```
Buatlah feature test PHPUnit untuk semua Admin CRUD Controller (NewsController, GalleryController, TeacherController, ProgramController). Test unauthorized, index, store (dengan fake upload gambar), update, destroy. Gunakan actingAs admin dan Storage::fake.
```

**4. Feature Tests Public Form + Mail**
```
Buatlah feature test untuk ContactController@store dan RegistrationController@store: test simpan data, validasi, dan email terkirim (assertMailSent). Sertakan test Mailables secara terpisah (content, recipient).
```

**5. Authentication & Middleware Tests**
```
Buatlah feature test untuk authentication admin: login sukses/gagal, middleware auth pada route admin (redirect login jika unauth), dan logout.
```

Gunakan **prompt utama** untuk suite backend paling lengkap sekaligus. Test ini akan melengkapi test frontend yang sudah Anda punya sebelumnya, sehingga project memiliki coverage backend yang solid.

Setelah generate, jalankan:
```bash
php artisan test --filter=Feature/Admin   # contoh filter kategori
php artisan test                         # semua test
```

Jika ingin tambahan (misalnya test untuk queue email, policy authorization, atau service class), beri tahu saya, saya refine lagi!