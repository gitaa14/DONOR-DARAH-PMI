# Sistem Registrasi Donor Darah PMI (Laravel 12 + XAMPP)

Proyek sekolah. Memakai **PHP 8.2+**, **Laravel 12**, **MySQL (XAMPP)**, **Bootstrap 5** (via CDN).
Tidak perlu Node.js / npm / Vite.

## Fitur
1. Formulir data diri pendonor
2. Skrining riwayat kesehatan (otomatis lolos / tidak lolos)
3. Penjadwalan (lokasi, tanggal, jam, kuota) + permintaan khusus
4. Tiket digital dengan QR Code, dan cek ulang tiket lewat kode
5. Login petugas/admin, check-in pendonor dari kode tiket
6. Catatan pemeriksaan fisik, hasil uji saring darah
7. Permintaan darah dari RS (urgent / emergency)
8. Dashboard: statistik, stok darah per golongan, darah disalurkan ke mana

## Cara menjalankan (Windows + XAMPP)

1. Buka XAMPP Control Panel, **Start MySQL** (Apache tidak wajib).
2. Buka `http://localhost/phpmyadmin`, buat database bernama `donor_darah`
   (collation `utf8mb4_unicode_ci`).
3. Pastikan di `C:\xampp\php\php.ini` ekstensi ini aktif (tanpa tanda `;`):
   `zip`, `gd`, `fileinfo`, `mbstring`, `openssl`, `pdo_mysql`, `curl`.
   Lalu restart Apache/MySQL dan **tutup-buka lagi VS Code**.
4. Buka folder proyek di VS Code, buka Terminal (`Ctrl + ~`), jalankan:

```bash
composer install
php artisan migrate:fresh --seed
php artisan serve
```

5. Buka `http://127.0.0.1:8000`

File `.env` sudah disiapkan untuk XAMPP (user `root`, password kosong, database `donor_darah`).

## Akun login petugas / admin

| Peran   | Email              | Password     |
|---------|--------------------|--------------|
| Admin   | admin@pmi.test     | admin123     |
| Petugas | petugas@pmi.test   | petugas123   |

Admin = bisa semua + mengubah status permintaan darah. Petugas = semua kecuali mengubah status permintaan.
Pendonor **tidak perlu akun**: cukup daftar, lalu simpan kode tiketnya.

## Alur demo untuk presentasi
1. `/daftar` isi formulir sebagai pendonor, lalu lihat tiket + QR.
2. `/permintaan-darah` buat permintaan darah dari RS.
3. `/login` masuk sebagai petugas, di dashboard isi kode tiket pada **Check-in**.
4. Di halaman detail pendonor: isi **Pemeriksaan Fisik** (HB, tensi, BB), lalu **Hasil Donor & Penyaluran**.
5. Kembali ke dashboard: stok dan penyaluran darah ikut berubah.

## Mengubah pengaturan
Lokasi donor, pilihan jam, kuota per jam, interval donor, dan batas umur ada di `config/donor.php`.

## Struktur penting
- `routes/web.php` : semua alamat halaman
- `app/Http/Controllers/` : logika (pendaftaran, dashboard, permintaan darah, login)
- `app/Models/` : model tabel
- `database/migrations/` : struktur tabel
- `resources/views/` : tampilan (Blade)
- `config/donor.php` : pengaturan sederhana aplikasi

## Masalah umum

| Pesan / masalah | Solusi |
|---|---|
| `composer install` menolak karena versi PHP | Pakai XAMPP dengan PHP 8.2 atau lebih baru (`php -v`) |
| Composer: ekstensi `gd` / `zip` tidak ada | Aktifkan di php.ini lalu ulangi |
| `could not find driver` | Aktifkan `extension=pdo_mysql` di php.ini |
| `SQLSTATE[HY000] [1049] Unknown database` | Database `donor_darah` belum dibuat di phpMyAdmin |
| `SQLSTATE[HY000] [2002] Connection refused` | MySQL belum di-Start di XAMPP |
| Tampilan polos tanpa gaya | Butuh internet (Bootstrap dimuat dari CDN) |
| Halaman error aneh setelah ubah `.env` | `php artisan config:clear` |
| Ingin mengulang database dari nol | `php artisan migrate:fresh --seed` |

## Ide pengembangan (opsional)
- Pendonor lama bisa daftar lagi (saat ini satu NIK hanya bisa terdaftar sekali)
- Kirim tiket lewat email / WhatsApp
- Laporan bulanan ke PDF / Excel
