<?php
/**
 * Product Model
 */

namespace Models;

class Product extends BaseModel
{
    protected string $table = 'products';

    /**
     * Get products with category info
     */
    public function getWithCategory(int $limit = 0, int $offset = 0): array
    {
        $query = "
            SELECT p.*, c.name as category_name
            FROM {$this->table} p
            LEFT JOIN categories c ON p.category_id = c.id
        ";
        
        if ($limit > 0) {
            $query .= " LIMIT {$offset}, {$limit}";
        }
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get products by category
     */
    public function getByCategory(int $categoryId, int $limit = 0, int $offset = 0): array
    {
        $query = "
            SELECT p.*, c.name as category_name
            FROM {$this->table} p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.category_id = ?
        ";
        
        if ($limit > 0) {
            $query .= " LIMIT {$offset}, {$limit}";
        }
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([$categoryId]);
        return $stmt->fetchAll();
    }

    /**
     * Search products
     */
    public function search(string $query, int $limit = 0, int $offset = 0): array
    {
        $searchTerm = "%{$query}%";
        $sql = "
            SELECT p.*, c.name as category_name
            FROM {$this->table} p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.name LIKE ? OR p.description LIKE ?
        ";
        
        if ($limit > 0) {
            $sql .= " LIMIT {$offset}, {$limit}";
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$searchTerm, $searchTerm]);
        return $stmt->fetchAll();
    }

    /**
     * Count by category
     */
    public function countByCategory(int $categoryId): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) as count FROM {$this->table} WHERE category_id = ?"
        );
        $stmt->execute([$categoryId]);
        return (int)$stmt->fetch()['count'];
    }
}
