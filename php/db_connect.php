<?php
// Database connection settings (XAMPP defaults: user "root", no password)
$host = "localhost";
$user = "root";
$password = "";
$database = "mama_njeri_kitchen";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
