<?php
/**
 * Home Controller
 * Main page and catalog display
 */

namespace Controllers;

use Models\Category;
use Models\Product;
use Models\Ad;
use Models\Favorite;

class HomeController extends BaseController
{
    private Category $categoryModel;
    private Product $productModel;
    private Ad $adModel;
    private Favorite $favoriteModel;

    public function __construct()
    {
        $this->categoryModel = new Category();
        $this->productModel = new Product();
        $this->adModel = new Ad();
        $this->favoriteModel = new Favorite();
    }

    /**
     * Show main page
     */
    public function index(): void
    {
        $categories = $this->categoryModel->getTreeStructure();
        $products = $this->productModel->getWithCategory(limit: 12);
        $leftAds = $this->adModel->getActive('left');
        $rightAds = $this->adModel->getActive('right');
        
        $userFavorites = [];
        if ($this->isLoggedIn()) {
            $favorites = $this->favoriteModel->getUserFavorites($this->getCurrentUserId());
            $userFavorites = array_column($favorites, 'id');
        }

        $this->render('home/index', [
            'categories' => $categories,
            'products' => $products,
            'leftAds' => $leftAds,
            'rightAds' => $rightAds,
            'userFavorites' => $userFavorites,
            'isLoggedIn' => $this->isLoggedIn(),
            'userName' => $_SESSION['user_name'] ?? null,
        ]);
    }

    /**
     * Show category products
     */
    public function category(): void
    {
        $slug = $_GET['slug'] ?? '';
        $page = (int)($_GET['page'] ?? 1);
        $limit = 12;
        $offset = ($page - 1) * $limit;

        $category = $this->categoryModel->findBySlug($slug);

        if (!$category) {
            http_response_code(404);
            die('Category not found');
        }

        $categories = $this->categoryModel->getTreeStructure();
        $products = $this->productModel->getByCategory($category['id'], $limit, $offset);
        $leftAds = $this->adModel->getActive('left');
        $rightAds = $this->adModel->getActive('right');

        $userFavorites = [];
        if ($this->isLoggedIn()) {
            $favorites = $this->favoriteModel->getUserFavorites($this->getCurrentUserId());
            $userFavorites = array_column($favorites, 'id');
        }

        $this->render('home/category', [
            'category' => $category,
            'categories' => $categories,
            'products' => $products,
            'leftAds' => $leftAds,
            'rightAds' => $rightAds,
            'page' => $page,
            'userFavorites' => $userFavorites,
            'isLoggedIn' => $this->isLoggedIn(),
            'userName' => $_SESSION['user_name'] ?? null,
        ]);
    }

    /**
     * Show product details
     */
    public function product(): void
    {
        $slug = $_GET['slug'] ?? '';

        $products = $this->productModel->all();
        $product = null;

        foreach ($products as $p) {
            if (str_replace(' ', '-', strtolower($p['name'])) === $slug) {
                $product = $p;
                break;
            }
        }

        if (!$product) {
            http_response_code(404);
            die('Product not found');
        }

        $categories = $this->categoryModel->getTreeStructure();
        $leftAds = $this->adModel->getActive('left');
        $rightAds = $this->adModel->getActive('right');

        $isFavorite = false;
        if ($this->isLoggedIn()) {
            $isFavorite = $this->favoriteModel->isFavorite($this->getCurrentUserId(), $product['id']);
        }

        $this->render('home/product', [
            'product' => $product,
            'categories' => $categories,
            'leftAds' => $leftAds,
            'rightAds' => $rightAds,
            'isFavorite' => $isFavorite,
            'isLoggedIn' => $this->isLoggedIn(),
            'userName' => $_SESSION['user_name'] ?? null,
        ]);
    }

    /**
     * Search products
     */
    public function search(): void
    {
        $query = Security::sanitize($_GET['q'] ?? '');
        $page = (int)($_GET['page'] ?? 1);
        $limit = 12;
        $offset = ($page - 1) * $limit;

        $products = $query ? $this->productModel->search($query, $limit, $offset) : [];
        $categories = $this->categoryModel->getTreeStructure();
        $leftAds = $this->adModel->getActive('left');
        $rightAds = $this->adModel->getActive('right');

        $userFavorites = [];
        if ($this->isLoggedIn()) {
            $favorites = $this->favoriteModel->getUserFavorites($this->getCurrentUserId());
            $userFavorites = array_column($favorites, 'id');
        }

        $this->render('home/search', [
            'query' => $query,
            'products' => $products,
            'categories' => $categories,
            'leftAds' => $leftAds,
            'rightAds' => $rightAds,
            'page' => $page,
            'userFavorites' => $userFavorites,
            'isLoggedIn' => $this->isLoggedIn(),
            'userName' => $_SESSION['user_name'] ?? null,
        ]);
    }
}
