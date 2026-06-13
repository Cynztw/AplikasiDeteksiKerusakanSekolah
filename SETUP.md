# SMARTFIX - Setup Guide Lengkap

## 🎯 Prerequisites

Sebelum memulai, pastikan Anda memiliki:

- **Laragon** atau **XAMPP** (sudah terinstall)
- **MySQL** atau **PostgreSQL** (included di Laragon/XAMPP)
- **Web Browser** (Chrome, Firefox, Safari, Edge)
- **Text Editor** (VS Code, Sublime, dll)

## 📋 Step-by-Step Installation

### Step 1: Download/Extract Project

```bash
# Jika belum di folder Laragon
cd C:\laragon\www

# Pastikan folder SMARTFIX sudah ada
ls SMARTFIX
```

### Step 2: Buat Database

#### Jika Menggunakan MySQL (via Laragon):

1. **Buka Laragon Terminal** (klik "Terminal" di Laragon)
2. **Login ke MySQL**:
   ```bash
   mysql -u root
   ```

3. **Buat database**:
   ```sql
   CREATE DATABASE smartfix CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   USE smartfix;
   SOURCE C:\laragon\www\SMARTFIX\database\schema.sql;
   EXIT;
   ```

#### Jika Menggunakan PostgreSQL:

1. **Buka Terminal/CMD**
2. **Login ke PostgreSQL**:
   ```bash
   psql -U postgres
   ```

3. **Buat database**:
   ```sql
   CREATE DATABASE smartfix WITH ENCODING 'UTF8';
   \c smartfix
   \i 'C:\laragon\www\SMARTFIX\database\schema.sql'
   \q
   ```

### Step 3: Konfigurasi Database

1. **Buka file**: `SMARTFIX/config/database.php`

2. **Untuk MySQL**:
   ```php
   'mysql' => [
       'driver'   => 'mysql',
       'host'     => 'localhost',
       'port'     => 3306,
       'database' => 'smartfix',
       'username' => 'root',
       'password' => '', // Jika ada password, masukkan di sini
   ]
   ```

3. **Untuk PostgreSQL**:
   ```php
   'pgsql' => [
       'driver'   => 'pgsql',
       'host'     => 'localhost',
       'port'     => 5432,
       'database' => 'smartfix',
       'username' => 'postgres',
       'password' => 'postgres', // Sesuaikan dengan password Anda
   ]
   ```

### Step 4: Edit config/constants.php

Tentukan database driver yang digunakan:
```php
define('DB_DRIVER', 'mysql'); // atau 'pgsql'
```

### Step 5: Setup Folder Uploads

1. **Buat folder jika belum ada**:
   ```bash
   mkdir SMARTFIX/public/uploads
   mkdir SMARTFIX/public/uploads/reports
   mkdir SMARTFIX/public/uploads/evidence
   ```

2. **Set permissions** (Windows tidak perlu, Linux/Mac):
   ```bash
   chmod 755 SMARTFIX/public/uploads
   chmod 755 SMARTFIX/public/uploads/reports
   chmod 755 SMARTFIX/public/uploads/evidence
   ```

### Step 6: Start Laragon & Akses Aplikasi

1. **Buka Laragon** dan klik tombol "Start All"
2. **Buka browser** dan akses:
   ```
   http://localhost/SMARTFIX/public/
   ```

3. Anda akan diarahkan ke halaman login

## 🔑 Login Credentials

Gunakan akun berikut untuk testing:

| Role | Email | Password | Deskripsi |
|------|-------|----------|-----------|
| Admin | admin@smartfix.local | admin123 | Kelola semua sistem |
| Siswa | budi@smartfix.local | student123 | Buat laporan |
| Petugas | teknisi.listrik@smartfix.local | maint123 | Handle perbaikan |

## 🚨 Troubleshooting

### Error: "Database connection failed"

**Solusi:**
1. Pastikan MySQL/PostgreSQL sudah running:
   - Di Laragon: Klik tombol "Start All"
   - Di XAMPP: Start Apache & MySQL dari Control Panel

2. Cek apakah database sudah dibuat:
   ```bash
   mysql -u root -e "SHOW DATABASES;"
   ```

3. Verify credentials di `config/database.php`

### Error: "No such file or directory"

