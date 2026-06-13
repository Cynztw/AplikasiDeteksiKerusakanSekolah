<?php
/**
 * User Model
 * SMARTFIX - School Maintenance Reporting System
 */

namespace Models;

use Utils\Database;
use Utils\Security;

class User
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Register user
     */
    public function register($nisn, $name, $email, $password, $phone = '', $class = '', $role = 'student')
    {
        if (Security::validateEmail($email) === false) {
            return ['success' => false, 'message' => 'Email tidak valid'];
        }

        if (strlen($password) < 6) {
            return ['success' => false, 'message' => 'Password minimal 6 karakter'];
        }

        try {
            $hashedPassword = Security::hashPassword($password);
            $id = $this->db->insert('users', [
                'nisn' => $nisn,
                'name' => $name,
                'email' => $email,
                'password' => $hashedPassword,
                'phone' => $phone,
                'class' => $class,
                'role' => $role
            ]);

            return ['success' => true, 'id' => $id];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Email sudah terdaftar'];
        }
    }

    /**
     * Login
     */
    public function login($email, $password)
    {
        $user = $this->db->queryOne(
            "SELECT * FROM users WHERE email = ? AND is_active = 1",
            [$email]
        );

        if (!$user) {
            return ['success' => false, 'message' => 'Email atau password salah'];
        }

        if (!Security::verifyPassword($password, $user['password'])) {
            return ['success' => false, 'message' => 'Email atau password salah'];
        }

        // Update last login
        $this->db->update('users', ['last_login' => date('Y-m-d H:i:s')], 'id = ?', [$user['id']]);

        unset($user['password']);
        return ['success' => true, 'user' => $user];
    }

    /**
     * Get user by ID
     */
    public function getById($id)
    {
        return $this->db->queryOne("SELECT * FROM users WHERE id = ?", [$id]);
    }

    /**
     * Get user by email
     */
    public function getByEmail($email)
    {
        return $this->db->queryOne("SELECT * FROM users WHERE email = ?", [$email]);
    }

    /**
     * Get all users
     */
    public function getAll($limit = 0, $offset = 0)
    {
        $sql = "SELECT * FROM users ORDER BY created_at DESC";
        if ($limit > 0) {
            $sql .= " LIMIT ? OFFSET ?";
            return $this->db->queryAll($sql, [$limit, $offset]);
        }
        return $this->db->queryAll($sql);
    }

    /**
     * Get users by role
     */
    public function getByRole($role, $limit = 0, $offset = 0)
    {
        $sql = "SELECT * FROM users WHERE role = ? ORDER BY name ASC";
        if ($limit > 0) {
            $sql .= " LIMIT ? OFFSET ?";
            return $this->db->queryAll($sql, [$role, $limit, $offset]);
        }
        return $this->db->queryAll($sql, [$role]);
    }

    /**
     * Get student leaderboard
     */
    public function getLeaderboard($limit = 10)
    {
        return $this->db->queryAll(
            "SELECT u.id, u.name, u.nisn, u.class, 
                    COALESCE(SUM(p.points), 0) as total_points
             FROM users u
             LEFT JOIN points p ON u.id = p.user_id
             WHERE u.role = 'student'
             GROUP BY u.id
             ORDER BY total_points DESC
             LIMIT ?",
            [$limit]
        );
    }

    /**
     * Update user
     */
    public function update($id, $data)
    {
        return $this->db->update('users', $data, 'id = ?', [$id]);
    }

    /**
     * Change password
     */
    public function changePassword($id, $oldPassword, $newPassword)
    {
        $user = $this->getById($id);
        if (!$user) {
            return ['success' => false, 'message' => 'User tidak ditemukan'];
        }

        if (!Security::verifyPassword($oldPassword, $user['password'])) {
            return ['success' => false, 'message' => 'Password lama tidak sesuai'];
        }

        $hashedPassword = Security::hashPassword($newPassword);
        $this->db->update('users', ['password' => $hashedPassword], 'id = ?', [$id]);

        return ['success' => true, 'message' => 'Password berhasil diubah'];
    }

    /**
     * Count users
     */
    public function count($role = null)
    {
        if ($role) {
            return $this->db->count('users', 'role = ?', [$role]);
        }
        return $this->db->count('users');
    }

    /**
     * Get total points
     */
    public function getTotalPoints($userId)
    {
        $result = $this->db->queryOne(
            "SELECT COALESCE(SUM(points), 0) as total FROM points WHERE user_id = ?",
            [$userId]
        );
        return (int)$result['total'];
    }
}
