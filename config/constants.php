<?php
/**
 * Application Constants
 * SMARTFIX - School Maintenance Reporting System
 */

// Application
if (!defined('APP_NAME')) define('APP_NAME', 'SMARTFIX');
if (!defined('APP_VERSION')) define('APP_VERSION', '1.0.0');
if (!defined('APP_TITLE')) define('APP_TITLE', 'School Maintenance Reporting System');
if (!defined('APP_ENV')) define('APP_ENV', 'production');
if (!defined('APP_DEBUG')) define('APP_DEBUG', true);

// Database Driver (mysql or pgsql)
if (!defined('DB_DRIVER')) define('DB_DRIVER', 'mysql');

// Paths
if (!defined('BASE_PATH')) define('BASE_PATH', dirname(dirname(__FILE__)));
if (!defined('PUBLIC_PATH')) define('PUBLIC_PATH', BASE_PATH . '/public');
if (!defined('VIEWS_PATH')) define('VIEWS_PATH', BASE_PATH . '/views');
if (!defined('UPLOADS_PATH')) define('UPLOADS_PATH', PUBLIC_PATH . '/uploads');
if (!defined('UPLOADS_URL')) define('UPLOADS_URL', '/SMARTFIX/public/uploads');

// Session
if (!defined('SESSION_TIMEOUT')) define('SESSION_TIMEOUT', 3600); // 1 hour
if (!defined('SESSION_NAME')) define('SESSION_NAME', 'SMARTFIX_SESSION');

// File Upload
if (!defined('MAX_FILE_SIZE')) define('MAX_FILE_SIZE', 10485760); // 10MB
if (!defined('ALLOWED_EXTENSIONS')) define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);
if (!defined('UPLOAD_DIR')) define('UPLOAD_DIR', 'uploads/');

// User Roles
if (!defined('ROLE_STUDENT')) define('ROLE_STUDENT', 'student');
if (!defined('ROLE_ADMIN')) define('ROLE_ADMIN', 'admin');
if (!defined('ROLE_MAINTENANCE')) define('ROLE_MAINTENANCE', 'maintenance');

// Report Status
if (!defined('STATUS_PENDING_VERIFICATION')) define('STATUS_PENDING_VERIFICATION', 'pending_verification');
if (!defined('STATUS_PROCESSING')) define('STATUS_PROCESSING', 'processing');
if (!defined('STATUS_IN_REPAIR')) define('STATUS_IN_REPAIR', 'in_repair');
if (!defined('STATUS_COMPLETED')) define('STATUS_COMPLETED', 'completed');
if (!defined('STATUS_REJECTED')) define('STATUS_REJECTED', 'rejected');

// Priority Levels
if (!defined('PRIORITY_LOW')) define('PRIORITY_LOW', 'low');
if (!defined('PRIORITY_MEDIUM')) define('PRIORITY_MEDIUM', 'medium');
if (!defined('PRIORITY_HIGH')) define('PRIORITY_HIGH', 'high');
if (!defined('PRIORITY_URGENT')) define('PRIORITY_URGENT', 'urgent');

// Categories
$CATEGORIES = [
    'listrik' => 'Listrik',
    'sanitasi' => 'Sanitasi',
    'furnitur' => 'Furnitur',
    'teknologi' => 'Teknologi',
    'bangunan' => 'Bangunan'
];

$SUBCATEGORIES = [
    'listrik' => [
        'lampu_mati' => 'Lampu Mati',
        'stop_kontak_rusak' => 'Stop Kontak Rusak',
        'kabel_putus' => 'Kabel Putus',
        'saklar_rusak' => 'Saklar Rusak',
        'mcb_bermasalah' => 'MCB Bermasalah'
    ],
    'sanitasi' => [
        'toilet_tidak_bisa_flush' => 'Toilet Tidak Bisa Di-flush',
        'air_tidak_mengalir' => 'Air Tidak Mengalir',
        'kloset_bocor' => 'Kloset Bocor',
        'keran_bocor' => 'Keran Bocor',
        'wastafel_rusak' => 'Wastafel Rusak',
        'saluran_mampet' => 'Saluran Mampet',
        'pintu_toilet_rusak' => 'Pintu Toilet Rusak',
        'lampu_toilet_mati' => 'Lampu Toilet Mati',
        'bau_tidak_sedap' => 'Bau Tidak Sedap'
    ],
    'furnitur' => [
        'kursi_rusak' => 'Kursi Rusak',
        'meja_rusak' => 'Meja Rusak',
        'lemari_rusak' => 'Lemari Rusak',
        'papan_tulis_rusak' => 'Papan Tulis Rusak'
    ],
    'teknologi' => [
        'komputer_rusak' => 'Komputer Rusak',
        'proyektor_rusak' => 'Proyektor Rusak',
        'printer_rusak' => 'Printer Rusak',
        'internet_bermasalah' => 'Internet Bermasalah',
        'speaker_rusak' => 'Speaker Rusak'
    ],
    'bangunan' => [
        'atap_bocor' => 'Atap Bocor',
        'cat_mengelupas' => 'Cat Mengelupas',
        'dinding_retak' => 'Dinding Retak',
        'jendela_rusak' => 'Jendela Rusak',
        'pintu_rusak' => 'Pintu Rusak'
    ]
];

// Locations (Denah Sekolah)
$LOCATIONS = [
    'kelas_x_1' => 'Kelas X-1',
    'kelas_x_2' => 'Kelas X-2',
    'kelas_xi_ipa_1' => 'Kelas XI IPA 1',
    'kelas_xi_ipa_2' => 'Kelas XI IPA 2',
    'perpustakaan' => 'Perpustakaan',
    'lab_komputer' => 'Laboratorium Komputer',
    'lab_ipa' => 'Laboratorium IPA',
    'uks' => 'UKS',
    'toilet_timur' => 'Toilet Timur',
    'toilet_barat' => 'Toilet Barat',
    'kantin' => 'Kantin',
    'aula' => 'Aula',
    'lapangan' => 'Lapangan',
    'mushola' => 'Mushola',
    'ruang_guru' => 'Ruang Guru',
    'ruang_tu' => 'Ruang TU'
];

// Priority Assignment Rules
$PRIORITY_RULES = [
    'urgent' => ['toilet_tidak_bisa_flush', 'air_tidak_mengalir', 'saluran_mampet', 'lampu_mati'],
    'high' => ['kloset_bocor', 'keran_bocor', 'atap_bocor', 'internet_bermasalah', 'komputer_rusak'],
    'medium' => ['kursi_rusak', 'meja_rusak', 'saklar_rusak', 'stop_kontak_rusak'],
    'low' => ['cat_mengelupas', 'bau_tidak_sedap', 'papan_tulis_rusak']
];

// Points System
if (!defined('POINTS_VALID_REPORT')) define('POINTS_VALID_REPORT', 10);
if (!defined('POINTS_HELPFUL_RATING')) define('POINTS_HELPFUL_RATING', 5);

// Pagination
if (!defined('ITEMS_PER_PAGE')) define('ITEMS_PER_PAGE', 20);
