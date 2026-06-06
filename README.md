# SPMS - Sistem Manajemen Proyek Perangkat Lunak

Project Laravel untuk UAS Web Programming Practicum berdasarkan laporan UTS:
**Sistem Manajemen Proyek Perangkat Lunak** pada sektor KBLI 62010 Aktivitas Pemrograman Komputer.

## Fitur Utama

- Login username dan password.
- Dashboard utama dengan statistik proyek, tugas, klien, dan grafik progres sederhana.
- CRUD proyek: nama, deskripsi, tanggal, anggaran, status, klien, project manager, dan anggota tim.
- CRUD tugas: proyek, judul, deskripsi, prioritas, status, deadline, dan assignee developer.
- CRUD klien.
- CRUD pengguna untuk Admin: role dan status akun.
- Update status tugas oleh Developer.
- Feedback/komentar klien pada detail proyek.

## Role Pengguna

- Admin: mengelola semua pengguna, klien, proyek, dan tugas.
- Project Manager: mengelola proyek, tugas, anggota tim, dan klien.
- Developer: melihat tugas yang ditugaskan dan memperbarui status tugas.
- Klien: melihat progres proyek miliknya dan memberi feedback.

## Setup

1. Buat database MySQL:

```sql
CREATE DATABASE spms_laravel;
```

2. Salin konfigurasi environment jika belum ada:

```bash
cp .env.example .env
```

3. Sesuaikan koneksi MySQL di `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=spms_laravel
DB_USERNAME=root
DB_PASSWORD=
```

4. Generate key, migrasi, dan seed data:

```bash
php artisan key:generate
php artisan migrate:fresh --seed
```

5. Jalankan server:

```bash
php artisan serve
```

6. Buka aplikasi:

```text
http://127.0.0.1:8000
```

## Akun Demo

Semua akun menggunakan password: `password`

| Role | Username |
| --- | --- |
| Admin | `admin` |
| Project Manager | `pm` |
| Developer | `dev1` |
| Developer | `dev2` |
| Klien | `client` |

## Layar Wajib UAS

- Form Login: `/login`
- Dashboard Utama: `/dashboard`
- Form Transaksi CRUD: `/projects`, `/tasks`, `/clients`, `/users`

## Catatan Presentasi

Untuk screenshot laporan UAS, gunakan alur:

1. Login sebagai `admin`.
2. Screenshot dashboard utama.
3. Buka menu Proyek dan screenshot daftar proyek.
4. Klik Tambah Proyek atau Edit Proyek untuk screenshot form CRUD transaksi.
5. Login sebagai `dev1` untuk menunjukkan update status tugas.
6. Login sebagai `client` untuk menunjukkan dashboard/progres proyek dan feedback.
