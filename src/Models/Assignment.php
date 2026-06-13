<?php
/**
 * Assignment Model
 * SMARTFIX - School Maintenance Reporting System
 */

namespace Models;

use Utils\Database;

class Assignment
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Create assignment
     */
    public function create($reportId, $assignedTo, $assignedBy)
    {
        return $this->db->insert('assignments', [
            'report_id' => $reportId,
            'assigned_to' => $assignedTo,
            'assigned_by' => $assignedBy
        ]);
    }

    /**
     * Get assignment by report ID
     */
    public function getByReportId($reportId)
    {
        return $this->db->queryOne(
            "SELECT a.*, u.name as assigned_to_name, admin.name as assigned_by_name
             FROM assignments a
             LEFT JOIN users u ON a.assigned_to = u.id
             LEFT JOIN users admin ON a.assigned_by = admin.id
             WHERE a.report_id = ?",
            [$reportId]
        );
    }

    /**
     * Get assignments for maintenance staff
     */
    public function getByUserId($userId)
    {
        return $this->db->queryAll(
            "SELECT a.*, r.*, l.name as location_name, c.name as category_name
             FROM assignments a
             JOIN reports r ON a.report_id = r.id
             LEFT JOIN locations l ON r.location_id = l.id
             LEFT JOIN categories c ON r.category_id = c.id
             WHERE a.assigned_to = ?
             ORDER BY r.priority DESC, r.created_at DESC",
            [$userId]
        );
    }

    /**
     * Update assignment
     */
    public function update($id, $data)
    {
        return $this->db->update('assignments', $data, 'id = ?', [$id]);
    }

    /**
     * Delete assignment
     */
    public function delete($id)
    {
        return $this->db->delete('assignments', 'id = ?', [$id]);
    }

    /**
     * Get active assignments count
     */
    public function getActiveCount($userId)
    {
        $result = $this->db->queryOne(
            "SELECT COUNT(*) as count FROM assignments a
             JOIN reports r ON a.report_id = r.id
             WHERE a.assigned_to = ? AND r.status IN ('processing', 'in_repair')",
            [$userId]
        );
        return (int)$result['count'];
    }
}
