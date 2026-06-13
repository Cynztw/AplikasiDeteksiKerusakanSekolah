<?php
/**
 * CSRF Protection Middleware
 * SMARTFIX - School Maintenance Reporting System
 */

namespace Middleware;

use Utils\Security;
use Utils\Helper;

class CSRF
{
    /**
     * Generate CSRF token
     */
    public static function generateToken()
    {
        return Security::generateCSRFToken();
    }

    /**
     * Verify CSRF token from POST
     */
    public static function verify()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? '';
            if (!Security::verifyCSRFToken($token)) {
                http_response_code(403);
                Helper::json(['success' => false, 'message' => 'CSRF token tidak valid'], 403);
            }
        }
    }
}
