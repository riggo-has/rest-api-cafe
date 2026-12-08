# REST API Sistem Manajemen Menu Kafe

## 1. Deskripsi

REST API Sistem Manajemen Menu Kafe merupakan API untuk mengelola data kategori dan daftar menu kafe beserta relasinya menggunakan Laravel.

## 2. Teknologi

- Laravel
- PHP
- MySQL
- Eloquent ORM
- RESTful JSON API
- Postman

## 3. Basis Data

Nama basis data: `cafe_menu_api`

Tabel:

1. `categories`
2. `menus`

## 4. Daftar Endpoint

### Kategori

| Metode      | Titik akhir            | Fungsi                     |
| :---------- | :--------------------- | :------------------------- |
| `GET`       | `/api/categories`      | Menampilkan semua kategori |
| `POST`      | `/api/categories`      | Menambah data kategori     |
| `GET`       | `/api/categories/{id}` | Detail kategori & menunya  |
| `PUT/PATCH` | `/api/categories/{id}` | Mengubah data kategori     |
| `DELETE`    | `/api/categories/{id}` | Menghapus data kategori    |

### Menu

| Metode      | Titik akhir       | Fungsi                 |
| :---------- | :---------------- | :--------------------- |
| `GET`       | `/api/menus`      | Menampilkan semua menu |
| `POST`      | `/api/menus`      | Menambah data menu     |
| `GET`       | `/api/menus/{id}` | Detail menu & kategori |
| `PUT/PATCH` | `/api/menus/{id}` | Mengubah data menu     |
| `DELETE`    | `/api/menus/{id}` | Menghapus data menu    |

## 5. Basis Data Relasi

- Kategori memiliki banyak menu.
- Menu dimiliki oleh satu kategori.

## 6. Validasi dan Status HTTP

- `200 OK`: Permintaan berhasil (membaca, mengubah, atau menghapus data).
- `201 Created`: Data berhasil dibuat.
- `422 Unprocessable Content`: Validasi gagal.
- `404 Not Found`: Data tidak ditemukan.

## 7. Penomoran Halaman

Endpoint `GET` menggunakan pagination dengan batas default 5 data per halaman (dapat disesuaikan melalui parameter `per_page`).

Contoh: `GET /api/menus?page=1`

## 8. Cara Menjalankan

1. Menjalankan MySQL melalui XAMPP atau Laragon dan membuat database `cafe_menu_api`.
2. Buka terminal pada folder proyek.
3. Jalankan `php artisan migrate --seed` lalu `php artisan serve`.
4. Impor file koleksi pada folder `postman/` ke aplikasi Postman untuk menguji titik akhir API.
