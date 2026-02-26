<?php
/**
 * API Favorite Controller
 * AJAX endpoints for favorite/like operations
 */

namespace Controllers;

use Models\Favorite;
use Models\Product;

class ApiFavoriteController extends BaseController
{
    private Favorite $favoriteModel;
    private Product $productModel;

    public function __construct()
    {
        $this->favoriteModel = new Favorite();
        $this->productModel = new Product();
    }

    /**
     * Toggle favorite status
     */
    public function toggle(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed');
        }

        $this->requireAuth();

        $data = json_decode(file_get_contents('php://input'), true);
        $productId = (int)($data['product_id'] ?? 0);

        if ($productId <= 0) {
            $this->json(['success' => false, 'message' => 'Invalid product'], 400);
        }

        // Verify product exists
        $product = $this->productModel->find($productId);
        if (!$product) {
            $this->json(['success' => false, 'message' => 'Product not found'], 404);
        }

        $userId = $this->getCurrentUserId();
        $isFavorite = $this->favoriteModel->isFavorite($userId, $productId);

        if ($isFavorite) {
            $success = $this->favoriteModel->removeFavorite($userId, $productId);
            $action = 'removed';
        } else {
            $success = $this->favoriteModel->addFavorite($userId, $productId);
            $action = 'added';
        }

        if ($success) {
            $this->json([
                'success' => true,
                'isFavorite' => $action === 'added',
                'message' => "Product {$action} to favorites",
                'count' => $this->favoriteModel->getFavoritesCount($userId),
            ]);
        } else {
            $this->json(['success' => false, 'message' => 'Operation failed'], 500);
        }
    }

    /**
     * Get user favorites
     */
    public function getFavorites(): void
    {
        $this->requireAuth();

        $userId = $this->getCurrentUserId();
        $favorites = $this->favoriteModel->getUserFavorites($userId);

        $this->json([
            'success' => true,
            'favorites' => $favorites,
            'count' => count($favorites),
        ]);
    }

    /**
     * Remove from favorites
     */
    public function remove(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed');
        }

        $this->requireAuth();

        $data = json_decode(file_get_contents('php://input'), true);
        $productId = (int)($data['product_id'] ?? 0);

        if ($productId <= 0) {
            $this->json(['success' => false, 'message' => 'Invalid product'], 400);
        }

        $userId = $this->getCurrentUserId();
        $success = $this->favoriteModel->removeFavorite($userId, $productId);

        if ($success) {
            $this->json([
                'success' => true,
                'message' => 'Removed from favorites',
                'count' => $this->favoriteModel->getFavoritesCount($userId),
            ]);
        } else {
            $this->json(['success' => false, 'message' => 'Operation failed'], 500);
        }
    }
}
