<?php
/**
 * Report Model
 * SMARTFIX - School Maintenance Reporting System
 */

namespace Models;

use Utils\Database;
use Utils\Helper;

class Report
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Generate report number
     */
    private function generateReportNumber()
    {
        $date = date('Y-m-d');
        $count = $this->db->count('reports', "DATE(created_at) = ?", [$date]);
        $number = str_pad($count + 1, 3, '0', STR_PAD_LEFT);
        return 'RPT-' . date('Ymd') . '-' . $number;
    }

    /**
     * Create report
     */
    public function create($userId, $locationId, $categoryId, $subcategoryId, $title, $description, $photoFile = null)
    {
        $reportNumber = $this->generateReportNumber();
        
        // Calculate priority
        $category = $this->db->queryOne(
            "SELECT c.code FROM categories c JOIN subcategories sc ON c.id = sc.category_id WHERE sc.id = ?",
            [$subcategoryId]
        );
        
        $subcategory = $this->db->queryOne(
            "SELECT code FROM subcategories WHERE id = ?",
            [$subcategoryId]
        );

        $priority = Helper::calculatePriority($subcategory['code']);

        // Handle photo upload
        $photoPath = null;
        if ($photoFile && isset($photoFile['tmp_name']) && !empty($photoFile['tmp_name'])) {
            $upload = \Utils\Upload::saveFile($photoFile, 'reports/');
            if ($upload['success']) {
                $photoPath = $upload['filename'];
            }
        }

        try {
            $id = $this->db->insert('reports', [
                'report_number' => $reportNumber,
                'user_id' => $userId,
                'location_id' => $locationId,
                'category_id' => $categoryId,
                'subcategory_id' => $subcategoryId,
                'title' => $title,
                'description' => $description,
                'photo' => $photoPath,
                'priority' => $priority
            ]);

            // Add points to student
            $this->db->insert('points', [
                'user_id' => $userId,
                'report_id' => $id,
                'points' => POINTS_VALID_REPORT,
                'reason' => 'Laporan baru diterima'
            ]);

            // Create notification for admin
            $this->createNotification(
                null, // admin id - bisa di-set dinamis
                $id,
                'report_created',
                'Laporan Baru',
                "Laporan baru dari siswa tentang {$title}"
            );

            return ['success' => true, 'id' => $id, 'report_number' => $reportNumber];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Gagal membuat laporan'];
        }
    }

    /**
     * Get report by ID
     */
    public function getById($id)
    {
        return $this->db->queryOne(
            "SELECT r.*, 
                    u.name as user_name, u.nisn, u.class,
                    l.name as location_name,
                    c.name as category_name,
                    sc.name as subcategory_name
             FROM reports r
             LEFT JOIN users u ON r.user_id = u.id
             LEFT JOIN locations l ON r.location_id = l.id
             LEFT JOIN categories c ON r.category_id = c.id
             LEFT JOIN subcategories sc ON r.subcategory_id = sc.id
             WHERE r.id = ?",
            [$id]
        );
    }

    /**
     * Get all reports
     */
    public function getAll($filters = [], $limit = 20, $offset = 0)
    {
        $sql = "SELECT r.*, 
                    u.name as user_name, u.nisn, u.class,
                    l.name as location_name,
                    c.name as category_name,
                    sc.name as subcategory_name
             FROM reports r
             LEFT JOIN users u ON r.user_id = u.id
             LEFT JOIN locations l ON r.location_id = l.id
             LEFT JOIN categories c ON r.category_id = c.id
             LEFT JOIN subcategories sc ON r.subcategory_id = sc.id
             WHERE 1=1";

        $params = [];

        if (!empty($filters['status'])) {
            $sql .= " AND r.status = ?";
            $params[] = $filters['status'];
        }

        if (!empty($filters['priority'])) {
            $sql .= " AND r.priority = ?";
            $params[] = $filters['priority'];
        }

        if (!empty($filters['location_id'])) {
            $sql .= " AND r.location_id = ?";
            $params[] = $filters['location_id'];
        }

        if (!empty($filters['category_id'])) {
            $sql .= " AND r.category_id = ?";
            $params[] = $filters['category_id'];
        }

        if (!empty($filters['user_id'])) {
            $sql .= " AND r.user_id = ?";
            $params[] = $filters['user_id'];
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (r.title LIKE ? OR r.description LIKE ?)";
            $search = '%' . $filters['search'] . '%';
            $params[] = $search;
            $params[] = $search;
        }

        $sql .= " ORDER BY r.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;

        return $this->db->queryAll($sql, $params);
    }

    /**
     * Get reports count
     */
    public function count($filters = [])
    {
        $sql = "SELECT COUNT(*) as count FROM reports WHERE 1=1";
        $params = [];

        if (!empty($filters['status'])) {
            $sql .= " AND status = ?";
            $params[] = $filters['status'];
        }

        if (!empty($filters['priority'])) {
            $sql .= " AND priority = ?";
            $params[] = $filters['priority'];
        }

        if (!empty($filters['location_id'])) {
            $sql .= " AND location_id = ?";
            $params[] = $filters['location_id'];
        }

        if (!empty($filters['category_id'])) {
            $sql .= " AND category_id = ?";
            $params[] = $filters['category_id'];
        }

        if (!empty($filters['user_id'])) {
            $sql .= " AND user_id = ?";
            $params[] = $filters['user_id'];
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (title LIKE ? OR description LIKE ?)";
            $search = '%' . $filters['search'] . '%';
            $params[] = $search;
            $params[] = $search;
        }

        $result = $this->db->queryOne($sql, $params);
        return (int)$result['count'];
    }

    /**
     * Update status
     */
    public function updateStatus($id, $status, $reason = null)
    {
        $data = ['status' => $status];

        if ($status === 'processing') {
            $data['verified_at'] = date('Y-m-d H:i:s');
        } elseif ($status === 'in_repair') {
            $data['repair_started_at'] = date('Y-m-d H:i:s');
        } elseif ($status === 'completed') {
            $data['completed_at'] = date('Y-m-d H:i:s');
        } elseif ($status === 'rejected') {
            $data['rejection_reason'] = $reason;
        }

        return $this->db->update('reports', $data, 'id = ?', [$id]);
    }

    /**
     * Get heatmap data (lokasi dengan kerusakan terbanyak)
     */
    public function getHeatmapData()
    {
        return $this->db->queryAll(
            "SELECT l.id, l.code, l.name, COUNT(r.id) as damage_count
             FROM locations l
             LEFT JOIN reports r ON l.id = r.location_id
             GROUP BY l.id
             ORDER BY damage_count DESC"
        );
    }

    /**
     * Get repeated damage (kerusakan berulang)
     */
    public function getRepeatedDamage()
    {
        return $this->db->queryAll(
            "SELECT l.id, l.name, COUNT(r.id) as damage_count,
                    CASE 
                        WHEN COUNT(r.id) >= 10 THEN 'CRITICAL'
                        WHEN COUNT(r.id) >= 5 THEN 'HIGH'
                        ELSE 'MEDIUM'
                    END as risk_level
             FROM reports r
             JOIN locations l ON r.location_id = l.id
             WHERE r.status IN ('completed', 'in_repair')
             GROUP BY l.id
             HAVING COUNT(r.id) >= 3
             ORDER BY damage_count DESC"
        );
    }

    /**
     * Get statistics
     */
    public function getStatistics()
    {
        return [
            'total' => $this->count(),
            'pending' => $this->count(['status' => 'pending_verification']),
            'processing' => $this->count(['status' => 'processing']),
            'in_repair' => $this->count(['status' => 'in_repair']),
            'completed' => $this->count(['status' => 'completed']),
            'rejected' => $this->count(['status' => 'rejected']),
        ];
    }

    /**
     * Create notification
     */
    private function createNotification($userId, $reportId, $type, $title, $message)
    {
        $this->db->insert('notifications', [
            'user_id' => $userId,
            'report_id' => $reportId,
            'type' => $type,
            'title' => $title,
            'message' => $message
        ]);
    }

    /**
     * Get dashboard data
     */
    public function getDashboardData()
    {
        return [
            'stats' => $this->getStatistics(),
            'recent_reports' => $this->getAll([], 5, 0),
            'heatmap_data' => $this->getHeatmapData(),
            'repeated_damage' => $this->getRepeatedDamage()
        ];
    }
}
