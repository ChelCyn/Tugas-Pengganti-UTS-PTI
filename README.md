# TopUpKu

Aplikasi web **TopUpKu** adalah sistem pengelolaan toko top-up game berbasis **Laravel**, **Blade**, **Bootstrap 5**, dan **MySQL/MariaDB**.


## Deskripsi Aplikasi

Pencatatan penjualan voucher/top-up game secara tradisional (masih menggunakan chat atau buku) berpotensi menyulitkan penjual dalam mengetahui harga produk, riwayat pesanan pelanggan, status pesanan, serta total pendapatan. **TopUpKu** menyediakan alur terpusat agar:
- **Staf (kasir)** dapat melihat katalog game dan produk, mengelola data pelanggan, membuat pesanan, serta memperbarui status pesanan (`Menunggu`, `Diproses`, `Selesai`, `Batal`).
- **Admin** memiliki seluruh akses staf, ditambah pengelolaan katalog game dan produk (tambah, ubah, hapus).


## Fitur Utama

1. **Autentikasi & Hak Akses Berbasis Role**
   - Halaman login (`/login`) dan logout (`POST /logout`) berbasis session Laravel (`laravel/ui`).
   - Password di-hash dengan `Hash::make()`.
   - Pendaftaran publik dinonaktifkan; akun admin dan staf dibuat lewat seeder.
   - Semua halaman privat diproteksi middleware `auth`; pengelolaan Game dan Produk diproteksi Gate `admin` (`role = admin`).
2. **Dashboard**
   - Menampilkan jumlah Game, Produk, Pelanggan, dan Pesanan.
   - Menampilkan total pendapatan (dihitung dari pesanan berstatus `Selesai`) serta 5 pesanan terbaru.
3. **CRUD Game dan Produk (khusus Admin)**
   - Staf hanya dapat melihat daftar Game dan Produk; admin dapat menambah, mengubah, dan menghapus.
   - Produk dapat difilter berdasarkan game, dengan pagination.
   - Validasi harga (angka bulat 1.000 sampai 10.000.000) dan nama produk unik per game.
   - Penghapusan ditolak jika game atau produk sudah pernah dipesan.
4. **CRUD Pelanggan**
   - Tambah, ubah, dan hapus pelanggan, dengan pencarian nama/email dan pagination.
   - Validasi nama wajib, format email, email unik, dan nomor HP (hanya angka, 8 sampai 20 digit).
5. **Pesanan**
   - Membuat pesanan untuk satu pelanggan dengan banyak item produk dalam satu transaksi database (`DB::transaction`).
   - Validasi pelanggan wajib ada, tanggal tidak boleh di masa depan, dan minimal satu produk dengan jumlah valid.
   - Kode pesanan dibuat otomatis (`ORD-0001`, dan seterusnya) dan harga item disimpan saat pesanan dibuat.
   - Daftar pesanan dapat difilter berdasarkan status, dengan pagination; status dapat diubah langsung dari tabel dan pesanan dapat dihapus.
6. **Keamanan Dasar**
   - Proteksi CSRF (`@csrf`), validasi sisi server, dan proteksi mass-assignment.
   - Laravel Sanctum terpasang dengan endpoint dasar `GET /api/user` (membutuhkan token).


## Relasi Tabel

```
Game 1 ─ N Produk
Pelanggan 1 ─ N Pesanan
Pesanan 1 ─ N Item Pesanan
Produk 1 ─ N Item Pesanan
```

Tabel utama: `users`, `games`, `products`, `customers`, `orders`, `order_items`.


## Teknologi yang Digunakan

- **Backend:** PHP `^8.3` & Laravel Framework `^13.0`
- **Frontend:** Blade Template Engine, HTML5, CSS, Bootstrap `5.3.3` dan Bootstrap Icons (CDN)
- **Database:** MySQL / MariaDB (SQLite `:memory:` untuk automated testing PHPUnit)
- **Autentikasi:** `laravel/ui` dan `laravel/sanctum`
- **Testing & Tooling:** PHPUnit, Composer, Laragon, Git & GitHub


