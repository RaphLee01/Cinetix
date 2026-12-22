# Cinetix

Aplikasi pemesanan tiket bioskop berbasis web. Dibuat dengan Laravel sebagai tugas kelompok mata kuliah Pemrograman Berbasis Kerangka Kerja.

## Fitur

- Daftar film dengan pencarian judul dan filter status (sedang tayang / segera tayang), diurutkan berdasarkan rating
- Halaman detail film beserta jadwal tayang
- Registrasi, login, dan logout
- Pemesanan tiket (harus login). Pesanan baru berstatus `PENDING` dan stok kursi langsung berkurang
- Pembayaran: `PENDING` dapat menjadi `SUCCESS` (bayar) atau `FAILED` (batal). Saat `FAILED`, kursi dikembalikan dan total transaksi tetap tersimpan
- Status `SUCCESS` dan `FAILED` bersifat final dan tidak dapat diubah lagi
- E-ticket hanya tersedia untuk transaksi `SUCCESS`
- Ringkasan "Nilai Transaksi Berhasil" hanya menjumlahkan transaksi `SUCCESS`
- Dua peran: `admin` melihat semua transaksi, `user` hanya melihat transaksi miliknya sendiri

## Teknologi

- PHP 8.3 atau lebih baru
- Laravel 13
- MySQL (lewat Laragon)
- Blade untuk tampilan. Tidak ada build frontend, jadi **tidak perlu** `npm install` maupun `npm run dev`

## Cara menjalankan di lokal (Laragon)

1. Pastikan Laragon memakai PHP 8.3 atau lebih baru, lalu klik **Start All**.
2. Clone repository ke folder `www` Laragon:
   ```bash
   cd C:\laragon\www
   git clone https://github.com/USERNAME/cinetix.git
   cd cinetix
   ```
3. Install dependensi:
   ```bash
   composer install
   ```
4. Salin file environment dan buat application key:
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
5. Buat database kosong bernama `cinetix` lewat HeidiSQL atau phpMyAdmin (tombol **Database** di Laragon). Pengaturan default di `.env` memakai user `root` dengan password kosong.
6. Buat tabel dan isi data contoh:
   ```bash
   php artisan migrate --seed
   ```
7. Jalankan server:
   ```bash
   php artisan serve
   ```
   Buka http://localhost:8000.

Untuk mengulang database dari awal (misalnya setelah ada migration baru dari anggota lain), jalankan:

```bash
php artisan migrate:fresh --seed
```

> `migrate --seed` tidak dapat dijalankan dua kali karena email akun demo bersifat unik. Gunakan `migrate:fresh --seed` untuk mengulang.

## Akun demo

| Peran | Email | Password |
|---|---|---|
| Admin | admin@cinetix.test | password123 |
| User | user@cinetix.test | password123 |

Seeder juga membuat film contoh beserta jadwal tayangnya, termasuk "Film Uji Praktikum" (harga Rp12.000, stok 5 kursi) untuk menguji perubahan status transaksi.

## Menjalankan test

```bash
php artisan test
```

Test pada `tests/Feature/TransactionCreateTest.php` mencakup alur pesanan: status awal `PENDING`, pengembalian kursi saat `FAILED`, status final yang tidak bisa diubah, dan akses e-ticket.

## Struktur singkat

```
app/Http/Controllers/   AuthController, MovieController, TransactionController
app/Models/             User, Movie, Showtime, Transaction, TransactionDetail
database/migrations/    skema tabel
database/seeders/       data contoh (akun demo, film, jadwal)
resources/views/        tampilan Blade (auth, movies, transactions, layouts)
routes/web.php          daftar route
public/posters/         poster film (SVG), dicocokkan dengan judul film
```

## Alur kerja tim (Git)

- Jangan bekerja langsung di `main`. Buat branch per fitur, misalnya `fitur/halaman-login`.
- Jalankan `git pull` di `main` sebelum membuat branch baru.
- Commit kecil dan sering, lalu `git push -u origin nama-branch`.
- Gabungkan lewat Pull Request di GitHub, dan minta satu anggota lain mereview sebelum merge.
- Jangan mengedit migration lama yang sudah di-push. Buat migration baru.
- Jangan commit file `.env`. File ini berisi pengaturan lokal masing-masing.
- Hindari dua orang mengedit file yang sama di waktu yang sama, terutama `TransactionController.php`.
