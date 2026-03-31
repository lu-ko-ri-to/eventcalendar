<?php
$conn = new mysqli("localhost", "root", "", "event_calendars");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>