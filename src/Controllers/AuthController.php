<?php
/**
 * Auth Controller
 * Handles user authentication and registration
 */

namespace Controllers;

use Models\User;
use Helpers\Security;

class AuthController extends BaseController
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    /**
     * Show login form
     */
    public function loginPage(): void
    {
        if ($this->isLoggedIn()) {
            $this->redirect('/');
        }

        $this->render('auth/login', [
            'csrf_token' => Security::generateToken()
        ]);
    }

    /**
     * Handle login
     */
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed');
        }

        // Verify CSRF token
        $token = $_POST['csrf_token'] ?? '';
        if (!Security::verifyToken($token)) {
            $this->json(['success' => false, 'message' => 'Invalid token'], 403);
        }

        $email = Security::sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $this->json(['success' => false, 'message' => 'Email and password required'], 400);
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user || !Security::verifyPassword($password, $user['password'])) {
            $this->json(['success' => false, 'message' => 'Invalid email or password'], 401);
        }

        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name'] = $user['name'];

        $this->json(['success' => true, 'redirect' => '/']);
    }

    /**
     * Show registration form
     */
    public function registerPage(): void
    {
        if ($this->isLoggedIn()) {
            $this->redirect('/');
        }

        $this->render('auth/register', [
            'csrf_token' => Security::generateToken()
        ]);
    }

    /**
     * Handle registration
     */
    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed');
        }

        $token = $_POST['csrf_token'] ?? '';
        if (!Security::verifyToken($token)) {
            $this->json(['success' => false, 'message' => 'Invalid token'], 403);
        }

        $name = Security::sanitize($_POST['name'] ?? '');
        $email = Security::sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['password_confirm'] ?? '';

        // Validate inputs
        if (empty($name) || empty($email) || empty($password)) {
            $this->json(['success' => false, 'message' => 'All fields required'], 400);
        }

        if (!Security::validateEmail($email)) {
            $this->json(['success' => false, 'message' => 'Invalid email format'], 400);
        }

        if ($password !== $passwordConfirm) {
            $this->json(['success' => false, 'message' => 'Passwords do not match'], 400);
        }

        if (!Security::validatePasswordStrength($password)) {
            $this->json([
                'success' => false,
                'message' => 'Password must be at least 8 characters with uppercase, lowercase, and digit'
            ], 400);
        }

        // Check if user exists
        if ($this->userModel->findByEmail($email)) {
            $this->json(['success' => false, 'message' => 'Email already registered'], 409);
        }

        // Create user
        $hashedPassword = Security::hashPassword($password);
        $userId = $this->userModel->register($name, $email, $hashedPassword);

        if (!$userId) {
            $this->json(['success' => false, 'message' => 'Registration failed'], 500);
        }

        // Set session
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_email'] = $email;
        $_SESSION['user_name'] = $name;

        $this->json(['success' => true, 'redirect' => '/']);
    }

    /**
     * Logout
     */
    public function logout(): void
    {
        session_destroy();
        $this->redirect('/');
    }
}
