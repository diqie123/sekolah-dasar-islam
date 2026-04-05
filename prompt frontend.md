Berikut adalah **prompt frontend yang siap Anda copy-paste** ke AI code generator (seperti ChatGPT, Claude, atau Grok) untuk menghasilkan kode frontend website Sekolah Dasar Islam berbasis Laravel (dengan Blade + Tailwind CSS atau Bootstrap).

### Prompt Utama (untuk satu kali generate seluruh struktur frontend)

```
Anda adalah seorang full-stack developer Laravel yang ahli dalam frontend modern. Buatlah template frontend lengkap untuk website Sekolah Dasar Islam (SD Islam) menggunakan Laravel Blade dan Tailwind CSS (Laravel Breeze atau Jetstream style). Website harus memiliki tampilan yang ramah anak, islami, profesional, responsif (mobile-first), dan menggunakan warna dominan hijau tua (#1E5631), hijau muda (#A6D8A6), putih, serta aksen emas (#D4AF37).

Struktur halaman yang wajib ada:
1. Layout utama (app.blade.php) dengan:
   - Navbar responsif (logo sekolah kiri, menu tengah, tombol "Pendaftaran" kanan)
   - Hero section di homepage
   - Footer lengkap (alamat, kontak, link cepat, sosial media, copyright)

2. Halaman-halaman berikut (buat file Blade terpisah dan route sederhana):
   - Home (welcome.blade.php)
   - Tentang Kami (profil.blade.php)
   - Program Pendidikan (program.blade.php)
   - Guru & Staf (guru.blade.php)
   - Galeri (galeri.blade.php)
   - Berita & Pengumuman (berita.blade.php)
   - Kontak & Pendaftaran (kontak.blade.php)

Desain dan konten spesifik:
- Gunakan font Google yang elegan tapi mudah dibaca anak (contoh: Poppins untuk heading, Nunito untuk body).
- Hero section: background gambar anak-anak muslim berpakaian rapi sedang belajar di kelas dengan overlay hijau gelap, judul besar "SD Islam [Al Azhar]" dan sub-judul "Mencetak Generasi Qur'ani yang Berakhlakul Karimah".
- Setiap halaman memiliki breadcrumb.
- Gunakan card-grid yang cantik untuk menampilkan program, guru, berita, dan galeri.
- Elemen islami: gunakan ikon kaligrafi sederhana, ornamen arabesque subtle di section header, gambar anak-anak berkerudung dan berkopiah, tidak ada gambar makhluk hidup di ornamen.
- Galeri menggunakan grid masonry atau lightbox sederhana.
- Form kontak dan pendaftaran sederhana (nama, email, telepon, pesan, kelas yang dituju).
- Tambahkan section "Visi & Misi", "Fasilitas Sekolah", "Ekstrakurikuler" (Tahfizh, Hadroh, Pramuka Islami, dll).

Output yang diharapkan:
- Kode lengkap file app.blade.php
- Kode setiap halaman Blade yang di-extend dari layout
- File CSS Tailwind tambahan jika diperlukan
- Route sederhana di web.php untuk semua halaman
- Penjelasan singkat cara menambahkannya ke project Laravel yang sudah ada

Pastikan kode bersih, modern, dan mudah dikustomisasi lebih lanjut.
```

### Prompt Tambahan (jika ingin generate per bagian)

Jika Anda ingin generate satu per satu agar lebih terkontrol:

**Untuk Layout + Navbar + Footer:**
```
Buatlah file layout utama app.blade.php untuk website SD Islam menggunakan Laravel Blade dan Tailwind CSS. Sertakan navbar responsif dengan logo, menu (Home, Tentang, Program, Guru, Galeri, Berita, Kontak), tombol Pendaftaran, dan footer lengkap dengan kolom alamat, kontak, link cepat, dan sosial media. Gunakan palet warna hijau Islam (#1E5631, #A6D8A6, #D4AF37).
```

**Untuk Hero Homepage:**
```
Buatlah hero section untuk homepage website SD Islam dengan Tailwind CSS: background gambar anak-anak muslim sedang belajar, overlay hijau gelap, teks besar "SD Islam [Nama Sekolah]" dan motto islami, serta tombol "Lihat Program" dan "Pendaftaran".
```

Anda tinggal ganti "[Nama Sekolah]" dengan nama sekolah yang sebenarnya saat memakai prompt.

Prompt di atas sudah sangat spesifik sehingga hasilnya akan langsung bisa Anda integrasikan ke project Laravel Anda. Selamat mencoba! Jika butuh modifikasi prompt atau bantuan integrasi, beri tahu saya.