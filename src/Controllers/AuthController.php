<?php
/**
 * Authentication Controller
 * SMARTFIX - School Maintenance Reporting System
 */

namespace Controllers;

use Models\User;
use Utils\Helper;
use Utils\Security;
use Middleware\Auth as AuthMiddleware;
use Middleware\CSRF;

class AuthController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    /**
     * Show login page
     */
    public function showLogin()
    {
        AuthMiddleware::guest();
        return [
            'view' => 'auth/login',
            'title' => 'Login'
        ];
    }

    /**
     * Process login
     */
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->showLogin();
        }

        CSRF::verify();

        $email = Security::sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            return [
                'view' => 'auth/login',
                'title' => 'Login',
                'error' => 'Email dan password harus diisi',
                'email' => $email
            ];
        }

        $result = $this->userModel->login($email, $password);

        if (!$result['success']) {
            return [
                'view' => 'auth/login',
                'title' => 'Login',
                'error' => $result['message'],
                'email' => $email
            ];
        }

        $_SESSION['user'] = $result['user'];

        // Redirect berdasarkan role
        $role = $result['user']['role'];
        if ($role === 'admin') {
            Helper::redirect('/SMARTFIX/public/index.php?page=admin-dashboard');
        } elseif ($role === 'maintenance') {
            Helper::redirect('/SMARTFIX/public/index.php?page=maintenance-dashboard');
        } else {
            Helper::redirect('/SMARTFIX/public/index.php?page=dashboard');
        }
    }

    /**
     * Show register page
     */
    public function showRegister()
    {
        AuthMiddleware::guest();
        return [
            'view' => 'auth/register',
            'title' => 'Daftar'
        ];
    }

    /**
     * Process registration
     */
    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->showRegister();
        }

        CSRF::verify();

        $nisn = Security::sanitize($_POST['nisn'] ?? '');
        $name = Security::sanitize($_POST['name'] ?? '');
        $email = Security::sanitize($_POST['email'] ?? '');
        $class = Security::sanitize($_POST['class'] ?? '');
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['password_confirm'] ?? '';

        $errors = [];

        if (empty($nisn)) $errors[] = 'NISN harus diisi';
        if (empty($name)) $errors[] = 'Nama harus diisi';
        if (empty($email)) $errors[] = 'Email harus diisi';
        if (empty($class)) $errors[] = 'Kelas harus diisi';
        if (empty($password)) $errors[] = 'Password harus diisi';
        if ($password !== $passwordConfirm) $errors[] = 'Password tidak cocok';

        if (!empty($errors)) {
            return [
                'view' => 'auth/register',
                'title' => 'Daftar',
                'errors' => $errors,
                'form' => compact('nisn', 'name', 'email', 'class')
            ];
        }

        $result = $this->userModel->register($nisn, $name, $email, $password, '', $class, 'student');

        if (!$result['success']) {
            $errors[] = $result['message'];
            return [
                'view' => 'auth/register',
                'title' => 'Daftar',
                'errors' => $errors,
                'form' => compact('nisn', 'name', 'email', 'class')
            ];
        }

        // Auto login
        $loginResult = $this->userModel->login($email, $password);
        $_SESSION['user'] = $loginResult['user'];

        Helper::redirect('/SMARTFIX/public/index.php?page=dashboard');
    }

    /**
     * Logout
     */
    public function logout()
    {
        session_destroy();
        Helper::redirect('/SMARTFIX/public/index.php?page=login');
    }

    /**
     * Change password
     */
    public function changePassword()
    {
        AuthMiddleware::check();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CSRF::verify();

            $oldPassword = $_POST['old_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            $newPasswordConfirm = $_POST['new_password_confirm'] ?? '';

            if ($newPassword !== $newPasswordConfirm) {
                return [
                    'view' => 'auth/change-password',
                    'title' => 'Ganti Password',
                    'error' => 'Password baru tidak cocok'
                ];
            }

            $result = $this->userModel->changePassword(Helper::getUser()['id'], $oldPassword, $newPassword);

            if (!$result['success']) {
                return [
                    'view' => 'auth/change-password',
                    'title' => 'Ganti Password',
                    'error' => $result['message']
                ];
            }

            return [
                'view' => 'auth/change-password',
                'title' => 'Ganti Password',
                'success' => $result['message']
            ];
        }

        return [
            'view' => 'auth/change-password',
            'title' => 'Ganti Password'
        ];
    }
}
