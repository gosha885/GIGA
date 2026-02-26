<?php
/**
 * Admin Auth Controller
 * Admin authentication
 */

namespace Controllers\Admin;

use Controllers\BaseController;
use Models\Admin;
use Helpers\Security;

class AuthController extends BaseController
{
    private Admin $adminModel;

    public function __construct()
    {
        $this->adminModel = new Admin();
    }

    /**
     * Show admin login form
     */
    public function login(): void
    {
        if (isset($_SESSION['admin_id'])) {
            $this->redirect('/admin/dashboard');
        }

        $this->render('admin/auth/login', [
            'csrf_token' => Security::generateToken()
        ]);
    }

    /**
     * Handle admin login
     */
    public function handleLogin(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed');
        }

        $token = $_POST['csrf_token'] ?? '';
        if (!Security::verifyToken($token)) {
            $this->json(['success' => false, 'message' => 'Invalid token'], 403);
        }

        $email = Security::sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $this->json(['success' => false, 'message' => 'Email and password required'], 400);
        }

        $admin = $this->adminModel->findByEmail($email);

        if (!$admin || !Security::verifyPassword($password, $admin['password'])) {
            $this->json(['success' => false, 'message' => 'Invalid email or password'], 401);
        }

        // Set session
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_email'] = $admin['email'];
        $_SESSION['admin_role'] = $admin['role'];

        $this->json(['success' => true, 'redirect' => '/admin/dashboard']);
    }

    /**
     * Logout admin
     */
    public function logout(): void
    {
        unset($_SESSION['admin_id']);
        unset($_SESSION['admin_email']);
        unset($_SESSION['admin_role']);
        $this->redirect('/admin/login');
    }
}
