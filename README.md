# Tugas Pertemuan 12 - Pemrograman Web 2

Nama : Indri Oktavia Ramadani
NIM : 60324078
Matkul : Pemweb II (B)

## Deskripsi

Project ini merupakan pengembangan aplikasi Perpustakaan berbasis Laravel yang digunakan untuk implementasi:

* Validation Rules Advanced
* Bulk Delete Buku
* Export Data Buku ke CSV

---

## Tugas 1

### Validation Rules Advanced

Menambahkan validasi lanjutan pada form buku.

Fitur Validation:

* Custom Validation Rule Kode Buku
* Format kode buku: BK-XXX-000
* Validasi data menggunakan Rule Laravel
* Error Message Bahasa Indonesia

Contoh Format:

* BK-PROG-001
* BK-DB-002

### Screenshot Tugas 1

![Validation](screenshots/validation.png)

---

## Tugas 2

### Bulk Delete Buku

Menambahkan fitur hapus banyak data buku sekaligus.

Fitur:

* Checkbox pada setiap buku
* Checkbox Pilih Semua
* Hapus banyak data sekaligus
* Notifikasi berhasil menghapus data

### Pengujian

Pengujian yang dilakukan:

* Memilih satu buku
* Memilih beberapa buku
* Menggunakan tombol Pilih Semua
* Menghapus data terpilih

---

## Tugas 3

### Export Buku ke CSV

Menambahkan fitur export data buku ke file CSV.

Fitur Export:

* Export seluruh data buku
* Format file CSV
* Nama file otomatis berdasarkan tanggal dan waktu
* Data dapat dibuka menggunakan Microsoft Excel

Kolom Export:

* Kode Buku
* Judul
* Kategori
* Pengarang
* Penerbit
* Tahun Terbit
* ISBN
* Harga
* Stok

### Pengujian

Pengujian yang dilakukan:

* Klik tombol Export CSV
* File berhasil terunduh
* Data sesuai dengan database
* File dapat dibuka di Excel

### Screenshot Tugas 3

![Export CSV](screenshots/export-csv.png)

---

## Kesimpulan

Pada pertemuan ini berhasil diimplementasikan validasi lanjutan menggunakan Custom Validation Rule, fitur Bulk Delete untuk menghapus banyak data buku sekaligus, serta fitur Export CSV untuk mengunduh data buku dari sistem perpustakaan.