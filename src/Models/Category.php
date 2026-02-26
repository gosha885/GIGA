<?php
/**
 * Category Model
 * Supports nested categories through parent_id
 */

namespace Models;

class Category extends BaseModel
{
    protected string $table = 'categories';

    /**
     * Get all categories with their children
     */
    public function getTreeStructure(): array
    {
        $stmt = $this->db->prepare("
            SELECT * FROM {$this->table}
            ORDER BY parent_id ASC, name ASC
        ");
        $stmt->execute();
        $categories = $stmt->fetchAll();

        return $this->buildTree($categories);
    }

    /**
     * Build nested tree structure
     */
    private function buildTree(array $categories, ?int $parentId = null): array
    {
        $tree = [];
        
        foreach ($categories as $category) {
            if ($category['parent_id'] === $parentId) {
                $category['children'] = $this->buildTree($categories, $category['id']);
                $tree[] = $category;
            }
        }
        
        return $tree;
    }

    /**
     * Get root categories (parent_id = null or 0)
     */
    public function getRootCategories(): array
    {
        $stmt = $this->db->prepare("
            SELECT * FROM {$this->table}
            WHERE parent_id IS NULL OR parent_id = 0
            ORDER BY name ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get subcategories
     */
    public function getSubcategories(int $parentId): array
    {
        $stmt = $this->db->prepare("
            SELECT * FROM {$this->table}
            WHERE parent_id = ?
            ORDER BY name ASC
        ");
        $stmt->execute([$parentId]);
        return $stmt->fetchAll();
    }

    /**
     * Get category with product count
     */
    public function getWithProductCount(int $categoryId): ?array
    {
        $stmt = $this->db->prepare("
            SELECT c.*, COUNT(p.id) as product_count
            FROM {$this->table} c
            LEFT JOIN products p ON c.id = p.category_id
            WHERE c.id = ?
            GROUP BY c.id
        ");
        $stmt->execute([$categoryId]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Find by slug
     */
    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE slug = ? LIMIT 1");
        $stmt->execute([$slug]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
}
