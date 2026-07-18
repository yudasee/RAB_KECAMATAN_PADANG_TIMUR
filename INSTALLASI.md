# Instalasi — SI Monet RAB (PHP Native + MySQL)

## Prasyarat

- PHP 8.0+ (disarankan 8.3) dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`
- MySQL / MariaDB (XAMPP OK)
- Browser modern

## Langkah Instalasi

### 1. Pastikan MySQL aktif

Untuk XAMPP: Start **Apache** (opsional) + **MySQL**.

### 2. Import Schema Database

Dari folder `php-mysql`:

```bash
mysql -u root < database/schema.sql
```

Ini membuat database `si_monet_rab_php` beserta seluruh tabel.

### 3. Sesuaikan koneksi (jika perlu)

Edit `config/database.php`:

```php
return [
    'host' => '127.0.0.1',
    'port' => '3306',
    'dbname' => 'si_monet_rab_php',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8mb4',
];
```

### 4. Isi data awal (seeder)

```bash
php database/seed.php
```

### 5. Jalankan aplikasi

#### Opsi A — PHP Built-in Server (disarankan untuk pengembangan)

```bash
cd php-mysql
php -S 127.0.0.1:8080
```

Buka: http://127.0.0.1:8080

#### Opsi B — XAMPP Apache

1. Copy / symlink folder `php-mysql` ke `D:\xampp\htdocs\si-monet-rab`
2. Buka: http://localhost/si-monet-rab

## Akun Login

| Role | Username | Password |
|------|----------|----------|
| Pegawai | pegawai | password123 |
| Pimpinan | pimpinan | password123 |

## Menu

### Pegawai
Dashboard, Data RAB, Data Realisasi, Analisis Varians, Monitoring, Evaluasi, Logout

### Pimpinan
Dashboard, Rekomendasi, Laporan, Logout

## Export Laporan

- **PDF**: membuka halaman cetak + dialog print (Save as PDF)
- **Excel**: unduh file `.xls` yang dapat dibuka di Microsoft Excel
- **Print**: cetak langsung dari halaman laporan

## Troubleshooting

### Koneksi database gagal
Pastikan MySQL running dan nama DB/user/password di `config/database.php` benar.

### Halaman CSS tidak muncul
Jalankan dari root folder `php-mysql` agar path asset relatif benar.

### CSRF token tidak valid
Jangan membuka form dari cache lama; refresh halaman lalu submit ulang.
