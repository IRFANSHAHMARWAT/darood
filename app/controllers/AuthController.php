<?php
// app/controllers/AuthController.php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $pdo;
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function login() {
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (!$email || !$password) {
                $error = "Please provide email and password.";
            } else {
                $user = User::findByEmail($this->pdo, $email);
                if ($user && password_verify($password, $user['password_hash'])) {
                    $_SESSION['user_id'] = $user['id'];
                    header("Location: /?url=dashboard");
                    exit;
                } else {
                    $error = "Invalid credentials.";
                }
            }
        }
        require __DIR__ . '/../views/login.php';
    }

    public function register() {
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $password2 = $_POST['password2'] ?? '';

            if (!$name || !$email || !$password) {
                $error = "Please fill all fields.";
            } elseif ($password !== $password2) {
                $error = "Passwords do not match.";
            } elseif (User::findByEmail($this->pdo, $email)) {
                $error = "Email already registered.";
            } else {
                $password_hash = password_hash($password, PASSWORD_BCRYPT);
                $ok = User::create($this->pdo, $name, $email, $password_hash);
                if ($ok) {
                    header("Location: /?url=login");
                    exit;
                } else {
                    $error = "Registration failed, try again.";
                }
            }
        }
        require __DIR__ . '/../views/register.php';
    }

    public function logout() {
        session_unset();
        session_destroy();
        header("Location: /?url=login");
        exit;
    }
}
