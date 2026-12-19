# Praktikum 10 - PHP OOP dan Framework Modular

## Deskripsi
Proyek ini merupakan hasil Praktikum 10 Pemrograman Web yang menerapkan konsep Object Oriented Programming (OOP) dan framework modular menggunakan PHP dan MySQL.

Aplikasi ini menyediakan fitur pengelolaan data artikel dengan operasi CRUD (Create, Read, Update, Delete).

## Teknologi
- PHP
- MySQL
- HTML
- CSS
- XAMPP
- Visual Studio Code

## Fitur
- Menampilkan data artikel
- Menambahkan artikel
- Mengedit artikel
- Menghapus artikel
- Navigasi menggunakan sistem routing
- Pengelolaan database menggunakan class
- Template header, sidebar, dan footer

## Struktur Folder
```text
lab10_php_oop/
├── class/
│   ├── Database.php
│   └── Form.php
├── module/
│   └── artikel/
│       ├── index.php
│       ├── tambah.php
│       ├── ubah.php
│       └── hapus.php
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
├── config.php
├── index.php
└── .htaccess
```

## Cara Menjalankan
1. Jalankan Apache dan MySQL melalui XAMPP.
2. Simpan folder proyek di dalam `htdocs`.
3. Buat database MySQL sesuai konfigurasi pada `config.php`.
4. Impor atau buat tabel `artikel` pada database.
5. Buka browser dan akses:

   `http://localhost/lab10_php_oop/artikel/index`

## Pengujian
Pengujian dilakukan pada fitur:
- Create: menambahkan artikel.
- Read: menampilkan daftar artikel.
- Update: mengubah data artikel.
- Delete: menghapus artikel.
- Routing: membuka halaman melalui URL modular.
- 404: menguji halaman yang tidak tersedia.

## Kesimpulan
Praktikum ini membantu memahami penerapan konsep OOP, pengelolaan database menggunakan PHP, serta pembuatan aplikasi web dengan struktur modular dan sistem routing.
## Dokumentasi Screenshot

### 1. Struktur Folder
![Struktur Folder](screenshots/struktur-folder.png)

### 2. Data Artikel
![Data Artikel](screenshots/data-artikel.png)

### 3. Tambah Artikel
![Tambah Artikel](screenshots/tambah-artikel.png)

### 4. Edit Artikel
![Edit Artikel](screenshots/edit-artikel.png)

### 5. Hapus Artikel
![Hapus Artikel](screenshots/hapus-artikel.png)
## Praktikum 12 - Integrasi API dan Web Dinamis

### Tujuan
Mempelajari integrasi REST API dengan PHP dan JavaScript Fetch API untuk menampilkan serta menambahkan data artikel secara dinamis.

### Fitur yang Dibuat
1. Menampilkan data artikel melalui REST API menggunakan metode GET.
2. Mengambil data API menggunakan JavaScript Fetch.
3. Menambahkan artikel menggunakan metode POST.
4. Menggunakan format JSON untuk pertukaran data.
5. Membatasi penambahan artikel agar pengguna harus login terlebih dahulu.

### File yang Ditambahkan
- `api/artikel.php`
- `assets/js/artikel-api.js`
- `module/artikel/api-demo.php`

### Pengujian
- GET API berhasil menampilkan data artikel.
- Fetch berhasil mengambil data artikel.
- POST berhasil menambahkan artikel baru.
- Pengguna yang belum login tidak dapat menambahkan artikel.

### Dokumentasi Screenshot
Screenshot hasil praktikum dapat dilihat pada folder `ss`.