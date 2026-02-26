<?php
/**
 * Admin Ads Controller
 * Advertisement management
 */

namespace Controllers\Admin;

use Controllers\BaseController;
use Models\Ad;
use Helpers\Security;

class AdsController extends BaseController
{
    private Ad $adModel;

    public function __construct()
    {
        $this->adModel = new Ad();
    }

    /**
     * List all ads
     */
    public function index(): void
    {
        $this->requireAdmin();

        $ads = $this->adModel->all();

        $this->render('admin/ads/index', [
            'ads' => $ads,
            'csrf_token' => Security::generateToken(),
        ]);
    }

    /**
     * Create ad
     */
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed');
        }

        $this->requireAdmin();

        $token = $_POST['csrf_token'] ?? '';
        if (!Security::verifyToken($token)) {
            $this->json(['success' => false, 'message' => 'Invalid token'], 403);
        }

        $title = Security::sanitize($_POST['title'] ?? '');
        $link = Security::sanitize($_POST['link'] ?? '');
        $position = in_array($_POST['position'] ?? '', ['left', 'right']) ? $_POST['position'] : 'left';
        $sortOrder = (int)($_POST['sort_order'] ?? 0);

        if (empty($title)) {
            $this->json(['success' => false, 'message' => 'Title required'], 400);
        }

        $adId = $this->adModel->create([
            'title' => $title,
            'link' => $link,
            'position' => $position,
            'sort_order' => $sortOrder,
            'active' => true,
        ]);

        if ($adId) {
            $this->json(['success' => true, 'message' => 'Ad created', 'id' => $adId]);
        } else {
            $this->json(['success' => false, 'message' => 'Creation failed'], 500);
        }
    }

    /**
     * Update ad
     */
    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed');
        }

        $this->requireAdmin();

        $token = $_POST['csrf_token'] ?? '';
        if (!Security::verifyToken($token)) {
            $this->json(['success' => false, 'message' => 'Invalid token'], 403);
        }

        $adId = (int)($_POST['id'] ?? 0);
        $title = Security::sanitize($_POST['title'] ?? '');
        $link = Security::sanitize($_POST['link'] ?? '');
        $position = in_array($_POST['position'] ?? '', ['left', 'right']) ? $_POST['position'] : 'left';
        $active = isset($_POST['active']) ? (bool)$_POST['active'] : true;

        if ($adId <= 0 || empty($title)) {
            $this->json(['success' => false, 'message' => 'Invalid input'], 400);
        }

        $success = $this->adModel->update($adId, [
            'title' => $title,
            'link' => $link,
            'position' => $position,
            'active' => $active,
        ]);

        if ($success) {
            $this->json(['success' => true, 'message' => 'Ad updated']);
        } else {
            $this->json(['success' => false, 'message' => 'Update failed'], 500);
        }
    }

    /**
     * Delete ad
     */
    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed');
        }

        $this->requireAdmin();

        $adId = (int)($_POST['id'] ?? 0);

        if ($adId <= 0) {
            $this->json(['success' => false, 'message' => 'Invalid ad'], 400);
        }

        $success = $this->adModel->delete($adId);

        if ($success) {
            $this->json(['success' => true, 'message' => 'Ad deleted']);
        } else {
            $this->json(['success' => false, 'message' => 'Delete failed'], 500);
        }
    }
}
