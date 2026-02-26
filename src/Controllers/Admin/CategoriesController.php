<?php
/**
 * Admin Categories Controller
 * Category management
 */

namespace Controllers\Admin;

use Controllers\BaseController;
use Models\Category;
use Helpers\Security;

class CategoriesController extends BaseController
{
    private Category $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new Category();
    }

    /**
     * List all categories
     */
    public function index(): void
    {
        $this->requireAdmin();

        $categories = $this->categoryModel->getTreeStructure();

        $this->render('admin/categories/index', [
            'categories' => $categories,
            'csrf_token' => Security::generateToken(),
        ]);
    }

    /**
     * Create category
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
        $parentId = (int)($_POST['parent_id'] ?? 0);
        $description = Security::sanitize($_POST['description'] ?? '');

        if (empty($name)) {
            $this->json(['success' => false, 'message' => 'Category name required'], 400);
        }

        $slug = str_replace(' ', '-', strtolower($name));

        $categoryId = $this->categoryModel->create([
            'name' => $name,
            'slug' => $slug,
            'description' => $description,
            'parent_id' => $parentId > 0 ? $parentId : null,
        ]);

        if ($categoryId) {
            $this->json(['success' => true, 'message' => 'Category created', 'id' => $categoryId]);
        } else {
            $this->json(['success' => false, 'message' => 'Creation failed'], 500);
        }
    }

    /**
     * Update category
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

        $categoryId = (int)($_POST['id'] ?? 0);
        $name = Security::sanitize($_POST['name'] ?? '');
        $parentId = (int)($_POST['parent_id'] ?? 0);
        $description = Security::sanitize($_POST['description'] ?? '');

        if ($categoryId <= 0 || empty($name)) {
            $this->json(['success' => false, 'message' => 'Invalid input'], 400);
        }

        $success = $this->categoryModel->update($categoryId, [
            'name' => $name,
            'description' => $description,
            'parent_id' => $parentId > 0 ? $parentId : null,
        ]);

        if ($success) {
            $this->json(['success' => true, 'message' => 'Category updated']);
        } else {
            $this->json(['success' => false, 'message' => 'Update failed'], 500);
        }
    }

    /**
     * Delete category
     */
    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed');
        }

        $this->requireAdmin();

        $categoryId = (int)($_POST['id'] ?? 0);

        if ($categoryId <= 0) {
            $this->json(['success' => false, 'message' => 'Invalid category'], 400);
        }

        $success = $this->categoryModel->delete($categoryId);

        if ($success) {
            $this->json(['success' => true, 'message' => 'Category deleted']);
        } else {
            $this->json(['success' => false, 'message' => 'Delete failed'], 500);
        }
    }
}
