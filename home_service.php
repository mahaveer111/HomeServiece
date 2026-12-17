<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$conn = new mysqli("localhost", "root", "", "home_service_db");
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>