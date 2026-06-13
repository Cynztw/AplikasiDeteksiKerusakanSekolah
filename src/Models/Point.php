<?php
/**
 * Point Model
 * SMARTFIX - School Maintenance Reporting System
 */

namespace Models;

use Utils\Database;

class Point
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Add points
     */
    public function add($userId, $reportId, $points, $reason)
    {
        return $this->db->insert('points', [
            'user_id' => $userId,
            'report_id' => $reportId,
            'points' => $points,
            'reason' => $reason
        ]);
    }

    /**
     * Get total points for user
     */
    public function getTotal($userId)
    {
        $result = $this->db->queryOne(
            "SELECT COALESCE(SUM(points), 0) as total FROM points WHERE user_id = ?",
            [$userId]
        );
        return (int)$result['total'];
    }

    /**
     * Get points history
     */
    public function getHistory($userId, $limit = 20, $offset = 0)
    {
        return $this->db->queryAll(
            "SELECT * FROM points WHERE user_id = ? ORDER BY created_at DESC LIMIT ? OFFSET ?",
            [$userId, $limit, $offset]
        );
    }

    /**
     * Get leaderboard
     */
    public function getLeaderboard($limit = 10)
    {
        return $this->db->queryAll(
            "SELECT u.id, u.name, u.nisn, u.class, COALESCE(SUM(p.points), 0) as total_points
             FROM users u
             LEFT JOIN points p ON u.id = p.user_id
             WHERE u.role = 'student'
             GROUP BY u.id
             ORDER BY total_points DESC
             LIMIT ?",
            [$limit]
        );
    }
}
