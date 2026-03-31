<?php
include 'db.php';
$data = json_decode(file_get_contents("php://input"));
$sql = "INSERT INTO Events (title, description, start_date, end_date, location)
VALUES ('$data->title', '$data->description', '$data->start_date', '$data->end_date', '$data->location')";
echo $conn->query($sql) ? "Success" : "Error";
?>