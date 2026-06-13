<?php
/**
 * Helper Functions
 * SMARTFIX - School Maintenance Reporting System
 */

namespace Utils;

class Helper
{
    /**
     * Redirect
     */
    public static function redirect($url)
    {
        header('Location: ' . $url);
        exit;
    }

    /**
     * JSON response
     */
    public static function json($data, $statusCode = 200)
    {
        header('Content-Type: application/json');
        http_response_code($statusCode);
        echo json_encode($data);
        exit;
    }

    /**
     * Get user from session
     */
    public static function getUser()
    {
        return $_SESSION['user'] ?? null;
    }

    /**
     * Check if user is authenticated
     */
    public static function isAuthenticated()
    {
        return isset($_SESSION['user']);
    }

    /**
     * Check user role
     */
    public static function hasRole($role)
    {
        if (!self::isAuthenticated()) {
            return false;
        }
        return $_SESSION['user']['role'] === $role;
    }

    /**
     * Format date
     */
    public static function formatDate($date, $format = 'd M Y')
    {
        if (empty($date)) return '-';
        return date($format, strtotime($date));
    }

    /**
     * Format datetime
     */
    public static function formatDateTime($datetime, $format = 'd M Y H:i')
    {
        if (empty($datetime)) return '-';
        return date($format, strtotime($datetime));
    }

    /**
     * Time ago
     */
    public static function timeAgo($datetime)
    {
        $now = new \DateTime();
        $ago = new \DateTime($datetime);
        $diff = $now->diff($ago);

        if ($diff->y > 0) return $diff->y . ' tahun lalu';
        if ($diff->m > 0) return $diff->m . ' bulan lalu';
        if ($diff->d > 0) return $diff->d . ' hari lalu';
        if ($diff->h > 0) return $diff->h . ' jam lalu';
        if ($diff->i > 0) return $diff->i . ' menit lalu';
        return 'baru saja';
    }

    /**
     * Get status badge
     */
    public static function getStatusBadge($status)
    {
        $badges = [
            'pending_verification' => '<span class="badge bg-warning">Menunggu Verifikasi</span>',
            'processing' => '<span class="badge bg-info">Diproses</span>',
            'in_repair' => '<span class="badge bg-primary">Dalam Perbaikan</span>',
            'completed' => '<span class="badge bg-success">Selesai</span>',
            'rejected' => '<span class="badge bg-danger">Ditolak</span>'
        ];
        return $badges[$status] ?? '<span class="badge bg-secondary">Tidak Diketahui</span>';
    }

    /**
     * Get priority badge
     */
    public static function getPriorityBadge($priority)
    {
        $badges = [
            'low' => '<span class="badge bg-success">Rendah</span>',
            'medium' => '<span class="badge bg-warning">Sedang</span>',
            'high' => '<span class="badge bg-danger">Tinggi</span>',
            'urgent' => '<span class="badge bg-danger" style="background-color: #dc3545 !important;">URGENT</span>'
        ];
        return $badges[$priority] ?? '<span class="badge bg-secondary">Tidak Diketahui</span>';
    }

    /**
     * Format currency
     */
    public static function formatCurrency($amount)
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    /**
     * Get file extension
     */
    public static function getFileExtension($filename)
    {
        return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    }

    /**
     * Generate unique filename
     */
    public static function generateUniqueFilename($originalName)
    {
        $ext = self::getFileExtension($originalName);
        $name = pathinfo($originalName, PATHINFO_FILENAME);
        $name = preg_replace('/[^a-zA-Z0-9_-]/', '_', $name);
        return $name . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    }

    /**
     * Calculate priority from category
     */
    public static function calculatePriority($subcategory)
    {
        global $PRIORITY_RULES;
        
        foreach ($PRIORITY_RULES as $priority => $categories) {
            if (in_array($subcategory, $categories)) {
                return $priority;
            }
        }
        return 'medium';
    }

    /**
     * Get assigned team for category
     */
    public static function getAssignedTeam($category)
    {
        $teams = [
            'listrik' => 'Teknisi Listrik',
            'sanitasi' => 'Tim Sanitasi',
            'furnitur' => 'Tim Furnitur',
            'teknologi' => 'IT Support',
            'bangunan' => 'Tim Bangunan'
        ];
        return $teams[$category] ?? 'Tim Umum';
    }

    /**
     * Pagination
     */
    public static function paginate($totalItems, $currentPage = 1, $itemsPerPage = ITEMS_PER_PAGE)
    {
        $totalPages = ceil($totalItems / $itemsPerPage);
        $offset = ($currentPage - 1) * $itemsPerPage;
        
        return [
            'total' => $totalItems,
            'perPage' => $itemsPerPage,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'offset' => $offset,
            'hasNextPage' => $currentPage < $totalPages,
            'hasPreviousPage' => $currentPage > 1
        ];
    }

    /**
     * Get category label
     */
    public static function getCategoryLabel($key)
    {
        global $CATEGORIES;
        return $CATEGORIES[$key] ?? $key;
    }

    /**
     * Get location label
     */
    public static function getLocationLabel($key)
    {
        global $LOCATIONS;
        return $LOCATIONS[$key] ?? $key;
    }

    /**
     * Get subcategory label
     */
    public static function getSubcategoryLabel($category, $subcategory)
    {
        global $SUBCATEGORIES;
        return $SUBCATEGORIES[$category][$subcategory] ?? $subcategory;
    }
}
