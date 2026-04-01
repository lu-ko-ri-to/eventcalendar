<?php
// Set JSON header
header('Content-Type: application/json');

// Hide PHP warnings from breaking JSON output
error_reporting(E_ALL);
ini_set('display_errors', 0);

try {
    // Connect to database
    $conn = new mysqli("localhost", "root", "", "event_calendars");
    if ($conn->connect_error) {
        throw new Exception("DB connection failed: " . $conn->connect_error);
    }

    // Get JSON data from frontend
    $data = json_decode(file_get_contents("php://input"), true);
    if (!$data) throw new Exception("No data received");

    // Extract fields
    $name = trim($data['full_name'] ?? '');
    $email = trim($data['email'] ?? '');
    $password = $data['password'] ?? '';
    $phone = trim($data['phone_number'] ?? '');

    // Check required fields
    if (!$name || !$email || !$password) throw new Exception("Missing required fields");

    // Hash password
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    // Default role
    $role = "user";

    // Prepare SQL insert
    $stmt = $conn->prepare("INSERT INTO Users (full_name, email, password, role, phone_number) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt) throw new Exception("Prepare failed: " . $conn->error);

    $stmt->bind_param("sssss", $name, $email, $hashed, $role, $phone);

    // Execute statement
    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "msg" => "Account created successfully"]);
    } else {
        // Likely duplicate email
        echo json_encode(["status" => "error", "msg" => "Email already exists"]);
    }

    // Close connections
    $stmt->close();
    $conn->close();

} catch (Exception $e) {
    // Catch any errors and return JSON
    echo json_encode(["status" => "error", "msg" => $e->getMessage()]);
}
?>