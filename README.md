# SMARTFIX - School Maintenance Reporting System

Aplikasi web modern untuk manajemen dan pelaporan kerusakan fasilitas sekolah.

## 🎯 Deskripsi

SMARTFIX adalah sistem informasi yang membantu:
- **Siswa** melaporkan kerusakan fasilitas dengan mudah
- **Admin** mengelola dan memverifikasi laporan
- **Tim Maintenance** menangani perbaikan dengan sistematis
- **Sekolah** menganalisis kondisi fasilitas melalui dashboard

## ⚙️ Teknologi

- **Backend**: PHP 7.4+ (Native OOP)
- **Database**: MySQL 5.7+ atau PostgreSQL
- **Frontend**: Bootstrap 5, CSS Variables
- **Features**: Dark Mode, Responsive Design, CSRF Protection

## 📁 Struktur Folder

```
SMARTFIX/
├── config/              # Konfigurasi database & constants
│   ├── database.php
│   ├── constants.php
│   └── config.php
├── src/
│   ├── Models/          # Business Logic Layer
│   ├── Controllers/     # Request Handler
│   ├── Middleware/      # Auth & Security
│   └── Utils/          # Helper Functions
├── public/
│   ├── index.php       # Main Router
│   ├── css/            # Stylesheets
│   ├── js/             # JavaScript
│   └── uploads/        # User Uploads
├── views/              # Template Files
├── database/           # SQL Scripts
└── README.md
```

## 🚀 Instalasi & Setup

### 1. Prerequisites
- Laragon atau XAMPP
- MySQL 5.7+ atau PostgreSQL
- PHP 7.4+

### 2. Clone/Download Project
```bash
cd C:\laragon\www
# Copy folder SMARTFIX ke directory www
```

### 3. Setup Database

#### Untuk MySQL:
```bash
# Buka MySQL via Laragon/XAMPP Command Line
mysql -u root -p

# Buat database
CREATE DATABASE smartfix CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# Import schema
USE smartfix;
SOURCE C:\laragon\www\SMARTFIX\database\schema.sql;
```

#### Untuk PostgreSQL:
```bash
# Modify database/schema.sql untuk PostgreSQL
# Kemudian import:
psql -U postgres -d smartfix -f database/schema.sql
```

### 4. Konfigurasi Database

Edit `config/database.php`:

**MySQL:**
```php
'mysql' => [
    'host'     => 'localhost',
    'port'     => 3306,
    'database' => 'smartfix',
    'username' => 'root',
    'password' => '', // Sesuaikan password
]
```

**PostgreSQL:**
```php
'pgsql' => [
    'host'     => 'localhost',
    'port'     => 5432,
    'database' => 'smartfix',
    'username' => 'postgres',
    'password' => 'postgres',
]
```

Edit `config/constants.php`:
```php
define('DB_DRIVER', 'mysql'); // atau 'pgsql'
```

### 5. Setup Uploads Folder
```bash
# Buat folder untuk uploads (otomatis dibuat saat upload)
mkdir public/uploads
chmod 777 public/uploads
```

### 6. Jalankan Aplikasi

Buka browser dan akses:
```
http://localhost/SMARTFIX/public/
```

## 👥 Default Credentials

### Admin
- **Email**: admin@smartfix.local
- **Password**: admin123

### Siswa
- **Email**: budi@smartfix.local
- **Password**: student123

### Petugas Maintenance
- **Email**: teknisi.listrik@smartfix.local
- **Password**: maint123

## 📋 Fitur Utama

### 1. **Pelaporan Kerusakan**
- Form laporan lengkap dengan upload foto
- Kategori & subkategori kerusakan
- Pemilihan lokasi dari denah sekolah
- Sistem prioritas otomatis

### 2. **Dashboard Siswa**
- Overview laporan (total, selesai, poin)
- Riwayat laporan dengan filter
- Leaderboard kontributor
- Rating sistem untuk perbaikan

