<?php
/**
 * User Model
 */

namespace Models;

class User extends BaseModel
{
    protected string $table = 'users';

    /**
     * Find user by email
     */
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Create new user
     */
    public function register(string $name, string $email, string $password): int|false
    {
        // Check if user exists
        if ($this->findByEmail($email)) {
            return false;
        }

        return $this->create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ]);
    }

    /**
     * Get user with cart count
     */
    public function getUserWithCartCount(int $userId): ?array
    {
        $stmt = $this->db->prepare("
            SELECT u.id, u.name, u.email, u.created_at,
                   COUNT(ci.id) as cart_count
            FROM {$this->table} u
            LEFT JOIN carts c ON u.id = c.user_id
            LEFT JOIN cart_items ci ON c.id = ci.cart_id
            WHERE u.id = ?
            GROUP BY u.id
        ");
        $stmt->execute([$userId]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
}
