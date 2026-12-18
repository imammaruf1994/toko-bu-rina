# Toko Bu Rina

Aplikasi toko online sederhana untuk menjual produk kaos, totebag, dan
merchandise sablon. Aplikasi menyediakan katalog produk, autentikasi
pengguna, checkout, riwayat pesanan, serta simulasi pembayaran.

## 1. Cara Menjalankan

### Tech Stack dan Versi

  Teknologi      Versi
  -------------- ----------------------
  PHP            8.5.10
  Laravel        12.77.0
  MariaDB        10.4.28
  Composer       2.9.2
  Node.js        26.3.0
  NPM            11.16.0
  Database       MariaDB
  Frontend       Laravel Blade, CSS
  Icon Library   Lucide
  Font           Inter (Google Fonts)

### Prasyarat yang Harus Terinstall

-   PHP 8.5 atau versi yang kompatibel dengan Laravel 12.
-   Composer.
-   MariaDB atau MySQL.
-   XAMPP (digunakan untuk menjalankan MariaDB).
-   Node.js dan NPM.
-   Git (opsional).

### Cara Mengisi Konfigurasi (.env)

1.  Masuk ke direktori proyek.

2.  Jika file `.env` belum tersedia, salin dari `.env.example`:

    ``` bash
    cp .env.example .env
    ```

3.  Sesuaikan konfigurasi database pada file `.env`:

    ``` env
    APP_NAME="Toko Bu Rina"
    APP_ENV=local
    APP_DEBUG=true
    APP_URL=http://127.0.0.1:8000

    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=toko_bu_rina
    DB_USERNAME=root
    DB_PASSWORD=
    ```

4.  Generate application key:

    ``` bash
    php artisan key:generate
    ```

5.  Bersihkan cache konfigurasi:

    ``` bash
    php artisan config:clear
    ```

### Cara Menyiapkan Database

1.  Jalankan MySQL/MariaDB melalui XAMPP.

2.  Buat database:

    ``` sql
    CREATE DATABASE toko_bu_rina
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
    ```

3.  Jalankan migrasi:

    ``` bash
    php artisan migrate
    ```

4.  Isi data awal produk:

    ``` bash
    php artisan db:seed --class=ProductSeeder
    ```

Seeder menyediakan 30 produk katalog. Seeder menggunakan
`firstOrCreate()` sehingga produk yang sudah tersedia tidak dibuat ulang
dan stok produk lama tidak di-reset.

### Cara Menjalankan Aplikasi

Install dependency PHP:

``` bash
composer install
```

Jalankan aplikasi:

``` bash
php artisan serve
```

Buka browser:

``` text
http://127.0.0.1:8000
```

Untuk menjalankan proses otomatis pembatalan pesanan kedaluwarsa, buka
terminal kedua:

``` bash
php artisan schedule:work
```

Scheduler menjalankan pemeriksaan pesanan kedaluwarsa setiap menit.

### Menjalankan Automated Tests

Buat database pengujian:

``` sql
CREATE DATABASE toko_bu_rina_test
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

Pastikan konfigurasi `phpunit.mysql.xml` menggunakan koneksi MariaDB dan
nama database pengujian tersebut.

Jalankan seluruh pengujian:

``` bash
vendor/bin/phpunit -c phpunit.mysql.xml
```

**Hasil pengujian terakhir:**

-   17 tests passed.
-   48 assertions passed.
-   0 test gagal.

Catatan: gunakan konfigurasi `phpunit.mysql.xml` untuk pengujian
concurrency karena pengujian tersebut memerlukan database MariaDB
bersama antarproses. `php artisan test` menggunakan konfigurasi SQLite
default.

## 2. Akun Uji Coba

Akun customer untuk keperluan pengujian akan dibuat melalui
`CustomerTestSeeder`.

  ----------------------------------------------------------------------------------
  Role              Email                        Password          Yang bisa
                                                                   dilakukan
  ----------------- ---------------------------- ----------------- -----------------
  Customer          `customer@tokoburina.test`   `password`        Melihat katalog,
                                                                   checkout produk,
                                                                   melihat riwayat
                                                                   pesanan, dan
                                                                   melakukan
                                                                   pembayaran
                                                                   simulasi

  ----------------------------------------------------------------------------------

Jalankan seeder akun uji coba setelah implementasinya tersedia:

``` bash
php artisan db:seed --class=CustomerTestSeeder
```

## 3. Keputusan dan Asumsi

### Kenapa Memilih Kasus Ini

Case yang menarik untuk dikerjakan serta relate dengan portofolio yang
sedang dikerjakan saat ini.

## 4. Yang Belum Selesai

Tidak ada.
