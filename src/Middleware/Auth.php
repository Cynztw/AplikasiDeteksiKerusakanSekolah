<?php
/**
 * Authentication Middleware
 * SMARTFIX - School Maintenance Reporting System
 */

namespace Middleware;

use Utils\Helper;

class Auth
{
    /**
     * Check if user is authenticated
     */
    public static function check()
    {
        if (!Helper::isAuthenticated()) {
            Helper::redirect('/SMARTFIX/public/index.php?page=login');
        }
    }

    /**
     * Check if user is guest
     */
    public static function guest()
    {
        if (Helper::isAuthenticated()) {
            Helper::redirect('/SMARTFIX/public/index.php?page=dashboard');
        }
    }

    /**
     * Check user role
     */
    public static function role($allowedRoles)
    {
        self::check();
        
        if (!is_array($allowedRoles)) {
            $allowedRoles = [$allowedRoles];
        }

        if (!in_array(Helper::getUser()['role'], $allowedRoles)) {
            http_response_code(403);
            // Check if this is AJAX request
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
                Helper::json(['success' => false, 'message' => 'Anda tidak memiliki akses'], 403);
            } else {
                die('Anda tidak memiliki akses ke halaman ini');
            }
        }
    }

    /**
     * Check if user is admin
     */
    public static function isAdmin()
    {
        return Helper::hasRole('admin');
    }

    /**
     * Check if user is maintenance
     */
    public static function isMaintenance()
    {
        return Helper::hasRole('maintenance');
    }

    /**
     * Check if user is student
     */
    public static function isStudent()
    {
        return Helper::hasRole('student');
    }
}
