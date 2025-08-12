<?php
// routes/web.php
$url = $_GET['url'] ?? 'dashboard';
$url = trim($url, '/');

// simple router - extend as we go
switch ($url) {
    case '':
    case 'dashboard':
        require __DIR__ . '/../app/controllers/DashboardController.php';
        (new DashboardController($pdo))->index();
        break;

    case 'login':
        require __DIR__ . '/../app/controllers/AuthController.php';
        (new AuthController($pdo))->login();
        break;

    case 'register':
        require __DIR__ . '/../app/controllers/AuthController.php';
        (new AuthController($pdo))->register();
        break;

    case 'logout':
        require __DIR__ . '/../app/controllers/AuthController.php';
        (new AuthController($pdo))->logout();
        break;

    default:
        http_response_code(404);
        echo "404 Not Found";
        break;
}
