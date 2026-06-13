<?php
/**
 * Maintenance Evidence Model
 * SMARTFIX - School Maintenance Reporting System
 */

namespace Models;

use Utils\Database;

class MaintenanceEvidence
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Create evidence record
     */
    public function create($reportId, $assignedTo, $photoBefore = null, $photoAfter = null, $notes = '')
    {
        return $this->db->insert('maintenance_evidence', [
            'report_id' => $reportId,
            'assigned_to' => $assignedTo,
            'photo_before' => $photoBefore,
            'photo_after' => $photoAfter,
            'notes' => $notes
        ]);
    }

    /**
     * Get evidence by report ID
     */
    public function getByReportId($reportId)
    {
        return $this->db->queryOne(
            "SELECT * FROM maintenance_evidence WHERE report_id = ? ORDER BY created_at DESC LIMIT 1",
            [$reportId]
        );
    }

    /**
     * Get evidence by report ID (all)
     */
    public function getAllByReportId($reportId)
    {
        return $this->db->queryAll(
            "SELECT * FROM maintenance_evidence WHERE report_id = ? ORDER BY created_at DESC",
            [$reportId]
        );
    }

    /**
     * Update evidence
     */
    public function update($id, $data)
    {
        return $this->db->update('maintenance_evidence', $data, 'id = ?', [$id]);
    }

    /**
     * Update photo before
     */
    public function updatePhotoBefore($reportId, $photoBefore)
    {
        return $this->db->update(
            'maintenance_evidence',
            ['photo_before' => $photoBefore],
            'report_id = ?',
            [$reportId]
        );
    }

    /**
     * Update photo after
     */
    public function updatePhotoAfter($reportId, $photoAfter, $notes = '')
    {
        $data = ['photo_after' => $photoAfter];
        if (!empty($notes)) {
            $data['notes'] = $notes;
        }
        return $this->db->update(
            'maintenance_evidence',
            $data,
            'report_id = ?',
            [$reportId]
        );
    }

    /**
     * Delete evidence
     */
    public function delete($id)
    {
        return $this->db->delete('maintenance_evidence', 'id = ?', [$id]);
    }
}
