Berikut adalah **prompt unit test yang siap Anda copy-paste** ke AI code generator (ChatGPT, Claude, Grok, dll.) untuk menghasilkan suite unit test dan feature test lengkap Laravel untuk project website Sekolah Dasar Islam yang sudah kita bangun sebelumnya.

### Prompt Utama (generate seluruh suite test sekaligus)

```
Anda adalah seorang Laravel testing expert yang sangat mahir menggunakan PHPUnit (default Laravel 11). Buatlah suite test lengkap (unit test + feature test) untuk project website Sekolah Dasar Islam dengan fitur-fitur berikut:

Fitur yang sudah ada:
- Authentication admin (Laravel Breeze)
- CRUD: News (Berita), Galleries + GalleryImages, Teachers (Guru), Programs
- Form handling: Contact (pesan kontak), Registration (pendaftaran siswa) dengan validasi dan kirim email
- Dashboard admin dengan statistik
- Database SQLite (untuk development dan testing)

Test yang wajib dicakup:
1. Model tests:
   - News, Gallery, GalleryImage, Teacher, Program, Contact, Registration
   - Test fillable, casts (enum, date), soft deletes, relationships (misalnya Gallery hasMany GalleryImage)
2. Form Request validation tests:
   - Store/Update request untuk setiap CRUD
   - ContactRequest, RegistrationRequest (pastikan rule validasi seperti required, email, unique slug, dll. gagal dengan data invalid)
3. Feature tests untuk Controller:
   - Admin CRUD (NewsController, GalleryController, TeacherController, ProgramController):
     - Unauthorized access (redirect ke login)
     - Index, create, store, edit, update, destroy (dengan data valid/invalid)
     - Test pagination, redirect setelah sukses, flash message
   - Public controller: ContactController@store dan RegistrationController@store (test email terkirim, data tersimpan)
   - AdminDashboardController@index (test statistik count benar)
4. Mail tests:
   - Test mailable untuk ContactMail dan RegistrationMail (assert content, to, subject, dan bahwa email queued/sent)
5. Route tests:
   - Test semua route publik dan admin (200 OK, redirect jika unauth)
6. Authentication tests:
   - Login sukses/gagal, redirect ke /admin/dashboard untuk admin, logout

Teknis:
- Gunakan PHPUnit default Laravel (bukan Pest).
- Gunakan trait RefreshDatabase untuk setiap test (kompatibel SQLite in-memory).
- Factory untuk seeding data dummy di test.
- Assert database has/count, assertRedirect, assertSessionHasErrors, assertMailSent, dll.
- Buat folder tests/Feature/Admin, tests/Feature/Public, tests/Unit/Models
- Test upload gambar dengan fake storage (Storage::fake('public'))

Output yang diharapkan:
- Kode lengkap semua file test (urutkan per kategori: ModelTest, FormRequestTest, Feature CRUD, MailTest, dll.)
- Instruksi setup testing:
  - php artisan test
  - Konfigurasi .env.testing (jika perlu gunakan SQLite in-memory)
  - Pastikan package intervention/image sudah ada untuk test upload
- Coverage minimal 80% untuk controller dan model utama
- Test harus realistis dengan data Islami (nama guru seperti "Ust. Ahmad", program "Tahfizh Al-Qur'an", dll.)

Pastikan test clean, mengikuti best practices Laravel testing, dan mudah dijalankan di project yang sudah ada.
```

### Prompt Tambahan (jika ingin generate bertahap)

**1. Model & Factory Tests**
```
Buatlah unit test lengkap untuk semua Model Laravel di project SD Islam (News, Gallery, GalleryImage, Teacher, Program, Contact, Registration). Test fillable, casts, relationships, dan soft deletes menggunakan PHPUnit dan RefreshDatabase.
```

**2. Form Request Validation Tests**
```
Buatlah test untuk semua Form Request validation (NewsRequest, GalleryRequest, TeacherRequest, ProgramRequest, ContactRequest, RegistrationRequest). Test bahwa rule validasi bekerja: data valid lolos, data invalid kembalikan errors (required, unique, email, dll.).
```

**3. Feature Tests CRUD Admin**
```
Buatlah feature test PHPUnit untuk Admin CRUD Controller (NewsController, GalleryController, TeacherController, ProgramController). Test unauthorized access, index, store (dengan upload gambar fake), update, destroy. Gunakan actingAs admin user dan RefreshDatabase.
```

**4. Tests untuk Form Kontak & Pendaftaran + Mail**
```
Buatlah feature test untuk ContactController@store dan RegistrationController@store: test data tersimpan, validasi gagal, dan email notifikasi terkirim (assertMailSent). Sertakan juga test untuk Mailables (content dan recipient).
```

**5. Dashboard & Auth Tests**
```
Buatlah feature test untuk AdminDashboardController@index (statistik count benar) dan test authentication (login sukses/gagal, redirect ke dashboard hanya untuk admin, logout).
```

Gunakan **prompt utama** jika ingin suite test lengkap sekaligus – hasilnya akan langsung bisa Anda letakkan di folder `tests/` project Laravel Anda.

Setelah test di-generate, jalankan:
```bash
php artisan test
```
atau
```bash
php artisan test --coverage
```

Jika ingin tambahan (misalnya integration dengan GitHub Actions atau coverage HTML), beri tahu saya, saya sesuaikan promptnya lagi!