## Cara Menjalankan Aplikasi

### Persyaratan Software
- PHP `>= 8.3` (beserta ekstensi `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`)
- Composer
- MySQL / MariaDB (misalnya melalui Laragon atau XAMPP)
- Git

### Langkah Instalasi & Menjalankan

1. **Clone repository**
   ```bash
   git clone <URL-REPO>
   cd <NAMA-FOLDER-REPO>
   ```

2. **Install dependency Composer**
   ```bash
   composer install
   ```

3. **Salin file `.env` dari `.env.example`**
   ```bash
   cp .env.example .env
   ```
   Di Windows (CMD): `copy .env.example .env`

4. **Buat database & atur konfigurasi `.env`**
   Buat database baru di MySQL/MariaDB dengan nama `topupku`, lalu sesuaikan bagian database dan akun demo pada `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=topupku
   DB_USERNAME=root
   DB_PASSWORD=

   ADMIN_DEMO_NAME="Admin"
   ADMIN_DEMO_EMAIL=admintopup@gmail.com
   ADMIN_DEMO_PASSWORD=GantiDenganPasswordDemoAnda

   STAFF_DEMO_NAME="Kasir"
   STAFF_DEMO_EMAIL=stafftopup@gmail.com
   STAFF_DEMO_PASSWORD=GantiDenganPasswordStaf
   ```
   > Sesuaikan `DB_PORT` dengan port MySQL di komputer Anda (bawaan `3306`; ubah ke `3307` jika MySQL Anda memakai port tersebut).

5. **Generate application key**
   ```bash
   php artisan key:generate
   ```

6. **Jalankan migration dan seeder**
   ```bash
   php artisan migrate --seed
   ```
   Perintah ini akan membuat tabel `users`, `games`, `products`, `customers`, `orders`, dan `order_items` beserta data awal: akun admin dan staf (sesuai `.env`), katalog game (Mobile Legends, Free Fire, PUBG Mobile, Valorant) beserta produknya, pelanggan contoh, dan pesanan contoh.
   Login memakai email dan password yang diisi pada `ADMIN_DEMO_*` atau `STAFF_DEMO_*`. Jika password tidak diisi, seeder membuat password acak dan menampilkannya di terminal.

7. **Jalankan aplikasi**
   - Menggunakan server bawaan Laravel:
     ```bash
     php artisan serve
     ```
     Lalu buka `http://127.0.0.1:8000` di browser.
   - Atau menggunakan Virtual Host Laragon (pastikan Apache/Nginx dan MySQL berjalan), lalu buka alamat project Anda, misalnya `http://topupku.test`.

8. **(Opsional) Jalankan pengujian otomatis**
   ```bash
   php artisan test
   ```

> Perintah `php artisan migrate:fresh --seed` akan menghapus seluruh data dan mengisi ulang dari seeder.


## Daftar Anggota Kelompok

| Nama | NIM |
|---|---|
| Alexis Askar Cheluva | 10124182 |
| Muhammad Yunus Priatna | 10124184 |

### Pembagian Kontribusi
- **Alexis:**
Setup Laravel dan autentikasi (login/logout dengan laravel/ui), middleware auth, Gate admin dan role pengguna,Migration, model, controller, view, dan CRUD Game dan Produk (validasi harga, nama unik per game, penghapusan ditolak jika sudah dipesan),Layout (layouts/app), dashboard, dan CSS Seeder UserSeeder dan GameSeeder,Feature test hak akses (AccessControlTest).

- **Muhammad Yunus:** 
Migration dan model Pelanggan, Pesanan, dan Item Pesanan, beserta relasi Eloquent,CRUD Pelanggan (validasi email unik dan nomor HP, pencarian, pagination),Modul Pesanan (pembuatan dengan banyak item dalam DB::transaction, kode otomatis, filter status, ubah status, hapus),Seeder CustomerSeeder dan OrderSeeder,README.md, .env.example, dan konfigurasi Sanctum

