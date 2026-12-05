# Dafélo

Website review produk **Dafélo**, minuman mango yogurt. Pengunjung dapat melihat menu, membaca ulasan, dan (setelah login) menulis ulasan beserta rating. Admin mengelola varian produk dan memoderasi ulasan.

Proyek ini dibuat untuk tugas UAS mata kuliah **Pemrograman Berbasis Web**.

> Tidak ada fitur pemesanan atau pembayaran. Fokus website ini adalah ulasan produk.

## Produk

Empat rasa dalam tiga kemasan:

| Rasa | Kemasan |
|------|---------|
| Original (mangga + yogurt) | P (Pouch) |
| Green Tea | S (Small) |
| Coconut | L (Large) |
| Tea | |

> Harga, deskripsi, dan ulasan di seeder adalah **data contoh** untuk keperluan demo, bukan data resmi.

## Fitur

**Pengunjung (tamu)**
- Beranda dengan varian unggulan, ulasan terbaru, dan statistik rating
- Menu varian dan halaman detail (pilihan kemasan P/S/L, gambar dan harga berganti)
- Membaca ulasan setiap varian
- Halaman Tentang dan Kontak
- Daftar dan login

**Pengguna terdaftar**
- Menulis ulasan (rating 1–5 dan komentar), satu ulasan per varian
- Mengedit dan menghapus ulasan sendiri
- Halaman Ulasan Saya
- Mengedit profil

**Admin**
- Dashboard (jumlah data dan ulasan terbaru)
- CRUD varian, termasuk unggah gambar dan pengaturan status aktif/nonaktif
- Moderasi ulasan: sembunyikan, tampilkan, hapus, dengan filter status
- Admin tidak dapat menulis ulasan

Aturan penting:
- Rating varian adalah rata-rata ulasan berstatus tampil dan dihitung ulang otomatis.
- Ulasan yang disembunyikan tidak tampil di detail varian dan tidak dihitung ke rating.
- Varian nonaktif tidak tampil untuk publik dan tidak dapat diulas.
- Menghapus varian ikut menghapus ulasannya.

## Teknologi

- PHP 8.4, Laravel, Laravel Breeze (Blade + Alpine.js)
- MariaDB (pengembangan), SQLite memori (pengujian)
- Tailwind CSS v3 dan Vite (untuk halaman bawaan Breeze)
- CSS buatan sendiri di `public/css/` untuk seluruh halaman Dafélo
- Grafik dan ikon berupa SVG, tanpa paket JavaScript tambahan

## Instalasi

Prasyarat: PHP 8.4, Composer, Node.js dan npm, serta MariaDB/MySQL.

```bash
git clone https://github.com/AzkalGit/dafelo.git
cd dafelo

composer install
npm install

cp .env.example .env
php artisan key:generate
```

Buat database kosong, lalu sesuaikan `.env`:

```env
DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dafelo
DB_USERNAME=dafelo_user
DB_PASSWORD=isi_kata_sandi_anda
```

Migrasi, data contoh, dan tautan penyimpanan gambar:

```bash
php artisan migrate --seed
php artisan storage:link
```

Jalankan aplikasi di dua terminal:

```bash
# terminal 1
npm run dev

# terminal 2
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Akun contoh

Seeder membuat satu akun admin dan beberapa akun pengguna untuk demo lokal. Email dan kata sandinya dapat dilihat di `database/seeders/DatabaseSeeder.php`. Akun ini hanya untuk lingkungan lokal, jangan dipakai di server publik.

## Pengujian

```bash
php artisan test
```

Pengujian otomatis memakai SQLite memori dan mencakup autentikasi, peran dan otorisasi, ulasan, CRUD varian, moderasi, serta tampilan halaman.

## Struktur singkat

```
app/
  Http/Controllers/        controller publik
  Http/Controllers/Admin/  controller panel admin
  Http/Requests/           validasi (FormRequest)
  Models/                  User, Variant, Review
  Policies/                otorisasi per model
database/
  migrations/ seeders/     skema, data contoh, gambar varian
public/css/                dafelo.css, beranda.css, menu.css, detail.css, ...
resources/views/           halaman Blade (publik, auth, admin)
routes/web.php             seluruh rute
tests/Feature/             pengujian
```

## Tim

| Nama | Peran |
|------|-------|
| [M. Azkal Azkia] | Pengembangan web |
| [Hilma Nabila] | [Laporan dan tester] |
| [M. Dwi Furqan] | [Pemimpin dan ide konsep] |

## Lisensi

Proyek ini dibuat untuk keperluan akademik.
