<?php
/**
 * Security Utilities
 * SMARTFIX - School Maintenance Reporting System
 */

namespace Utils;

class Security
{
    /**
     * Hash password
     */
    public static function hashPassword($password)
    {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    /**
     * Verify password
     */
    public static function verifyPassword($password, $hash)
    {
        return password_verify($password, $hash);
    }

    /**
     * Generate token
     */
    public static function generateToken($length = 32)
    {
        return bin2hex(random_bytes($length));
    }

    /**
     * Sanitize input
     */
    public static function sanitize($input)
    {
        if (is_array($input)) {
            return array_map([self::class, 'sanitize'], $input);
        }
        
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Validate email
     */
    public static function validateEmail($email)
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Generate CSRF token
     */
    public static function generateCSRFToken()
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Verify CSRF token
     */
    public static function verifyCSRFToken($token)
    {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    /**
     * Escape for SQL (additional safety with PDO)
     */
    public static function escapeSQLString($string)
    {
        return str_replace("'", "''", $string);
    }

    /**
     * Validate file upload
     */
    public static function validateFile($file, $maxSize = MAX_FILE_SIZE, $allowedExtensions = ALLOWED_EXTENSIONS)
    {
        if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
            return ['success' => false, 'message' => 'File tidak ditemukan'];
        }

        if ($file['size'] > $maxSize) {
            return ['success' => false, 'message' => 'Ukuran file terlalu besar'];
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExtensions)) {
            return ['success' => false, 'message' => 'Tipe file tidak diperbolehkan'];
        }

        return ['success' => true];
    }

    /**
     * Generate JWT token (simple implementation)
     */
    public static function generateJWT($data, $secret = 'YOUR_SECRET_KEY', $expiresIn = 86400)
    {
        $payload = [
            'data' => $data,
            'iat' => time(),
            'exp' => time() + $expiresIn
        ];

        $header = base64_encode(json_encode(['typ' => 'JWT', 'alg' => 'HS256']));
        $payload = base64_encode(json_encode($payload));
        $signature = hash_hmac('sha256', "{$header}.{$payload}", $secret, true);
        $signature = rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');

        return "{$header}.{$payload}.{$signature}";
    }

    /**
     * Verify JWT token
     */
    public static function verifyJWT($token, $secret = 'YOUR_SECRET_KEY')
    {
        try {
            $parts = explode('.', $token);
            if (count($parts) !== 3) {
                return false;
            }

            $header = json_decode(base64_decode($parts[0]), true);
            $payload = json_decode(base64_decode($parts[1]), true);
            $signature = $parts[2];

            $valid_sig = rtrim(strtr(base64_encode(hash_hmac('sha256', "{$parts[0]}.{$parts[1]}", $secret, true)), '+/', '-_'), '=');

            if ($signature !== $valid_sig) {
                return false;
            }

            if (isset($payload['exp']) && $payload['exp'] < time()) {
                return false;
            }

            return $payload;
        } catch (\Exception $e) {
            return false;
        }
    }
}
