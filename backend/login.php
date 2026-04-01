<?php
header('Content-Type: application/json');

$host = "localhost";
$db   = "event_calendars"; // your database name
$user = "root";           // XAMPP default
$pass = "";               // XAMPP default empty
$charset = "utf8mb4";

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "msg" => "Database connection failed."]);
    exit;
}

// Get JSON from request
$data = json_decode(file_get_contents('php://input'), true);
$email = trim($data['email'] ?? '');
$password = trim($data['password'] ?? '');

if (!$email || !$password) {
    echo json_encode(["status" => "error", "msg" => "Please fill in all fields."]);
    exit;
}

// Fetch user
$stmt = $pdo->prepare("SELECT * FROM Users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {
    // Login successful
    session_start();
    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['full_name'] = $user['full_name'];
    echo json_encode(["status" => "success", "msg" => "Login successful"]);
} else {
    echo json_encode(["status" => "error", "msg" => "Invalid email or password"]);
}