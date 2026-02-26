<?php
/**
 * Admin Products Controller
 * Product management
 */

namespace Controllers\Admin;

use Controllers\BaseController;
use Models\Product;
use Models\Category;
use Helpers\Security;

class ProductsController extends BaseController
{
    private Product $productModel;
    private Category $categoryModel;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->categoryModel = new Category();
    }

    /**
     * List all products
     */
    public function index(): void
    {
        $this->requireAdmin();

        $page = (int)($_GET['page'] ?? 1);
        $limit = 20;
        $offset = ($page - 1) * $limit;

        $products = $this->productModel->all($limit, $offset);
        $total = $this->productModel->count();
        $totalPages = ceil($total / $limit);

        $this->render('admin/products/index', [
            'products' => $products,
            'page' => $page,
            'totalPages' => $totalPages,
            'total' => $total,
        ]);
    }

    /**
     * Show create product form
     */
    public function create(): void
    {
        $this->requireAdmin();

        $categories = $this->categoryModel->getTreeStructure();

        $this->render('admin/products/form', [
            'product' => null,
            'categories' => $categories,
            'csrf_token' => Security::generateToken(),
        ]);
    }

    /**
     * Store new product
     */
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed');
        }

        $this->requireAdmin();

        $token = $_POST['csrf_token'] ?? '';
        if (!Security::verifyToken($token)) {
            $this->json(['success' => false, 'message' => 'Invalid token'], 403);
        }

        $name = Security::sanitize($_POST['name'] ?? '');
        $description = Security::sanitize($_POST['description'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $categoryId = (int)($_POST['category_id'] ?? 0);

        if (empty($name) || $price <= 0 || $categoryId <= 0) {
            $this->json(['success' => false, 'message' => 'Required fields missing'], 400);
        }

        $slug = str_replace(' ', '-', strtolower($name));

        $productId = $this->productModel->create([
            'name' => $name,
            'slug' => $slug,
            'description' => $description,
            'price' => $price,
            'category_id' => $categoryId,
            'status' => 'active',
        ]);

        if ($productId) {
            $this->json(['success' => true, 'redirect' => "/admin/products/{$productId}/edit"]);
        } else {
            $this->json(['success' => false, 'message' => 'Failed to create product'], 500);
        }
    }

    /**
     * Show edit product form
     */
    public function edit(): void
    {
        $this->requireAdmin();

        $productId = (int)($_GET['id'] ?? 0);
        $product = $this->productModel->find($productId);

        if (!$product) {
            $this->redirect('/admin/products');
        }

        $categories = $this->categoryModel->getTreeStructure();

        $this->render('admin/products/form', [
            'product' => $product,
            'categories' => $categories,
            'csrf_token' => Security::generateToken(),
        ]);
    }

    /**
     * Update product
     */
    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed');
        }

        $this->requireAdmin();

        $token = $_POST['csrf_token'] ?? '';
        if (!Security::verifyToken($token)) {
            $this->json(['success' => false, 'message' => 'Invalid token'], 403);
        }

        $productId = (int)($_POST['id'] ?? 0);
        $name = Security::sanitize($_POST['name'] ?? '');
        $description = Security::sanitize($_POST['description'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $categoryId = (int)($_POST['category_id'] ?? 0);
        $status = $_POST['status'] ?? 'active';

        if ($productId <= 0 || empty($name) || $price <= 0) {
            $this->json(['success' => false, 'message' => 'Invalid input'], 400);
        }

        $success = $this->productModel->update($productId, [
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'category_id' => $categoryId,
            'status' => $status,
        ]);

        if ($success) {
            $this->json(['success' => true, 'message' => 'Product updated']);
        } else {
            $this->json(['success' => false, 'message' => 'Update failed'], 500);
        }
    }

    /**
     * Delete product
     */
    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed');
        }

        $this->requireAdmin();

        $productId = (int)($_POST['id'] ?? 0);

        if ($productId <= 0) {
            $this->json(['success' => false, 'message' => 'Invalid product'], 400);
        }

        $success = $this->productModel->delete($productId);

        if ($success) {
            $this->json(['success' => true, 'message' => 'Product deleted']);
        } else {
            $this->json(['success' => false, 'message' => 'Delete failed'], 500);
        }
    }
}
