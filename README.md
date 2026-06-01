# Tugas Pertemuan 11 - Pemrograman Web 2

Nama : Indri Oktavia Ramadani
NIM : 60324078
Matkul : Pemweb II (B)

## Deskripsi

Project ini merupakan pengembangan aplikasi Perpustakaan berbasis Laravel yang digunakan untuk implementasi:

* Dashboard Perpustakaan
* Blade Component Reusable
* Search & Filter Buku Advanced

---

## Tugas 1

### Membuat Halaman Dashboard

Dashboard digunakan untuk menampilkan ringkasan informasi perpustakaan.

Fitur Dashboard:

* Total Buku
* Buku Tersedia
* Buku Habis
* Total Anggota
* Anggota Aktif
* Anggota Nonaktif
* 5 Buku Terbaru
* 5 Anggota Terbaru
* Quick Links Menu


### Screenshot Tugas 1

![Dashboard](screenshots/dashboard.png)

---

## Tugas 2

### Blade Component Buku Card

Membuat Blade Component reusable untuk menampilkan informasi buku.

Generate Component:

```bash
php artisan make:component BukuCard
```

Component Properties:

* $buku
* $showActions (default: true)

Informasi yang Ditampilkan:

* Icon Buku
* Judul Buku
* Pengarang
* Harga
* Stok
* Badge Kategori
* Status Ketersediaan

Action Button:

* Detail
* Edit

### Screenshot Tugas 2

![Buku Card](screenshots/buku-card.png)

---

## Tugas 3

### Search & Filter Buku Advanced

Menambahkan fitur pencarian dan filter data buku.

Fitur Search:

* Cari berdasarkan Judul
* Cari berdasarkan Pengarang
* Cari berdasarkan Penerbit

Fitur Filter:

* Kategori
* Tahun Terbit
* Status Ketersediaan

### Pengujian

Pengujian yang dilakukan:

* Search berdasarkan judul buku
* Filter kategori
* Filter tahun terbit
* Filter status tersedia
* Kombinasi search dan filter

### Screenshot Tugas 3

![Search Buku](screenshots/search-buku.png)

---

## Kesimpulan

Pada pertemuan ini berhasil dibuat dashboard perpustakaan, Blade Component reusable untuk card buku, serta fitur pencarian dan filter buku yang memudahkan pengguna dalam mencari data buku berdasarkan berbagai kriteria.
