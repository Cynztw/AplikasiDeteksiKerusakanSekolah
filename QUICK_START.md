# SMARTFIX - Quick Start Guide ⚡

Panduan cepat untuk mengalahkan SMARTFIX dalam 5 menit!

## 🚀 5-Minute Setup (Windows + Laragon)

### Step 1: Extract & Place Files
```
1. Copy folder SMARTFIX ke: C:\laragon\www\
2. Folder structure harus: C:\laragon\www\SMARTFIX\
```

### Step 2: Create Database
```bash
# Buka Laragon Terminal
# Atau buka Command Prompt di folder project

# Run setup script
setup.bat

# Atau manual:
mysql -u root -e "CREATE DATABASE smartfix CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root smartfix < database\schema.sql
```

### Step 3: Start Laragon
```
1. Buka Laragon
2. Klik "Start All"
3. Tunggu Apache & MySQL "green" ✓
```

### Step 4: Access Application
```
1. Buka browser
2. Kunjungi: http://localhost/SMARTFIX/public/
3. Auto-redirect ke login page ✅
```

### Step 5: Login & Test
```
Email: budi@smartfix.local
Password: student123
```

**Selesai! Aplikasi siap pakai.** ✨

---

## 📖 Understanding the App

### 3 User Roles

#### 👨‍🎓 Student (Siswa)
- **Login**: budi@smartfix.local / student123
- **Bisa**: Membuat laporan, lihat status, beri rating, lihat leaderboard
- **Halaman Utama**: Dashboard → My Reports

#### 👨‍💼 Admin
- **Login**: admin@smartfix.local / admin123
- **Bisa**: Verifikasi laporan, lihat heatmap, kelola data master
- **Halaman Utama**: Dashboard → Manage Reports

#### 🔧 Maintenance (Teknisi)
- **Login**: teknisi.listrik@smartfix.local / maint123
- **Bisa**: Lihat tugas, upload foto perbaikan, mark done
- **Halaman Utama**: Dashboard → My Tasks

---

## 🎯 Common Tasks

### Task 1: Buat Laporan (Student)

```
1. Login sebagai: budi@smartfix.local
2. Klik "Buat Laporan Baru"
3. Isi form:
   Location: Pilih ruangan
   Category: Pilih jenis kerusakan
   Subcategory: Pilih detail kerusakan
   Title: "Lampu Rusak", dll
   Description: Jelaskan masalah
   Photo: Upload foto kerusakan
4. Klik Submit
5. ✅ Laporan dibuat! Dapatkan +10 poin
```

### Task 2: Verifikasi Laporan (Admin)

```
1. Login sebagai: admin@smartfix.local
2. Klik "Manage Reports"
3. Cari laporan dengan status "Pending"
4. Klik tombol Verifikasi ✓
5. ✅ Laporan auto-assigned ke team
6. Status berubah ke "Processing"
```

### Task 3: Perbaiki Kerusakan (Maintenance)

```
1. Login sebagai: teknisi.listrik@smartfix.local
2. Klik "My Tasks"
3. Pilih task yang akan dikerjakan
4. Klik "Mulai Perbaikan"
5. Upload "Foto Sebelum"
6. Lakukan perbaikan...
7. Upload "Foto Sesudah"
8. Tambah catatan
9. Klik "Selesaikan Task"
10. ✅ Task selesai!
```

### Task 4: Beri Rating (Student)

```
1. Login sebagai: budi@smartfix.local
2. Klik "My Reports"
3. Cari laporan dengan status "Completed"
4. Klik "View Detail"
5. Scroll ke bawah → Rating Form
6. Pilih bintang (1-5)
7. Tambah komentar (opsional)
8. Klik "Submit"
9. ✅ Rating tersimpan! +5 poin jika rating 4-5
```

---

## 🎨 Features Overview

### Dashboard Features

**Student Dashboard**
- 📊 Statistik laporan Anda
- 📋 Daftar laporan terbaru
- 🏆 Leaderboard preview
- 🔗 Quick links ke fitur utama

