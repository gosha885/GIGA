<?php
/**
 * Cart Model
 * Manages user carts and cart items
 */

namespace Models;

class Cart extends BaseModel
{
    protected string $table = 'carts';

    /**
     * Get or create cart for user
     */
    public function getOrCreateCart(int $userId): int
    {
        $stmt = $this->db->prepare("SELECT id FROM {$this->table} WHERE user_id = ? LIMIT 1");
        $stmt->execute([$userId]);
        $cart = $stmt->fetch();

        if ($cart) {
            return $cart['id'];
        }

        return $this->create(['user_id' => $userId]);
    }

    /**
     * Get cart items with product details
     */
    public function getCartItems(int $cartId): array
    {
        $stmt = $this->db->prepare("
            SELECT ci.id, ci.quantity, p.id as product_id, p.name, p.price, p.image
            FROM cart_items ci
            JOIN products p ON ci.product_id = p.id
            WHERE ci.cart_id = ?
            ORDER BY ci.created_at DESC
        ");
        $stmt->execute([$cartId]);
        return $stmt->fetchAll();
    }

    /**
     * Get cart total
     */
    public function getCartTotal(int $cartId): float
    {
        $stmt = $this->db->prepare("
            SELECT SUM(ci.quantity * p.price) as total
            FROM cart_items ci
            JOIN products p ON ci.product_id = p.id
            WHERE ci.cart_id = ?
        ");
        $stmt->execute([$cartId]);
        $result = $stmt->fetch();
        return (float)($result['total'] ?? 0);
    }

    /**
     * Get cart item count
     */
    public function getItemCount(int $cartId): int
    {
        $stmt = $this->db->prepare("
            SELECT SUM(quantity) as count FROM cart_items WHERE cart_id = ?
        ");
        $stmt->execute([$cartId]);
        $result = $stmt->fetch();
        return (int)($result['count'] ?? 0);
    }

    /**
     * Add item to cart
     */
    public function addItem(int $cartId, int $productId, int $quantity = 1): bool
    {
        // Check if product already in cart
        $stmt = $this->db->prepare("
            SELECT id, quantity FROM cart_items WHERE cart_id = ? AND product_id = ?
        ");
        $stmt->execute([$cartId, $productId]);
        $existing = $stmt->fetch();

        if ($existing) {
            // Update quantity
            $newQuantity = $existing['quantity'] + $quantity;
            $stmt = $this->db->prepare("
                UPDATE cart_items SET quantity = ? WHERE id = ?
            ");
            return $stmt->execute([$newQuantity, $existing['id']]);
        }

        // Add new item
        $stmt = $this->db->prepare("
            INSERT INTO cart_items (cart_id, product_id, quantity) VALUES (?, ?, ?)
        ");
        return $stmt->execute([$cartId, $productId, $quantity]);
    }

    /**
     * Remove item from cart
     */
    public function removeItem(int $cartItemId): bool
    {
        $stmt = $this->db->prepare("DELETE FROM cart_items WHERE id = ?");
        return $stmt->execute([$cartItemId]);
    }

    /**
     * Update item quantity
     */
    public function updateItemQuantity(int $cartItemId, int $quantity): bool
    {
        if ($quantity <= 0) {
            return $this->removeItem($cartItemId);
        }

        $stmt = $this->db->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?");
        return $stmt->execute([$quantity, $cartItemId]);
    }

    /**
     * Clear cart
     */
    public function clearCart(int $cartId): bool
    {
        $stmt = $this->db->prepare("DELETE FROM cart_items WHERE cart_id = ?");
        return $stmt->execute([$cartId]);
    }

    /**
     * Get user cart
     */
    public function getUserCart(int $userId): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE user_id = ? LIMIT 1");
        $stmt->execute([$userId]);
        $cart = $stmt->fetch();

        if (!$cart) {
            return null;
        }

        $cart['items'] = $this->getCartItems($cart['id']);
        $cart['total'] = $this->getCartTotal($cart['id']);
        $cart['item_count'] = $this->getItemCount($cart['id']);

        return $cart;
    }
}
