<?php
// config/database.php
// Falls back to hardcoded cPanel credentials if no environment vars are set

$host = getenv('DB_HOST') ?: "localhost";
$dbname = getenv('DB_NAME') ?: "faceconn_darood";
$username = getenv('DB_USER') ?: "faceconn_darood";
$password = getenv('DB_PASS') ?: "CV7000ISJ@";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    // In production: log instead of echo
    die("ڈیٹا بیس کنکشن ناکام: " . $e->getMessage());
}
