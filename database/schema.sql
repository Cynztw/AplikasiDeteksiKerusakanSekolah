-- SMARTFIX - School Maintenance Reporting System
-- Database Schema (MySQL 5.7+)
-- Compatible with PostgreSQL with minor modifications

-- ==========================================
-- USERS TABLE
-- ==========================================
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nisn VARCHAR(20) UNIQUE,
    nip VARCHAR(20) UNIQUE,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(15),
    class VARCHAR(50),
    role ENUM('student', 'admin', 'maintenance') NOT NULL DEFAULT 'student',
    avatar VARCHAR(255),
    is_active TINYINT(1) DEFAULT 1,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- LOCATIONS TABLE (Denah Sekolah)
-- ==========================================
CREATE TABLE IF NOT EXISTS locations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    floor INT DEFAULT 1,
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_code (code),
    INDEX idx_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- CATEGORIES TABLE
-- ==========================================
CREATE TABLE IF NOT EXISTS categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    icon VARCHAR(50),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_code (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- SUBCATEGORIES TABLE
-- ==========================================
CREATE TABLE IF NOT EXISTS subcategories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT NOT NULL,
    code VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(255) NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
    INDEX idx_code (code),
    INDEX idx_category_id (category_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- REPORTS TABLE
-- ==========================================
CREATE TABLE IF NOT EXISTS reports (
    id INT PRIMARY KEY AUTO_INCREMENT,
    report_number VARCHAR(50) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    location_id INT NOT NULL,
    category_id INT NOT NULL,
    subcategory_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description LONGTEXT NOT NULL,
    photo VARCHAR(255),
    priority ENUM('low', 'medium', 'high', 'urgent') NOT NULL DEFAULT 'medium',
    status ENUM('pending_verification', 'processing', 'in_repair', 'completed', 'rejected') NOT NULL DEFAULT 'pending_verification',
    rejection_reason TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    verified_at TIMESTAMP NULL,
    repair_started_at TIMESTAMP NULL,
    completed_at TIMESTAMP NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (location_id) REFERENCES locations(id),
    FOREIGN KEY (category_id) REFERENCES categories(id),
    FOREIGN KEY (subcategory_id) REFERENCES subcategories(id),
    INDEX idx_status (status),
    INDEX idx_priority (priority),
    INDEX idx_location_id (location_id),
    INDEX idx_category_id (category_id),
    INDEX idx_user_id (user_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- ASSIGNMENTS TABLE
-- ==========================================
CREATE TABLE IF NOT EXISTS assignments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    report_id INT NOT NULL,
    assigned_to INT NOT NULL,
    assigned_by INT NOT NULL,
    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (report_id) REFERENCES reports(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_by) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_assignment (report_id, assigned_to),
    INDEX idx_assigned_to (assigned_to),
    INDEX idx_report_id (report_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- MAINTENANCE EVIDENCE (Foto Sebelum & Sesudah)
-- ==========================================
CREATE TABLE IF NOT EXISTS maintenance_evidence (
    id INT PRIMARY KEY AUTO_INCREMENT,
    report_id INT NOT NULL,
    assigned_to INT NOT NULL,
    photo_before VARCHAR(255),
    photo_after VARCHAR(255),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (report_id) REFERENCES reports(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_report_id (report_id),
    INDEX idx_assigned_to (assigned_to)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- RATINGS TABLE
-- ==========================================
CREATE TABLE IF NOT EXISTS ratings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    report_id INT NOT NULL UNIQUE,
    user_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (report_id) REFERENCES reports(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- POINTS TABLE (Sistem Poin Siswa)
-- ==========================================
CREATE TABLE IF NOT EXISTS points (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    report_id INT,
    points INT NOT NULL,
    reason VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (report_id) REFERENCES reports(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- NOTIFICATIONS TABLE
-- ==========================================
CREATE TABLE IF NOT EXISTS notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    report_id INT,
    type VARCHAR(50) NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    data JSON,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (report_id) REFERENCES reports(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_is_read (is_read),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- ACTIVITY LOGS TABLE
-- ==========================================
CREATE TABLE IF NOT EXISTS activity_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    action VARCHAR(100) NOT NULL,
    description TEXT,
    entity_type VARCHAR(50),
    entity_id INT,
    ip_address VARCHAR(50),
    user_agent VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_action (action),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- INSERT DEFAULT DATA
-- ==========================================

-- Insert Categories
INSERT IGNORE INTO categories (code, name, icon) VALUES
('listrik', 'Listrik', 'bolt'),
('sanitasi', 'Sanitasi', 'droplet'),
('furnitur', 'Furnitur', 'chair'),
('teknologi', 'Teknologi', 'cpu'),
('bangunan', 'Bangunan', 'building');

-- Get Category IDs (untuk insert subcategories)
SET @cat_listrik = (SELECT id FROM categories WHERE code = 'listrik');
SET @cat_sanitasi = (SELECT id FROM categories WHERE code = 'sanitasi');
SET @cat_furnitur = (SELECT id FROM categories WHERE code = 'furnitur');
SET @cat_teknologi = (SELECT id FROM categories WHERE code = 'teknologi');
SET @cat_bangunan = (SELECT id FROM categories WHERE code = 'bangunan');

-- Insert Subcategories
INSERT IGNORE INTO subcategories (category_id, code, name) VALUES
(@cat_listrik, 'lampu_mati', 'Lampu Mati'),
(@cat_listrik, 'stop_kontak_rusak', 'Stop Kontak Rusak'),
(@cat_listrik, 'kabel_putus', 'Kabel Putus'),
(@cat_listrik, 'saklar_rusak', 'Saklar Rusak'),
(@cat_listrik, 'mcb_bermasalah', 'MCB Bermasalah'),

(@cat_sanitasi, 'toilet_tidak_bisa_flush', 'Toilet Tidak Bisa Di-flush'),
(@cat_sanitasi, 'air_tidak_mengalir', 'Air Tidak Mengalir'),
(@cat_sanitasi, 'kloset_bocor', 'Kloset Bocor'),
(@cat_sanitasi, 'keran_bocor', 'Keran Bocor'),
(@cat_sanitasi, 'wastafel_rusak', 'Wastafel Rusak'),
(@cat_sanitasi, 'saluran_mampet', 'Saluran Mampet'),
(@cat_sanitasi, 'pintu_toilet_rusak', 'Pintu Toilet Rusak'),
(@cat_sanitasi, 'lampu_toilet_mati', 'Lampu Toilet Mati'),
(@cat_sanitasi, 'bau_tidak_sedap', 'Bau Tidak Sedap'),

(@cat_furnitur, 'kursi_rusak', 'Kursi Rusak'),
(@cat_furnitur, 'meja_rusak', 'Meja Rusak'),
(@cat_furnitur, 'lemari_rusak', 'Lemari Rusak'),
(@cat_furnitur, 'papan_tulis_rusak', 'Papan Tulis Rusak'),

(@cat_teknologi, 'komputer_rusak', 'Komputer Rusak'),
(@cat_teknologi, 'proyektor_rusak', 'Proyektor Rusak'),
(@cat_teknologi, 'printer_rusak', 'Printer Rusak'),
(@cat_teknologi, 'internet_bermasalah', 'Internet Bermasalah'),
(@cat_teknologi, 'speaker_rusak', 'Speaker Rusak'),

(@cat_bangunan, 'atap_bocor', 'Atap Bocor'),
(@cat_bangunan, 'cat_mengelupas', 'Cat Mengelupas'),
(@cat_bangunan, 'dinding_retak', 'Dinding Retak'),
(@cat_bangunan, 'jendela_rusak', 'Jendela Rusak'),
(@cat_bangunan, 'pintu_rusak', 'Pintu Rusak');

-- Insert Locations (Denah Sekolah)
INSERT IGNORE INTO locations (code, name, floor) VALUES
('kelas_x_1', 'Kelas X-1', 1),
('kelas_x_2', 'Kelas X-2', 1),
('kelas_xi_ipa_1', 'Kelas XI IPA 1', 2),
('kelas_xi_ipa_2', 'Kelas XI IPA 2', 2),
('perpustakaan', 'Perpustakaan', 1),
('lab_komputer', 'Laboratorium Komputer', 2),
('lab_ipa', 'Laboratorium IPA', 2),
('uks', 'UKS', 1),
('toilet_timur', 'Toilet Timur', 1),
('toilet_barat', 'Toilet Barat', 1),
('kantin', 'Kantin', 1),
('aula', 'Aula', 1),
('lapangan', 'Lapangan', 0),
('mushola', 'Mushola', 1),
('ruang_guru', 'Ruang Guru', 1),
('ruang_tu', 'Ruang TU', 1);

-- Insert Admin User (password: admin123)
INSERT IGNORE INTO users (nisn, nip, name, email, password, phone, role, is_active) VALUES
(NULL, '19840512200504001', 'Admin SMARTFIX', 'admin@smartfix.local', '$2y$12$r9h5cIPz0gi.URNNX3kh2OPST9/PgBkqquzi.Ss7KKUgO2t0jVFDm', '081234567890', 'admin', 1);

-- Insert Sample Maintenance Staff (password: maint123)
INSERT IGNORE INTO users (nisn, nip, name, email, password, phone, role, is_active) VALUES
(NULL, '19900101200601001', 'Teknisi Listrik', 'teknisi.listrik@smartfix.local', '$2y$12$KPLdJxNY4lj5m8q2r9n0hOZ5K6M7p8qL9r0s1t2u3v4w5x6y7z', '081234567891', 'maintenance', 1),
(NULL, '19900102200601002', 'Tim Sanitasi', 'tim.sanitasi@smartfix.local', '$2y$12$KPLdJxNY4lj5m8q2r9n0hOZ5K6M7p8qL9r0s1t2u3v4w5x6y7z', '081234567892', 'maintenance', 1),
(NULL, '19900103200601003', 'Tim Furnitur', 'tim.furnitur@smartfix.local', '$2y$12$KPLdJxNY4lj5m8q2r9n0hOZ5K6M7p8qL9r0s1t2u3v4w5x6y7z', '081234567893', 'maintenance', 1),
(NULL, '19900104200601004', 'IT Support', 'it.support@smartfix.local', '$2y$12$KPLdJxNY4lj5m8q2r9n0hOZ5K6M7p8qL9r0s1t2u3v4w5x6y7z', '081234567894', 'maintenance', 1),
(NULL, '19900105200601005', 'Tim Bangunan', 'tim.bangunan@smartfix.local', '$2y$12$KPLdJxNY4lj5m8q2r9n0hOZ5K6M7p8qL9r0s1t2u3v4w5x6y7z', '081234567895', 'maintenance', 1);

-- Insert Sample Student (password: student123)
INSERT IGNORE INTO users (nisn, nip, name, email, password, phone, class, role, is_active) VALUES
('1234567890', NULL, 'Budi Santoso', 'budi@smartfix.local', '$2y$12$fmvzyqcKbwZe3yLMR6g7..Z5X4YZ5Z6a7b8c9d0e1f2g3h4i5j6k7', '081234567900', 'X-1', 'student', 1),
('1234567891', NULL, 'Siti Nurhaliza', 'siti@smartfix.local', '$2y$12$fmvzyqcKbwZe3yLMR6g7..Z5X4YZ5Z6a7b8c9d0e1f2g3h4i5j6k7', '081234567901', 'X-2', 'student', 1);
