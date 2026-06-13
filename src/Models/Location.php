<?php
/**
 * Location Model
 * SMARTFIX - School Maintenance Reporting System
 */

namespace Models;

use Utils\Database;

class Location
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Get all locations
     */
    public function getAll()
    {
        return $this->db->queryAll(
            "SELECT * FROM locations WHERE is_active = 1 ORDER BY name ASC"
        );
    }

    /**
     * Get location by ID
     */
    public function getById($id)
    {
        return $this->db->queryOne(
            "SELECT * FROM locations WHERE id = ? AND is_active = 1",
            [$id]
        );
    }

    /**
     * Get location by code
     */
    public function getByCode($code)
    {
        return $this->db->queryOne(
            "SELECT * FROM locations WHERE code = ? AND is_active = 1",
            [$code]
        );
    }

    /**
     * Create location
     */
    public function create($code, $name, $description = '', $floor = 1, $latitude = null, $longitude = null)
    {
        return $this->db->insert('locations', [
            'code' => $code,
            'name' => $name,
            'description' => $description,
            'floor' => $floor,
            'latitude' => $latitude,
            'longitude' => $longitude
        ]);
    }

    /**
     * Update location
     */
    public function update($id, $data)
    {
        return $this->db->update('locations', $data, 'id = ?', [$id]);
    }

    /**
     * Delete location (soft delete)
     */
    public function delete($id)
    {
        return $this->db->update('locations', ['is_active' => 0], 'id = ?', [$id]);
    }

    /**
     * Get locations by floor
     */
    public function getByFloor($floor)
    {
        return $this->db->queryAll(
            "SELECT * FROM locations WHERE floor = ? AND is_active = 1 ORDER BY name ASC",
            [$floor]
        );
    }

    /**
     * Get damage count per location
     */
    public function getDamageCount($locationId)
    {
        $result = $this->db->queryOne(
            "SELECT COUNT(*) as count FROM reports WHERE location_id = ?",
            [$locationId]
        );
        return (int)$result['count'];
    }
}