**Admin Dashboard**
- 📈 Statistik semua laporan
- 🗺️ Heatmap kerusakan
- ⚠️ Kerusakan berulang
- 👥 User statistics

**Maintenance Dashboard**
- ✅ Daftar tugas aktif
- 📌 Prioritas setiap tugas
- 🎯 Quick access ke task detail

### Core Features

**Report System**
- ✅ Buat laporan dengan foto
- ✅ Auto priority calculation
- ✅ Status tracking (5 tahap)
- ✅ Photo documentation

**Verification System**
- ✅ Admin verifikasi laporan
- ✅ Auto assign ke maintenance
- ✅ Reject dengan alasan

**Task Management**
- ✅ Assign laporan ke team
- ✅ Track status perbaikan
- ✅ Before/after photo upload
- ✅ Task notes

**Rating & Points**
- ✅ 1-5 star rating system
- ✅ Point calculation (+10, +5)
- ✅ Leaderboard ranking
- ✅ Performance tracking

**Analysis**
- ✅ Heatmap visualization
- ✅ Repeated damage detection
- ✅ Risk level calculation
- ✅ Trend analysis

---

## 🌙 Dark Mode

### Toggle Dark Mode
```
1. Click theme button (top-right corner)
2. Page colors change
3. Preference saved automatically
4. Works on all pages
```

### Keyboard Shortcut
```
Press: Ctrl+Shift+L (if implemented)
Or: Just click the moon/sun icon
```

---

## 📱 Mobile Usage

### Responsive Design
```
✅ Works on phone (320px)
✅ Works on tablet (768px)
✅ Works on desktop (1920px)
✅ Touch-friendly buttons
✅ Easy navigation on mobile
```

### Recommended Mobile Access
```
1. Open browser on mobile
2. Visit: http://your-server-ip/SMARTFIX/public/
3. All features work on mobile
4. Optimized layout for small screens
```

---

## 🔑 Common Passwords

```
All demo accounts use these credentials:

Admin:
  Email: admin@smartfix.local
  Pass: admin123

Students:
  Email: budi@smartfix.local
  Email: siti@smartfix.local
  Pass: student123 (both)

Maintenance:
  Email: teknisi.listrik@smartfix.local
  Email: tim.sanitasi@smartfix.local
  Email: petugas.furnitur@smartfix.local
  Pass: maint123 (all)

** Change passwords after first login! **
```

---

## 🆘 Troubleshooting

### Problem: "Database connection failed"
**Solution:**
1. Open Laragon, click "Start All"
2. Wait for Apache & MySQL green ✓
3. Refresh browser page
4. Try again

### Problem: "Page not found"
**Solution:**
1. Make sure URL is: `http://localhost/SMARTFIX/public/`
2. Check folder path: `C:\laragon\www\SMARTFIX\`
3. Restart Apache in Laragon

### Problem: "Can't upload files"
**Solution:**
1. Make sure `public/uploads/` folder exists
2. If not, create it: `public/uploads/`
3. Try upload again

### Problem: "Dark mode not working"
**Solution:**
1. Press F12 to open Developer Tools
2. Run this in Console:
   ```javascript
   localStorage.clear();
   location.reload();
   ```
3. Click theme toggle again

### Problem: "Login not working"
**Solution:**
1. Clear browser cookies:
   - Press F12 → Application → Cookies → Delete
2. Close browser completely
3. Reopen and try login again
4. Make sure database is running

---

## 📊 Data Flow Visualization

```
STUDENT CREATES REPORT
    ↓
Report saved to DB (+10 points)
    ↓
ADMIN VERIFIES REPORT
    ↓
Auto-assign to maintenance team
    ↓
MAINTENANCE STARTS REPAIR
    ↓
Upload before/after photos
    ↓
Mark as completed
    ↓
STUDENT RATES REPAIR
    ↓