### 3. **Dashboard Admin**
- Statistik laporan real-time
- Verifikasi & penolakan laporan
- Penugasan otomatis ke maintenance
- Heatmap kerusakan per lokasi
- Deteksi kerusakan berulang

### 4. **Dashboard Maintenance**
- Daftar tugas yang ditugaskan
- Status pekerjaan real-time
- Upload foto sebelum & sesudah
- Catatan perbaikan

### 5. **Sistem Poin**
- 10 poin untuk laporan valid
- 5 poin untuk rating positif
- Leaderboard siswa aktif

### 6. **Light/Dark Mode**
- Toggle otomatis berdasarkan preferensi sistem
- Simpan pilihan di localStorage
- Smooth transition

## 🔒 Keamanan

- **CSRF Protection**: Token verification pada setiap POST request
- **SQL Injection Prevention**: Prepared statements dengan PDO
- **Password Hashing**: BCrypt dengan cost 12
- **Input Sanitization**: htmlspecialchars() & trim()
- **Role-Based Access Control**: Middleware untuk setiap role

## 📊 Database Schema

### Tabel Utama
- **users**: Akun pengguna (siswa, admin, maintenance)
- **reports**: Laporan kerusakan
- **locations**: Lokasi/ruangan di sekolah
- **categories**: Kategori kerusakan
- **subcategories**: Subkategori detail
- **assignments**: Penugasan ke maintenance
- **maintenance_evidence**: Foto sebelum/sesudah
- **ratings**: Penilaian pengguna
- **notifications**: Notifikasi sistem
- **points**: Sistem poin siswa
- **activity_logs**: Log aktivitas

## 🎨 UI/UX Design

- **Color Scheme**: Modern blue (#2563EB), secondary gray (#64748B)
- **Typography**: Inter font family
- **Responsive**: Mobile-first design
- **Dark Mode**: CSS Variables theme system
- **Components**: Cards, buttons, forms, tables, badges

## 📝 API Endpoints (AJAX)

```
POST /index.php?action=get-subcategories
POST /index.php?action=submit-rating
POST /index.php?action=start-repair
POST /index.php?action=complete-task
POST /index.php?action=verify-report
POST /index.php?action=reject-report
```

## 🔧 Konfigurasi Tambahan

### Ubah Nama Aplikasi
Edit `config/constants.php`:
```php
define('APP_NAME', 'SMARTFIX');
define('APP_TITLE', 'School Maintenance Reporting System');
```

### Ubah Timeout Session
```php
define('SESSION_TIMEOUT', 3600); // 1 jam
```

### Mode Debug
```php
define('APP_DEBUG', false); // true untuk development
```

## 📱 Browser Support

- Chrome/Chromium (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers

## 🚨 Troubleshooting

### "Database connection failed"
1. Cek konfigurasi di `config/database.php`
2. Pastikan MySQL/PostgreSQL running
3. Pastikan database sudah dibuat

### "Headers already sent"
1. Hapus spasi/whitespace di akhir file PHP
2. Gunakan UTF-8 encoding tanpa BOM

### File upload tidak bekerja
1. Buat folder `public/uploads`
2. Set permission 777: `chmod 777 public/uploads`
3. Cek ukuran file (max 10MB)

### Dark mode tidak bekerja
1. Buka browser console (F12)
2. Run: `DarkMode.init()`
3. Cek localStorage support

## 📚 Additional Resources

- [Bootstrap 5 Docs](https://getbootstrap.com/docs/5.0/)
- [PHP PDO](https://www.php.net/manual/en/book.pdo.php)
- [CSS Variables](https://developer.mozilla.org/en-US/docs/Web/CSS/--*)

## 📄 Lisensi

Bebas digunakan untuk keperluan pendidikan dan non-komersial.

## ✉️ Support

Untuk pertanyaan atau laporan bug, silahkan hubungi administrator.

---

**Versi**: 1.0.0  
**Terakhir Update**: Juni 2024  
**Dibuat oleh**: Senior Software Engineer
