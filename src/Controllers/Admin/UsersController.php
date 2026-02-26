<?php
/**
 * Admin Users Controller
 * User management
 */

namespace Controllers\Admin;

use Controllers\BaseController;
use Models\User;
use Models\Cart;
use Models\Favorite;

class UsersController extends BaseController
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
     * List all users
     */
    public function index(): void
    {
        $this->requireAdmin();

        $page = (int)($_GET['page'] ?? 1);
        $limit = 20;
        $offset = ($page - 1) * $limit;

        $users = $this->userModel->all($limit, $offset);
        $total = $this->userModel->count();
        $totalPages = ceil($total / $limit);

        $this->render('admin/users/index', [
            'users' => $users,
            'page' => $page,
            'totalPages' => $totalPages,
            'total' => $total,
        ]);
    }

    /**
     * View user profile
     */
    public function view(): void
    {
        $this->requireAdmin();

        $userId = (int)($_GET['id'] ?? 0);
        $user = $this->userModel->find($userId);

        if (!$user) {
            $this->redirect('/admin/users');
        }

        $cart = $this->cartModel->getUserCart($userId);
        $favorites = $this->favoriteModel->getUserFavorites($userId);

        $this->render('admin/users/view', [
            'user' => $user,
            'cart' => $cart,
            'favorites' => $favorites,
        ]);
    }
}
