# Inventaris Aset IT

Aplikasi web **CRUD berbasis PHP** untuk mencatat dan memantau perangkat komputer dan jaringan kantor, seperti laptop, PC, router, switch, access point, printer, server, dan UPS. Dibuat sebagai proyek portofolio di bidang **IT Support & Network**.

![Dashboard](docs/screenshots/dashboard.png)

## Fitur

- **Login admin**: password di-hash dengan bcrypt, sesi login aman.
- **Dashboard**: total aset, jumlah per kondisi (Baik / Perlu Perbaikan / Rusak), grafik aset per kategori, dan daftar perangkat yang perlu tindakan.
- **CRUD Aset**: tambah, lihat detail, edit, dan hapus perangkat.
- **Data jaringan**: IP address dan MAC address dengan validasi format.
- **Pencarian & filter**: berdasarkan kode, nama, merek, serial number, IP, atau lokasi, ditambah filter kategori dan kondisi, dengan pagination.
- **CRUD Kategori**: kategori yang masih dipakai aset tidak bisa dihapus.
- **Export CSV**: unduh data aset (mengikuti filter aktif) untuk dibuka di Excel.
- **Umur perangkat**: dihitung otomatis dari tanggal pembelian, dengan peringatan peremajaan untuk perangkat berumur lebih dari 5 tahun.
- **Responsif**: nyaman dibuka di laptop maupun HP.

## Teknologi

| Bagian   | Teknologi                                       |
|----------|-------------------------------------------------|
| Backend  | PHP 7.4+ native (tanpa framework), PDO          |
| Database | MySQL / MariaDB (XAMPP) atau SQLite             |
| Frontend | HTML, CSS, Bootstrap 5, Bootstrap Icons, sedikit JavaScript |

## Keamanan yang Diterapkan

| Ancaman | Pencegahan |
|---------|------------|
| SQL Injection | Semua query memakai *prepared statement* PDO |
| XSS | Semua output di-escape dengan `htmlspecialchars()` |
| CSRF | Token CSRF di setiap form POST |
| Password bocor | `password_hash()` / `password_verify()` (bcrypt) |
| Session fixation | `session_regenerate_id()` saat login, cookie `HttpOnly` + `SameSite` |
| Hapus data lewat link | Hapus hanya bisa lewat POST, bukan GET |
| Data tidak valid | Validasi di server: format IP/MAC, kode & serial unik, tanggal |
| Data yatim (orphan) | Foreign key `ON DELETE RESTRICT` |
| CSV / formula injection | Nilai berawalan `=`, `+`, `-`, `@` diamankan saat export |
| Akses file sensitif | `.htaccess` memblokir folder `includes/` dan `database/` |

## Struktur Database

```
kategori                       aset
-----------                    ---------------------------
id (PK)          1 ───── N     id (PK)
nama (unik)                    kode_aset (unik)
keterangan                     nama_perangkat
                               kategori_id (FK -> kategori.id)
users                          merek, model
-----------                    serial_number (unik)
id (PK)                        ip_address, mac_address
username (unik)                lokasi
password_hash                  kondisi (Baik / Perlu Perbaikan / Rusak)
nama_lengkap                   tanggal_pembelian
created_at                     keterangan
                               created_at, updated_at
```

## Cara Menjalankan

### Opsi A: XAMPP + MySQL

1. Install [XAMPP](https://www.apachefriends.org/), lalu nyalakan **Apache** dan **MySQL** dari XAMPP Control Panel.
2. Salin folder `inventaris-aset-it` ke folder `htdocs`
   (Windows: `C:\xampp\htdocs`, macOS: `/Applications/XAMPP/htdocs`).
3. Buka `http://localhost/phpmyadmin`, pilih tab **Import**, pilih file `database/mysql.sql`, lalu klik **Go**.
4. Buka `config.php`, ubah `'db_driver' => 'sqlite'` menjadi `'db_driver' => 'mysql'`.
5. Buka `http://localhost/inventaris-aset-it`.

### Opsi B: Tanpa setup database (SQLite)

Biarkan `'db_driver' => 'sqlite'`, lalu jalankan dari dalam folder proyek:

```bash
php -S localhost:8000
```

Buka `http://localhost:8000`. Database dan data contoh dibuat otomatis saat pertama kali dibuka.

### Akun demo

| Username | Password   |
|----------|------------|
| `admin`  | `admin123` |

Ganti password ini sebelum aplikasi dipakai sungguhan, dan ubah `'debug'` serta `'demo_login_hint'` menjadi `false` di `config.php`.

## Struktur Folder

```
inventaris-aset-it/
├── index.php            Dashboard
├── login.php            Halaman login
├── logout.php           Proses logout
├── aset.php             Daftar aset (cari, filter, pagination)
├── aset_tambah.php      Tambah aset
├── aset_edit.php        Edit aset
├── aset_detail.php      Detail aset
├── aset_hapus.php       Proses hapus aset
├── aset_export.php      Export CSV
├── kategori.php         CRUD kategori
├── config.php           Pengaturan aplikasi & database
├── includes/
│   ├── init.php         Sesi, header keamanan, error handler
│   ├── db.php           Koneksi PDO (MySQL / SQLite)
│   ├── functions.php    Helper: CSRF, validasi, simpan data, dll.
│   ├── header.php       Layout atas (sidebar)
│   ├── footer.php       Layout bawah
│   └── form_aset.php    Form tambah/edit aset
├── database/
│   ├── mysql.sql        Skema + data contoh untuk MySQL
│   └── sqlite.sql       Skema + data contoh untuk SQLite
├── assets/              CSS, JavaScript, ikon
└── docs/screenshots/    Tangkapan layar
```

## Tangkapan Layar

| Data Aset | Form Tambah Aset |
|-----------|------------------|
| ![Data Aset](docs/screenshots/data-aset.png) | ![Tambah Aset](docs/screenshots/tambah-aset.png) |

| Detail Aset | Login |
|-------------|-------|
| ![Detail Aset](docs/screenshots/detail-aset.png) | ![Login](docs/screenshots/login.png) |

## Rencana Pengembangan

- Multi-user dengan role (admin, teknisi, viewer)
- Riwayat perbaikan / tiket helpdesk per aset
- Cek status online perangkat (ping) berdasarkan IP address
- Cetak label QR code untuk setiap aset

## Pembuat

**Rifqi Kalam Mahardika Fahmi**, IT Support & Network | MTCNA Certified
[LinkedIn](https://www.linkedin.com/in/rifqi-kalam-mahardika-fahmi-87a356456)

> Semua data perangkat di aplikasi ini adalah data contoh (dummy) untuk keperluan demo.
