<?php
/**
 * Notification Model
 * SMARTFIX - School Maintenance Reporting System
 */

namespace Models;

use Utils\Database;

class Notification
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Create notification
     */
    public function create($userId, $reportId, $type, $title, $message, $data = [])
    {
        return $this->db->insert('notifications', [
            'user_id' => $userId,
            'report_id' => $reportId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => !empty($data) ? json_encode($data) : null
        ]);
    }

    /**
     * Get notifications for user
     */
    public function getByUserId($userId, $limit = 20, $offset = 0)
    {
        return $this->db->queryAll(
            "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT ? OFFSET ?",
            [$userId, $limit, $offset]
        );
    }

    /**
     * Get unread notifications
     */
    public function getUnread($userId)
    {
        return $this->db->queryAll(
            "SELECT * FROM notifications WHERE user_id = ? AND is_read = 0 ORDER BY created_at DESC",
            [$userId]
        );
    }

    /**
     * Get unread count
     */
    public function getUnreadCount($userId)
    {
        $result = $this->db->queryOne(
            "SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0",
            [$userId]
        );
        return (int)$result['count'];
    }

    /**
     * Mark as read
     */
    public function markAsRead($id)
    {
        return $this->db->update('notifications', ['is_read' => 1], 'id = ?', [$id]);
    }

    /**
     * Mark all as read
     */
    public function markAllAsRead($userId)
    {
        return $this->db->update('notifications', ['is_read' => 1], 'user_id = ?', [$userId]);
    }

    /**
     * Delete notification
     */
    public function delete($id)
    {
        return $this->db->delete('notifications', 'id = ?', [$id]);
    }

    /**
     * Delete old notifications (older than 30 days)
     */
    public function deleteOld()
    {
        return $this->db->delete(
            'notifications',
            "created_at < DATE_SUB(NOW(), INTERVAL 30 DAY)"
        );
    }
}