Rating saved (+5 points if 4-5 stars)
    ↓
Points added to leaderboard
    ↓
STUDENT APPEARS IN RANKING
```

---

## 🎯 Key Differences Between Roles

| Feature | Student | Admin | Maintenance |
|---------|---------|-------|-------------|
| Create Report | ✅ | ✗ | ✗ |
| View My Reports | ✅ | ✗ | ✗ |
| Verify Reports | ✗ | ✅ | ✗ |
| See All Reports | ✗ | ✅ | ✗ |
| Get Assigned Tasks | ✗ | ✗ | ✅ |
| Upload Evidence | ✗ | ✗ | ✅ |
| Rate Repairs | ✅ | ✗ | ✗ |
| View Leaderboard | ✅ | ✅ | ✗ |
| View Heatmap | ✗ | ✅ | ✗ |
| Manage Users | ✗ | ✅ | ✗ |

---

## 💡 Tips & Tricks

### Tip 1: Keyboard Navigation
```
Tab → Move to next field
Shift+Tab → Move to previous field
Enter → Submit form
```

### Tip 2: Search & Filter
```
Use filter dropdowns to narrow results
Type in search boxes to find specific reports
```

### Tip 3: Bulk Operations
```
Some admin pages allow bulk actions
Select multiple items + perform action
```

### Tip 4: Shortcuts (if implemented)
```
Ctrl+K → Quick search
Ctrl+D → Dashboard
Ctrl+L → Logout
```

---

## 📝 Files You Need to Know

```
index.php              → Main router (entry point)
config/database.php    → Database settings
config/constants.php   → App configuration
database/schema.sql    → Database structure
public/css/variables.css → Styling
public/js/app.js       → Frontend logic
views/                 → HTML templates
src/Models/            → Database logic
src/Controllers/       → Page logic
```

---

## 🔒 Security Reminders

1. **Change Default Passwords**
   - After setup, change demo account passwords
   - Go to: Account → Ganti Password

2. **Keep Database Secure**
   - Don't expose database credentials
   - Use strong password for production
   - Keep MySQL/PostgreSQL updated

3. **Backup Regularly**
   - Backup database monthly
   - Backup files in case of disaster
   - Test restores

4. **Use HTTPS in Production**
   - Install SSL certificate
   - Force HTTPS redirect
   - Enable secure cookies

---

## 🚀 Next Steps

1. **Explore the App**
   - Try all 3 roles
   - Test all features
   - Check dark mode

2. **Customize**
   - Change colors: Edit `public/css/variables.css`
   - Change location: Edit `config/constants.php`
   - Change categories: Edit database

3. **Deploy**
   - Read `DEPLOYMENT_GUIDE.md` for production
   - Configure SSL certificate
   - Setup automated backups

4. **Add Users**
   - Admin can create new accounts
   - Or manually add to database
   - See `README.md` for details

---

## 📚 Need More Help?

- **Installation Issues** → Read `SETUP.md`
- **Testing Guide** → Read `TESTING_GUIDE.md`
- **API Documentation** → Read `API_DOCUMENTATION.md`
- **Deployment** → Read `DEPLOYMENT_GUIDE.md`
- **Troubleshooting** → Read `README.md`
- **Complete Info** → Read `FINAL_SUMMARY.md`

---

## ✅ Quick Checklist

Setup Complete When:
- [x] Folder extracted to `C:\laragon\www\SMARTFIX`
- [x] Database created and schema imported
- [x] Laragon started (Apache & MySQL green)
- [x] Can access `http://localhost/SMARTFIX/public/`
- [x] Can login with budi@smartfix.local
- [x] Can create report
- [x] Dashboard shows data

**If all checked ✓ → You're ready to go!**

---

## 🎉 Congratulations!

You now have a complete, production-ready school maintenance reporting system!

**Happy Coding!** 🚀

---

**Version**: 1.0  
**Last Updated**: January 2024  
**Support**: See README.md
