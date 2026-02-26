<?php
/**
 * Account Controller
 * User account management
 */

namespace Controllers;

use Models\User;
use Models\Cart;
use Models\Favorite;
use Helpers\Security;

class AccountController extends BaseController
{
    private User $userModel;
    private Cart $cartModel;
    private Favorite $favoriteModel;

    public function __construct()
    {
        $this->userModel = new User();
        $this->cartModel = new Cart();
        $this->favoriteModel = new Favorite();
    }

    /**
     * Show account dashboard
     */
    public function dashboard(): void
    {
        $this->requireAuth();

        $userId = $this->getCurrentUserId();
        $user = $this->userModel->find($userId);
        $cart = $this->cartModel->getUserCart($userId);
        $favorites = $this->favoriteModel->getUserFavorites($userId);

        $this->render('account/dashboard', [
            'user' => $user,
            'cart' => $cart,
            'favorites' => $favorites,
            'csrf_token' => Security::generateToken(),
        ]);
    }

    /**
     * Update profile
     */
    public function updateProfile(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed');
        }

        $this->requireAuth();

        $token = $_POST['csrf_token'] ?? '';
        if (!Security::verifyToken($token)) {
            $this->json(['success' => false, 'message' => 'Invalid token'], 403);
        }

        $userId = $this->getCurrentUserId();
        $name = Security::sanitize($_POST['name'] ?? '');
        $email = Security::sanitize($_POST['email'] ?? '');

        if (empty($name) || empty($email)) {
            $this->json(['success' => false, 'message' => 'Name and email required'], 400);
        }

        if (!Security::validateEmail($email)) {
            $this->json(['success' => false, 'message' => 'Invalid email format'], 400);
        }

        // Check if email already exists for another user
        $existingUser = $this->userModel->findByEmail($email);
        if ($existingUser && $existingUser['id'] !== $userId) {
            $this->json(['success' => false, 'message' => 'Email already in use'], 409);
        }

        $success = $this->userModel->update($userId, [
            'name' => $name,
            'email' => $email,
        ]);

        if ($success) {
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;
            $this->json(['success' => true, 'message' => 'Profile updated successfully']);
        } else {
            $this->json(['success' => false, 'message' => 'Update failed'], 500);
        }
    }

    /**
     * Change password
     */
    public function changePassword(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed');
        }

        $this->requireAuth();

        $token = $_POST['csrf_token'] ?? '';
        if (!Security::verifyToken($token)) {
            $this->json(['success' => false, 'message' => 'Invalid token'], 403);
        }

        $userId = $this->getCurrentUserId();
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
            $this->json(['success' => false, 'message' => 'All fields required'], 400);
        }

        $user = $this->userModel->find($userId);

        if (!Security::verifyPassword($currentPassword, $user['password'])) {
            $this->json(['success' => false, 'message' => 'Current password is incorrect'], 401);
        }

        if ($newPassword !== $confirmPassword) {
            $this->json(['success' => false, 'message' => 'New passwords do not match'], 400);
        }

        if (!Security::validatePasswordStrength($newPassword)) {
            $this->json([
                'success' => false,
                'message' => 'Password must be at least 8 characters with uppercase, lowercase, and digit'
            ], 400);
        }

        $hashedPassword = Security::hashPassword($newPassword);
        $success = $this->userModel->update($userId, ['password' => $hashedPassword]);

        if ($success) {
            $this->json(['success' => true, 'message' => 'Password changed successfully']);
        } else {
            $this->json(['success' => false, 'message' => 'Password change failed'], 500);
        }
    }
}
