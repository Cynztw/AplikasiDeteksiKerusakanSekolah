<?php
/**
 * Rating Model
 * SMARTFIX - School Maintenance Reporting System
 */

namespace Models;

use Utils\Database;

class Rating
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Create rating
     */
    public function create($reportId, $userId, $rating, $comment = '')
    {
        if ($rating < 1 || $rating > 5) {
            return ['success' => false, 'message' => 'Rating harus antara 1-5'];
        }

        try {
            $this->db->insert('ratings', [
                'report_id' => $reportId,
                'user_id' => $userId,
                'rating' => $rating,
                'comment' => $comment
            ]);

            // Add points if rating is positive
            if ($rating >= 4) {
                $this->db->insert('points', [
                    'user_id' => $userId,
                    'report_id' => $reportId,
                    'points' => POINTS_HELPFUL_RATING,
                    'reason' => 'Rating positif untuk laporan'
                ]);
            }

            return ['success' => true];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Gagal menyimpan rating'];
        }
    }

    /**
     * Get rating by report ID
     */
    public function getByReportId($reportId)
    {
        return $this->db->queryOne(
            "SELECT * FROM ratings WHERE report_id = ?",
            [$reportId]
        );
    }

    /**
     * Get rating by report ID and user ID
     */
    public function getByReportAndUser($reportId, $userId)
    {
        return $this->db->queryOne(
            "SELECT * FROM ratings WHERE report_id = ? AND user_id = ?",
            [$reportId, $userId]
        );
    }

    /**
     * Get all ratings
     */
    public function getAll($limit = 20, $offset = 0)
    {
        return $this->db->queryAll(
            "SELECT r.*, u.name as user_name, rp.title as report_title
             FROM ratings r
             LEFT JOIN users u ON r.user_id = u.id
             LEFT JOIN reports rp ON r.report_id = rp.id
             ORDER BY r.created_at DESC
             LIMIT ? OFFSET ?",
            [$limit, $offset]
        );
    }

    /**
     * Get average rating
     */
    public function getAverageRating()
    {
        $result = $this->db->queryOne(
            "SELECT AVG(rating) as average, COUNT(*) as total FROM ratings"
        );
        return $result;
    }

    /**
     * Update rating
     */
    public function update($id, $data)
    {
        return $this->db->update('ratings', $data, 'id = ?', [$id]);
    }

    /**
     * Delete rating
     */
    public function delete($id)
    {
        return $this->db->delete('ratings', 'id = ?', [$id]);
    }
}
