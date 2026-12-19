<?php
// Update these settings if your MySQL username or password is different.
$host = "localhost";
$dbname = "campus_db";
$username = "root";
$password = ""; // WAMP default is often blank.

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    header("Content-Type: application/json; charset=utf-8");
    echo json_encode(["status" => "error", "message" => "Database connection failed. Check config.php and MySQL."]);
    exit;
}
