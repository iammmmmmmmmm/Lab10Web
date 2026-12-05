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