**Solusi:**
1. Pastikan path folder SMARTFIX benar:
   ```
   C:\laragon\www\SMARTFIX
   ```

2. Cek apakah `config/database.php` ada

3. Cek permission folder (Windows tidak perlu chmod)

### Error: "CSRF token tidak valid"

**Solusi:**
1. Clear browser cookies/cache
2. Tutup dan buka ulang browser
3. Pastikan session directory writable

### Upload file tidak bekerja

**Solusi:**
1. Buat folder `public/uploads` jika belum ada
2. Set permission folder:
   ```bash
   chmod 777 public/uploads
   ```

3. Cek ukuran file (max 10MB)

4. Verifikasi PHP configuration:
   ```bash
   php -i | grep upload_max_filesize
   ```

### Dark mode tidak berfungsi

**Solusi:**
1. Buka Developer Tools (F12)
2. Cek Console apakah ada error JavaScript
3. Cek apakah localStorage enabled:
   ```javascript
   localStorage.setItem('test', 'value');
   ```

4. Clear localStorage:
   ```javascript
   localStorage.clear();
   ```

## 🔧 Konfigurasi Lanjutan

### Mengubah Password Akun

1. **Login sebagai admin**
2. **Buka** `Ganti Password` di menu sidebar
3. **Masukkan password lama dan baru**

### Menambah User Baru (Admin)

Ke database langsung:
```sql
-- Password: newpass123 (hashed dengan bcrypt cost 12)
INSERT INTO users (name, email, password, role) VALUES 
('Admin Baru', 'admin2@smartfix.local', '$2y$12$...', 'admin');
```

### Menambah Lokasi Baru

Database:
```sql
INSERT INTO locations (code, name, floor) VALUES 
('ruang_lab_1', 'Laboratorium 1', 2);
```

### Menambah Kategori & Subkategori

Database:
```sql
INSERT INTO categories (code, name, icon) VALUES ('custom', 'Custom', 'cog');

SET @cat_id = LAST_INSERT_ID();

INSERT INTO subcategories (category_id, code, name) VALUES 
(@cat_id, 'custom_issue', 'Custom Issue');
```

## 📊 Database Management

### Backup Database

**MySQL:**
```bash
mysqldump -u root smartfix > backup.sql
```

**PostgreSQL:**
```bash
pg_dump smartfix > backup.sql
```

### Restore Database

**MySQL:**
```bash
mysql -u root smartfix < backup.sql
```

**PostgreSQL:**
```bash
psql smartfix < backup.sql
```

## 🎯 Testing Checklist

- [ ] Login berhasil dengan akun demo
- [ ] Buat laporan baru (role: siswa)
- [ ] Lihat dashboard siswa
- [ ] Login sebagai admin
- [ ] Verifikasi laporan
- [ ] Dashboard admin menampilkan statistik
- [ ] Login sebagai petugas
- [ ] Lihat tugas yang ditugaskan
- [ ] Upload foto (sebelum/sesudah)
- [ ] Selesaikan task
- [ ] Toggle dark mode
- [ ] Check responsive di mobile

## 📱 Testing di Mobile

1. **Gunakan Network adapter atau tunneling**:
   ```bash
   # Di terminal Laragon
   # Cek IP Anda
   ipconfig
   ```

2. **Akses dari mobile**:
   ```
   http://[IP_ADDRESS]/SMARTFIX/public/
   ```

## 🎨 Customization

### Mengubah Warna Tema

Edit `public/css/variables.css`:
```css
:root {
    --color-primary: #2563EB; /* Ubah warna utama */
    --color-success: #22C55E; /* Ubah warna sukses */
    /* ... */
}
```

### Mengubah Logo/Branding

Edit `views/layouts/header.php`:
```php
<a class="navbar-brand" href="/SMARTFIX/public/index.php">
    <i class="fas fa-tools"></i> SMARTFIX <!-- Ubah text -->
</a>
```

## 🆘 Need Help?

Jika mengalami masalah:

1. **Check logs** di server/application
2. **Verify file permissions**
3. **Clear browser cache** (Ctrl+Shift+Del)
4. **Check browser console** (F12)
5. **Review README.md** untuk informasi umum
6. **Contact administrator** dengan detail error

---

**Happy Testing! 🎉**
