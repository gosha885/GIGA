<?php
/**
 * Admin Model
 * Manages admin users
 */

namespace Models;

class Admin extends BaseModel
{
    protected string $table = 'admins';

    /**
     * Find admin by email
     */
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Create admin user
     */
    public function createAdmin(string $email, string $password): int|false
    {
        if ($this->findByEmail($email)) {
            return false; // Admin already exists
        }

        return $this->create([
            'email' => $email,
            'password' => $password,
        ]);
    }
}
