<?php
/**
 * Advertisement Model
 * Manages ads displayed on site
 */

namespace Models;

class Ad extends BaseModel
{
    protected string $table = 'ads';

    /**
     * Get ads by position
     */
    public function getByPosition(string $position): array
    {
        $stmt = $this->db->prepare("
            SELECT * FROM {$this->table}
            WHERE position = ?
            ORDER BY created_at DESC
        ");
        $stmt->execute([$position]);
        return $stmt->fetchAll();
    }

    /**
     * Get active ads (for frontend display)
     */
    public function getActive(string $position = ''): array
    {
        $query = "SELECT * FROM {$this->table} WHERE 1=1";
        $params = [];

        if (!empty($position)) {
            $query .= " AND position = ?";
            $params[] = $position;
        }

        $query .= " ORDER BY created_at DESC LIMIT 5";

        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
