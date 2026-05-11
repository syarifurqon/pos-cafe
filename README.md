# Vibe Cafe POS

Aplikasi Point of Sale (POS) modern untuk kafe, dibangun menggunakan Laravel dan Tailwind CSS. Fitur mencakup manajemen produk, keranjang belanja interaktif, pencatatan transaksi, dan antarmuka yang dirancang khusus untuk kenyamanan operasional kafe.

## Persyaratan Sistem

- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL Database

## Instalasi

1. **Clone Repository**
   ```bash
   git clone <repository-url>
   cd pos
   ```

2. **Jalankan Setup Script**
   Proyek ini dilengkapi dengan skrip pengaturan yang secara otomatis menginstal dependensi (Composer dan NPM), menyalin `.env`, membuat application key, menjalankan migrasi database, dan mem-build aset frontend.
   ```bash
   composer setup
   ```
   *Catatan: Secara default proses ini akan mencoba menggunakan pengaturan database bawaan Laravel di `.env.example`. Jika Anda perlu menyesuaikan koneksi database, Anda bisa mengatur file `.env` terlebih dahulu lalu menjalankan migrasi dan seeder secara manual.*

3. **Konfigurasi Database (Opsional)**
   Buka file `.env` dan perbarui kredensial database Anda jika diperlukan:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nama_database_anda
   DB_USERNAME=user_database_anda
   DB_PASSWORD=password_database_anda
   ```

4. **Jalankan Migrasi Database dan Seeder**
   Untuk memastikan database Anda terisi dengan akun admin dan data produk awal, jalankan perintah berikut:
   ```bash
   php artisan migrate --seed
   ```

## Kredensial Login Default

Setelah perintah seeder di atas dijalankan, Anda dapat masuk ke dalam sistem dengan menggunakan akun berikut:

- **Email:** `admin@cafe.com`
- **Password:** `password`

## Menjalankan Aplikasi

Untuk menjalankan aplikasi di lingkungan pengembangan (development), jalankan perintah praktis berikut:

```bash
composer dev
```
*(Perintah ini akan menjalankan PHP development server dan Vite asset watcher secara bersamaan)*

Alternatifnya, jika ingin menjalankannya secara manual pada terminal yang terpisah:
Terminal 1:
```bash
php artisan serve
```
Terminal 2:
```bash
npm run dev
```

## Dukungan & Donasi

Jika aplikasi POS ini bermanfaat dan membantu mempermudah pekerjaan Anda, silakan dukung dengan traktir saya secangkir kopi! ☕

[Traktir saya secangkir kopi](masukkan-link-donasi-anda-di-sini)

---
Dibuat dengan ❤️ untuk mendukung operasional kafe Anda.
