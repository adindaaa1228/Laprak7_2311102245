# Laporan Praktikum 7 - Implementasi AJAX pada Laravel 12

**Nama:** Adinda Olivia  
**NIM:** 2311102245  
**Kelas:** IF-11-04  

---

## 1. Deskripsi Tugas

Praktikum ini bertujuan untuk mengimplementasikan teknik **AJAX (Asynchronous JavaScript and XML)** untuk mengambil data dari server secara *asynchronous*. Dengan metode ini, data mahasiswa dapat ditampilkan ke halaman web tanpa perlu melakukan *refresh* halaman.

---

## 2. Dokumentasi Tampilan

Berikut adalah tampilan hasil implementasi fitur AJAX dalam project ini:

### Tampilan Halaman Web

> ![Screenshot](assets/1.png)

### Tampilan Setelah Data Dimuat

> ![Screenshot](assets/2.png)

---

## 3. Penjelasan Kodingan

### A. Route (`routes/web.php`)

Mendefinisikan rute utama `/` untuk tampilan dan `/mahasiswa` sebagai endpoint data JSON yang akan dipanggil oleh fungsi AJAX.

### B. Controller (`app/Http/Controllers/MahasiswaController.php`)

Menggunakan fungsi `getData()` yang membaca file JSON dari `storage/app/mahasiswa.json` dan mengembalikan data mahasiswa dalam format JSON response.

### C. Data (`storage/app/mahasiswa.json`)

Data mahasiswa disimpan dalam file JSON lokal tanpa menggunakan database. File ini dibaca oleh controller menggunakan `file_get_contents()` dan di-parse dengan `json_decode()`.

### D. Frontend & AJAX (`resources/views/mahasiswa/index.blade.php`)

Menggunakan **Fetch API** bawaan JavaScript untuk melakukan `GET` request ke endpoint `/mahasiswa`. Setelah data diterima, JavaScript melakukan manipulasi DOM untuk memasukkan data ke dalam elemen HTML secara dinamis menggunakan *template literals* (backtick) tanpa reload halaman.

---

## 4. Cara Menggunakan

1. Pastikan PHP >= 8.1 dan Composer sudah terinstall.
2. Ekstrak project ke direktori kerja Anda.
3. Jalankan perintah berikut di terminal:

```bash
php artisan key:generate
php artisan serve
```

4. Buka browser dan akses:

```
http://127.0.0.1:8000
```

5. Klik tombol **Tampilkan Data** untuk memuat data mahasiswa menggunakan AJAX.

---

## 5. Struktur Project

```
Laprak7_2311102245/
├── app/
│   └── Http/
│       └── Controllers/
│           ├── Controller.php
│           └── MahasiswaController.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       └── mahasiswa/
│           └── index.blade.php
├── routes/
│   └── web.php
├── storage/
│   └── app/
│       └── mahasiswa.json
└── README.md
```

---

## 6. Teknologi yang Digunakan

- **Laravel 12** - PHP Framework
- **Blade Templating** - Template engine Laravel
- **Fetch API** - AJAX request tanpa library tambahan
- **JSON** - Format penyimpanan data (tanpa database)
