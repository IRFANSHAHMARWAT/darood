<?php
// app/controllers/DashboardController.php
require_once __DIR__ . '/../models/User.php';

class DashboardController {
    private $pdo;
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: /?url=login");
            exit;
        }

        $user = User::findById($this->pdo, $_SESSION['user_id']);

        // TODO: load today counts, lifetime counts, points; for now just show user
        require __DIR__ . '/../views/dashboard.php';
    }
}
