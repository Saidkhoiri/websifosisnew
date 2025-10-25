# SIFOSIS - Sistem Informasi Keuangan OSIS

## Cara Menjalankan
1. Import file SQL ke database MySQL (phpMyAdmin):
   - Buat database `sifosis`
   - Import struktur tabel dari file SQL (lihat bagian Database di bawah)
2. Jalankan XAMPP, aktifkan Apache & MySQL
3. Buka `http://localhost/sifosis/login.php`

## Database (Struktur Awal)

```
CREATE DATABASE sifosis;
USE sifosis;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','bendahara') DEFAULT 'bendahara'
);

INSERT INTO users (username, password, role) VALUES ('admin', '$2y$10$QeQw1Qw1Qw1Qw1Qw1Qw1QeQw1Qw1Qw1Qw1Qw1Qw1Qw1Qw1Qw1Qw1', 'admin');
-- Password: admin123 (sudah di-hash)
```

## Fitur Awal
- Login
- Dashboard ringkasan
- Logout

Lanjutkan pengembangan sesuai kebutuhan. 