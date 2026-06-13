<?php
/**
 * Category Model
 * SMARTFIX - School Maintenance Reporting System
 */

namespace Models;

use Utils\Database;

class Category
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Get all categories
     */
    public function getAll()
    {
        return $this->db->queryAll(
            "SELECT * FROM categories WHERE is_active = 1 ORDER BY name ASC"
        );
    }

    /**
     * Get category by ID
     */
    public function getById($id)
    {
        return $this->db->queryOne(
            "SELECT * FROM categories WHERE id = ? AND is_active = 1",
            [$id]
        );
    }

    /**
     * Get category by code
     */
    public function getByCode($code)
    {
        return $this->db->queryOne(
            "SELECT * FROM categories WHERE code = ? AND is_active = 1",
            [$code]
        );
    }

    /**
     * Get all subcategories
     */
    public function getAllSubcategories()
    {
        return $this->db->queryAll(
            "SELECT sc.*, c.name as category_name 
             FROM subcategories sc
             JOIN categories c ON sc.category_id = c.id
             WHERE sc.is_active = 1
             ORDER BY c.name ASC, sc.name ASC"
        );
    }

    /**
     * Get subcategories by category ID
     */
    public function getSubcategoriesByCategoryId($categoryId)
    {
        return $this->db->queryAll(
            "SELECT * FROM subcategories WHERE category_id = ? AND is_active = 1 ORDER BY name ASC",
            [$categoryId]
        );
    }

    /**
     * Get subcategory by ID
     */
    public function getSubcategoryById($id)
    {
        return $this->db->queryOne(
            "SELECT sc.*, c.id as category_id, c.code as category_code 
             FROM subcategories sc
             JOIN categories c ON sc.category_id = c.id
             WHERE sc.id = ? AND sc.is_active = 1",
            [$id]
        );
    }

    /**
     * Create category
     */
    public function create($code, $name, $description = '', $icon = '')
    {
        return $this->db->insert('categories', [
            'code' => $code,
            'name' => $name,
            'description' => $description,
            'icon' => $icon
        ]);
    }

    /**
     * Create subcategory
     */
    public function createSubcategory($categoryId, $code, $name)
    {
        return $this->db->insert('subcategories', [
            'category_id' => $categoryId,
            'code' => $code,
            'name' => $name
        ]);
    }

    /**
     * Update category
     */
    public function update($id, $data)
    {
        return $this->db->update('categories', $data, 'id = ?', [$id]);
    }

    /**
     * Update subcategory
     */
    public function updateSubcategory($id, $data)
    {
        return $this->db->update('subcategories', $data, 'id = ?', [$id]);
    }

    /**
     * Delete category (soft delete)
     */
    public function delete($id)
    {
        return $this->db->update('categories', ['is_active' => 0], 'id = ?', [$id]);
    }

    /**
     * Delete subcategory (soft delete)
     */
    public function deleteSubcategory($id)
    {
        return $this->db->update('subcategories', ['is_active' => 0], 'id = ?', [$id]);
    }
}
