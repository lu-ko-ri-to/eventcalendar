<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "event_calendar");

if ($conn->connect_error) {
    echo json_encode(["status"=>"error","msg"=>"DB connection failed"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(["status"=>"error","msg"=>"No data received"]);
    exit;
}

$name = $data['full_name'] ?? '';
$email = $data['email'] ?? '';
$password = $data['password'] ?? '';
$phone = $data['phone_number'] ?? '';

if (!$name || !$email || !$password) {
    echo json_encode(["status"=>"error","msg"=>"Missing fields"]);
    exit;
}

$hashed = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO Users (full_name, email, password, phone_number) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $hashed, $phone);

if ($stmt->execute()) {
    echo json_encode(["status"=>"success","msg"=>"Account created"]);
} else {
    echo json_encode(["status"=>"error","msg"=>"Email already exists"]);
}
?>