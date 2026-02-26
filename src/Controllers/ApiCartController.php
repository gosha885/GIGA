<?php
/**
 * API Cart Controller
 * AJAX endpoints for cart operations
 */

namespace Controllers;

use Models\Cart;
use Models\Product;

class ApiCartController extends BaseController
{
    private Cart $cartModel;
    private Product $productModel;

    public function __construct()
    {
        $this->cartModel = new Cart();
        $this->productModel = new Product();
    }

    /**
     * Get cart items and count
     */
    public function getCart(): void
    {
        $this->requireAuth();

        $userId = $this->getCurrentUserId();
        $cart = $this->cartModel->getUserCart($userId);

        if (!$cart) {
            $this->json(['success' => true, 'cart' => null, 'itemCount' => 0, 'total' => 0]);
        }

        $this->json([
            'success' => true,
            'cart' => $cart,
            'itemCount' => $cart['item_count'],
            'total' => $cart['total'],
        ]);
    }

    /**
     * Add product to cart
     */
    public function addToCart(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed');
        }

        $this->requireAuth();

        $data = json_decode(file_get_contents('php://input'), true);
        $productId = (int)($data['product_id'] ?? 0);
        $quantity = (int)($data['quantity'] ?? 1);

        if ($productId <= 0 || $quantity <= 0) {
            $this->json(['success' => false, 'message' => 'Invalid product or quantity'], 400);
        }

        // Verify product exists
        $product = $this->productModel->find($productId);
        if (!$product || $product['status'] !== 'active') {
            $this->json(['success' => false, 'message' => 'Product not available'], 404);
        }

        $userId = $this->getCurrentUserId();
        $cartId = $this->cartModel->getOrCreateCart($userId);

        $success = $this->cartModel->addItem($cartId, $productId, $quantity);

        if ($success) {
            $cart = $this->cartModel->getUserCart($userId);
            $this->json([
                'success' => true,
                'message' => 'Product added to cart',
                'itemCount' => $cart['item_count'],
                'total' => $cart['total'],
            ]);
        } else {
            $this->json(['success' => false, 'message' => 'Failed to add to cart'], 500);
        }
    }

    /**
     * Remove item from cart
     */
    public function removeFromCart(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed');
        }

        $this->requireAuth();

        $data = json_decode(file_get_contents('php://input'), true);
        $cartItemId = (int)($data['cart_item_id'] ?? 0);

        if ($cartItemId <= 0) {
            $this->json(['success' => false, 'message' => 'Invalid cart item'], 400);
        }

        $success = $this->cartModel->removeItem($cartItemId);

        if ($success) {
            $userId = $this->getCurrentUserId();
            $cart = $this->cartModel->getUserCart($userId);
            $this->json([
                'success' => true,
                'message' => 'Item removed from cart',
                'itemCount' => $cart['item_count'],
                'total' => $cart['total'],
            ]);
        } else {
            $this->json(['success' => false, 'message' => 'Failed to remove item'], 500);
        }
    }

    /**
     * Update item quantity
     */
    public function updateQuantity(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed');
        }

        $this->requireAuth();

        $data = json_decode(file_get_contents('php://input'), true);
        $cartItemId = (int)($data['cart_item_id'] ?? 0);
        $quantity = (int)($data['quantity'] ?? 1);

        if ($cartItemId <= 0 || $quantity < 0) {
            $this->json(['success' => false, 'message' => 'Invalid input'], 400);
        }

        $success = $this->cartModel->updateItemQuantity($cartItemId, $quantity);

        if ($success) {
            $userId = $this->getCurrentUserId();
            $cart = $this->cartModel->getUserCart($userId);
            $this->json([
                'success' => true,
                'message' => 'Quantity updated',
                'itemCount' => $cart['item_count'],
                'total' => $cart['total'],
            ]);
        } else {
            $this->json(['success' => false, 'message' => 'Update failed'], 500);
        }
    }

    /**
     * Clear cart
     */
    public function clearCart(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed');
        }

        $this->requireAuth();

        $userId = $this->getCurrentUserId();
        $cartId = $this->cartModel->getOrCreateCart($userId);
        $success = $this->cartModel->clearCart($cartId);

        if ($success) {
            $this->json([
                'success' => true,
                'message' => 'Cart cleared',
                'itemCount' => 0,
                'total' => 0,
            ]);
        } else {
            $this->json(['success' => false, 'message' => 'Failed to clear cart'], 500);
        }
    }
}
