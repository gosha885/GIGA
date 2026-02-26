<?php
/**
 * Base Controller
 * Common functionality for all controllers
 */

namespace Controllers;

use Helpers\Security;

abstract class BaseController
{
    protected array $data = [];
    protected string $view;

    /**
     * Load and render view
     */
    protected function render(string $view = null, array $data = []): void
    {
        $this->view = $view ?? $this->view;
        $this->data = array_merge($this->data, $data);

        extract($this->data);

        $viewPath = __DIR__ . '/../Views/' . $this->view . '.php';
        
        if (!file_exists($viewPath)) {
            die("View not found: {$viewPath}");
        }

        require_once $viewPath;
    }

    /**
     * Return JSON response
     */
    protected function json(array $data = [], int $status = 200): void
    {
        header('Content-Type: application/json');
        http_response_code($status);
        echo json_encode($data);
        exit;
    }

    /**
     * Check if user is logged in
     */
    protected function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }

    /**
     * Get current user ID
     */
    protected function getCurrentUserId(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    /**
     * Redirect to URL
     */
    protected function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }

    /**
     * Set flash message
     */
    protected function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    /**
     * Get and clear flash message
     */
    protected function getFlash(): ?array
    {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }

    /**
     * Require authentication
     */
    protected function requireAuth(): void
    {
        if (!$this->isLoggedIn()) {
            $this->setFlash('error', 'Please log in first');
            $this->redirect('/auth/login');
        }
    }

    /**
     * Require admin authentication
     */
    protected function requireAdmin(): void
    {
        if (!isset($_SESSION['admin_id'])) {
            $this->setFlash('error', 'Admin access required');
            $this->redirect('/admin/login');
        }
    }
}
