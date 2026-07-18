<<<<<<< HEAD
# SI Monet RAB — PHP Native + MySQL

Versi aplikasi yang sama dengan fitur lengkap, dibangun menggunakan **PHP murni** (tanpa Laravel/React) dan **MySQL**.

## Fitur

- Login username + password (bcrypt hash)
- Role Pegawai & Pimpinan
- CRUD RAB & Realisasi
- Perhitungan otomatis: Varians, Monitoring, Evaluasi, Rekomendasi
- Dashboard + grafik Chart.js
- Laporan filter + Export PDF / Excel / Print
- UI modern: sidebar, navbar, dark mode, SweetAlert, alert/toast flash
- Validasi form + CSRF protection

## Struktur

```text
php-mysql/
├── config/
├── database/          # schema.sql + seed.php
├── includes/          # bootstrap, auth, analisis, layout
├── pages/             # halaman aplikasi
├── actions/           # proses form (login, CRUD)
├── exports/           # PDF & Excel
├── assets/css|js
├── index.php
├── INSTALLASI.md
└── README.md
```

## Instalasi Singkat

1. Buat database & import schema:

```bash
mysql -u root < database/schema.sql
```

2. Seed data:

```bash
cd php-mysql
php database/seed.php
```

3. Jalankan server:

```bash
php -S 127.0.0.1:8080
```

4. Buka: http://127.0.0.1:8080

## Akun Demo

| Role | Username | Password |
|------|----------|----------|
| Pegawai | pegawai | password123 |
| Pimpinan | pimpinan | password123 |

Panduan lengkap: [INSTALLASI.md](./INSTALLASI.md)
=======
# RAB_CAMAT
# SI Monet RAB — PHP Native + MySQL
>>>>>>> 72bb67f7a97af3a4418fc7ca35d44b794e60d019
