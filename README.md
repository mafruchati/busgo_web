# BusGo – Laravel Web App
Konversi project Flutter **BusGo** (pemesanan tiket bus) ke Laravel.

---

## 📁 Struktur File Project

```
busgo-laravel/
├── app/
│   ├── Http/Controllers/
│   │   ├── AuthController.php         ← login, register, logout
│   │   ├── BerandaController.php      ← halaman utama + search
│   │   ├── PemesananController.php    ← kursi → bayar → konfirmasi → sukses
│   │   ├── TiketController.php        ← riwayat tiket
│   │   ├── ProfilController.php       ← profil user
│   │   └── BantuanController.php      ← halaman bantuan
│   └── Models/
│       ├── User.php
│       ├── JadwalBus.php
│       └── Pemesanan.php
├── database/
│   ├── migrations/
│   │   ├── ..._create_users_table.php
│   │   ├── ..._create_jadwal_bus_table.php
│   │   └── ..._create_pemesanan_table.php
│   └── seeders/
│       └── DatabaseSeeder.php         ← data awal (jadwal + user demo)
├── resources/views/
│   ├── layouts/app.blade.php          ← layout utama + navbar bawah
│   ├── auth/
│   │   ├── login.blade.php
│   │   └── register.blade.php
│   ├── beranda/index.blade.php
│   ├── pemesanan/
│   │   ├── kursi.blade.php
│   │   ├── pembayaran.blade.php
│   │   ├── konfirmasi.blade.php
│   │   └── sukses.blade.php
│   ├── tiket/index.blade.php
│   ├── profil/index.blade.php
│   └── bantuan/index.blade.php
├── routes/web.php
└── public/
    ├── css/app.css
    └── js/app.js
```

---

## 🚀 Cara Setup (Step by Step)

### 1. Buat project Laravel baru
```bash
composer create-project laravel/laravel busgo
cd busgo
```

### 2. Copy semua file dari folder ini ke project Laravel
Salin isi tiap folder sesuai path-nya:
- `app/` → ke `app/`
- `database/` → ke `database/`
- `resources/views/` → ke `resources/views/`
- `routes/web.php` → ke `routes/web.php`
- `public/css/app.css` → ke `public/css/app.css`
- `public/js/app.js` → ke `public/js/app.js`

### 3. Setting database di file `.env`
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=busgo          ← buat database ini dulu di MySQL/phpMyAdmin
DB_USERNAME=root
DB_PASSWORD=               ← isi password MySQL kamu
```

### 4. Buat database di MySQL
```sql
CREATE DATABASE busgo;
```

### 5. Jalankan migrasi + seeder
```bash
php artisan migrate --seed
```
Ini akan membuat 3 tabel: `users`, `jadwal_bus`, `pemesanan`
Dan mengisi data awal: 4 jadwal bus + 1 user demo.

### 6. Jalankan server
```bash
php artisan serve
```
Buka browser: **http://localhost:8000**

---

## 👤 Akun Demo
| Field    | Value           |
|----------|-----------------|
| Email    | demo@busgo.com  |
| Password | password        |

---

## 🗺️ Alur Halaman (sama seperti Flutter)

```
/login  →  /register
   ↓
/beranda            ← search rute, lihat daftar jadwal bus
   ↓
/pemesanan/{id}/kursi       ← pilih kursi (lower/upper deck) + isi data penumpang
   ↓
/pemesanan/{id}/pembayaran  ← pilih metode pembayaran
   ↓
/pemesanan/{id}/konfirmasi  ← review semua data (POST)
   ↓
/pemesanan/{id}/simpan      ← simpan ke DB (POST)
   ↓
/pemesanan/sukses/{id}      ← halaman sukses + e-tiket

/tiket    ← riwayat tiket yang sudah dipesan
/profil   ← halaman profil
/bantuan  ← kontak bantuan
```

---

## 🗄️ Struktur Database

### Tabel `users`
| Kolom     | Tipe    | Keterangan               |
|-----------|---------|--------------------------|
| id        | bigint  | PK                       |
| name      | varchar | Nama user                |
| email     | varchar | Email (unique)           |
| password  | varchar | Hash bcrypt              |
| phone     | varchar | Nomor telepon (optional) |

### Tabel `jadwal_bus`
| Kolom          | Tipe    | Keterangan              |
|----------------|---------|-------------------------|
| id             | bigint  | PK                      |
| kota_asal      | varchar | Kota asal               |
| kota_tujuan    | varchar | Kota tujuan             |
| terminal       | varchar | Nama terminal tujuan    |
| jam_berangkat  | varchar | e.g. "14:00"            |
| jam_tiba       | varchar | e.g. "14:30"            |
| travel_time    | varchar | e.g. "30 min"           |
| tanggal_label  | varchar | e.g. "25 Mar, 12:30 PM" |
| harga          | int     | Harga per kursi (rupiah)|
| total_kursi    | int     | Total kursi tersedia    |

### Tabel `pemesanan`
| Kolom              | Tipe    | Keterangan                       |
|--------------------|---------|----------------------------------|
| id                 | bigint  | PK                               |
| user_id            | FK      | → users.id                       |
| jadwal_id          | FK      | → jadwal_bus.id                  |
| kode_booking       | varchar | Kode unik e.g. "BG-A1B2C3"       |
| nama_penumpang     | varchar | Nama sesuai identitas            |
| jenis_id           | varchar | NIK/KTP, SIM, atau Paspor        |
| nomor_id           | varchar | Nomor identitas                  |
| kursi_dipilih      | varchar | e.g. "L-1A, U-2C"                |
| metode_pembayaran  | varchar | BCA, GoPay, QRIS, dst.           |
| total_harga        | int     | Harga × jumlah kursi             |
| status             | enum    | pending / confirmed / cancelled  |

---

## ⚙️ Tambahan yang perlu diketahui

- **Middleware `auth`**: semua halaman selain login/register wajib login.
- **Middleware `guest`**: halaman login/register otomatis redirect ke beranda kalau sudah login.
- **Search rute**: bekerja dengan live search (auto-submit 400ms setelah berhenti mengetik).
- **Kursi**: layout 5 baris × 4 kolom per deck (Lower & Upper), persis seperti Flutter.
- **Harga**: dihitung otomatis berdasarkan jumlah kursi yang dipilih × harga jadwal.
- **CSS**: mobile-first, max-width 430px, tampil terpusat di desktop seperti tampilan app.
