<?php
/**
 * Admin Dashboard Controller
 * Main admin panel
 */

namespace Controllers\Admin;

use Controllers\BaseController;
use Models\Product;
use Models\Category;
use Models\User;
use Models\Ad;

class DashboardController extends BaseController
{
    private Product $productModel;
    private Category $categoryModel;
    private User $userModel;
    private Ad $adModel;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->categoryModel = new Category();
        $this->userModel = new User();
        $this->adModel = new Ad();
    }

    /**
     * Show admin dashboard
     */
    public function index(): void
    {
        $this->requireAdmin();

        $totalProducts = $this->productModel->count();
        $totalCategories = $this->categoryModel->count();
        $totalUsers = $this->userModel->count();
        $totalAds = $this->adModel->count();

        $this->render('admin/dashboard', [
            'totalProducts' => $totalProducts,
            'totalCategories' => $totalCategories,
            'totalUsers' => $totalUsers,
            'totalAds' => $totalAds,
        ]);
    }
}
