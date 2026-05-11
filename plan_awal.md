# Plan Pengembangan Aplikasi POS Cafe Berbasis Web

## 1. Pendahuluan
Dokumen ini berisi rencana pengembangan aplikasi Point of Sale (POS) untuk Cafe. Aplikasi ini dibangun dengan mengedepankan desain antarmuka yang menarik, modern, dan tidak monoton, serta dirancang agar mudah digunakan oleh kasir.

## 2. Tech Stack (Teknologi yang Digunakan)
- **Backend:** Laravel (PHP)
- **Database:** MySQL
- **Frontend / Styling:** Tailwind CSS
- **Interaktivitas Tambahan (Opsional):** Alpine.js atau Livewire (untuk membuat halaman kasir interaktif tanpa perlu sering memuat ulang/reload halaman).
- **Ikon & Tipografi:** Heroicons dan Google Fonts (misal: Poppins, Inter, atau Outfit untuk kesan modern).

## 3. Konsep Desain (UI/UX)
- **Tema Kopi / Cafe Modern:** Menggunakan palet warna hangat (seperti coklat kopi, krem, mocha) atau opsi *dark mode* elegan dengan aksen cerah (amber/orange) agar terlihat premium.
- **Custom Login Page:** 
  - **TIDAK** menggunakan desain bawaan Laravel Breeze.
  - Halaman login akan didesain secara kustom dengan *split layout* (setengah layar berisi gambar estetis suasana cafe/kopi, setengah layar lagi berupa form login dengan efek *glassmorphism* atau gaya minimalis yang mulus).
- **Halaman Kasir (POS):** Tampilan *grid* menu yang interaktif, *sidebar* keranjang belanja yang dinamis di sebelah kanan, efek *hover* pada kartu produk, dan navigasi yang bersih.

## 4. Struktur Database (Schema)
Tabel-tabel utama yang akan diimplementasikan:
1. `users`: Menyimpan data akses untuk admin dan kasir (id, name, email, password, role).
2. `categories`: Kategori menu, contoh: Kopi, Non-Kopi, Makanan, Snack (id, name, description).
3. `products`: Menyimpan data daftar menu (id, category_id, name, description, price, image).
4. `transactions`: Mencatat data transaksi utama (id, user_id, total_amount, payment_method, amount_tendered, change).
5. `transaction_details`: Detail item dari setiap transaksi (id, transaction_id, product_id, quantity, price, subtotal).

## 5. Fitur Utama yang Akan Dibangun
### A. Modul Autentikasi
- Custom Login (UI Modern).
- Logout.

### B. Modul Manajemen (Dashboard Admin)
- Ringkasan total penjualan dan transaksi hari ini.
- Manajemen Kategori (CRUD - Create, Read, Update, Delete).
- Manajemen Menu/Produk (CRUD beserta fitur upload gambar produk).

### C. Modul Transaksi (Halaman Kasir)
- Tampilan daftar menu dengan filter berdasarkan kategori (Tab navigasi).
- Keranjang belanja dinamis (Tambah, Kurangi, Hapus menu secara langsung).
- Perhitungan total belanja otomatis.
- Proses Checkout (Input uang yang dibayarkan pelanggan, hitung kembalian otomatis).

### D. Laporan & Riwayat
- Tabel riwayat transaksi yang sudah selesai.
- Fitur cetak struk (Invoice) sederhana melalui Browser Print atau PDF.

## 6. Tahapan Eksekusi (Roadmap)
- **Fase 1: Setup & Persiapan**
  - [x] Instalasi framework Laravel.
  - [x] Konfigurasi `.env` dan Database MySQL.
  - [x] Setup dan konfigurasi Tailwind CSS.
- **Fase 2: Database & Migrations**
  - [x] Membuat file migration, model, dan relasinya.
  - [x] Membuat seeder untuk akun dummy admin dan data kategori.
- **Fase 3: Pembuatan UI/UX & Routing Dasar**
  - [x] Mendesain dan merangkai halaman Custom Login (split layout modern).
  - [x] Membuat *layout* utama untuk Dashboard dan Halaman Kasir.
  - [x] Setup semua routes (login, dashboard, POS, transaksi, kategori, produk).
- **Fase 4: Core Logic (Backend)**
  - [x] Implementasi CRUD untuk Kategori dan Menu/Produk (upload gambar).
  - [x] Implementasi logika kasir (cart dinamis via JavaScript + checkout AJAX).
  - [x] Implementasi modul transaksi (validasi stok, hitung kembalian, decrement stok).
- **Fase 5: Finalisasi & Testing**
  - [x] Menambahkan fitur riwayat transaksi (tabel + detail view).
  - [x] Fitur cetak struk via browser print (`/transactions/{id}/receipt`).
  - [x] Storage link untuk upload gambar produk.
  - [x] Build frontend assets (Tailwind CSS + Vite — 39KB CSS).
  - [x] Pengujian aplikasi berhasil — semua halaman berjalan tanpa error.

---
> **✅ Semua Fase Selesai!**
> 
> Jalankan server dengan: `php artisan serve` di folder `s:\project\vibe\pos`
> 
> **Login:** `admin@cafe.com` / `password`
