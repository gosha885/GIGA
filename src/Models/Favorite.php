<?php
/**
 * Favorite/Likes Model
 * Manages user's favorite products
 */

namespace Models;

class Favorite extends BaseModel
{
    protected string $table = 'favorites';

    /**
     * Get user favorites with product details
     */
    public function getUserFavorites(int $userId): array
    {
        $stmt = $this->db->prepare("
            SELECT f.id, p.*, c.name as category_name
            FROM {$this->table} f
            JOIN products p ON f.product_id = p.id
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE f.user_id = ?
            ORDER BY f.created_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    /**
     * Check if product is in favorites
     */
    public function isFavorite(int $userId, int $productId): bool
    {
        $stmt = $this->db->prepare("
            SELECT id FROM {$this->table}
            WHERE user_id = ? AND product_id = ?
            LIMIT 1
        ");
        $stmt->execute([$userId, $productId]);
        return $stmt->fetch() !== false;
    }

    /**
     * Add to favorites
     */
    public function addFavorite(int $userId, int $productId): bool
    {
        if ($this->isFavorite($userId, $productId)) {
            return true; // Already exists
        }

        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} (user_id, product_id) VALUES (?, ?)
        ");
        return $stmt->execute([$userId, $productId]);
    }

    /**
     * Remove from favorites
     */
    public function removeFavorite(int $userId, int $productId): bool
    {
        $stmt = $this->db->prepare("
            DELETE FROM {$this->table}
            WHERE user_id = ? AND product_id = ?
        ");
        return $stmt->execute([$userId, $productId]);
    }

    /**
     * Get favorites count for user
     */
    public function getFavoritesCount(int $userId): int
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count FROM {$this->table} WHERE user_id = ?
        ");
        $stmt->execute([$userId]);
        return (int)$stmt->fetch()['count'];
    }
}
