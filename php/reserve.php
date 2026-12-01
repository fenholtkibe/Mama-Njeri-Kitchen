<?php
// Processes the reservation form and stores it in MySQL

$page = "../html/index.html";

function go_back($page, $status, $msg = "") {
    $query = "status=" . $status;
    if ($msg !== "") {
        $query .= "&msg=" . urlencode($msg);
    }
    header("Location: " . $page . "?" . $query . "#reservation");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: " . $page);
    exit;
}

// 1. Collect and clean the form data
$name     = trim($_POST["name"] ?? "");
$email    = trim($_POST["email"] ?? "");
$phone    = preg_replace('/\s+/', '', $_POST["phone"] ?? "");
$date     = $_POST["date"] ?? "";
$guests   = (int) ($_POST["guests"] ?? 0);
$meal     = trim($_POST["meal"] ?? "");
$requests = trim($_POST["requests"] ?? "");

// 2. Server-side validation (in case JavaScript is switched off)
$allowedMeals = ["", "Nyama Choma", "Ugali & Beef", "Chicken Pilau", "Chapati & Beans", "Other"];

if (!preg_match("/^[A-Za-z' -]{3,60}$/", $name)) {
    go_back($page, "error", "Please enter a valid full name.");
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    go_back($page, "error", "Please enter a valid email address.");
}
if (!preg_match('/^(?:\+254|0)[17]\d{8}$/', $phone)) {
    go_back($page, "error", "Please enter a valid Kenyan telephone number.");
}
$d = DateTime::createFromFormat("Y-m-d", $date);
if (!$d || $d->format("Y-m-d") !== $date || $date < date("Y-m-d")) {
    go_back($page, "error", "Please choose a valid date that is not in the past.");
}
if ($guests < 1 || $guests > 30) {
    go_back($page, "error", "Number of guests must be between 1 and 30.");
}
if (!in_array($meal, $allowedMeals, true)) {
    go_back($page, "error", "Please choose a meal from the list.");
}
if (strlen($requests) > 500) {
    go_back($page, "error", "Special requests must be 500 characters or fewer.");
}

// 3. Save to the database using a prepared statement (prevents SQL injection)
require "db_connect.php";

$sql = "INSERT INTO reservations
        (full_name, email, phone, reservation_date, guests, preferred_meal, special_requests)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssiss", $name, $email, $phone, $date, $guests, $meal, $requests);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    go_back($page, "success");
} else {
    $stmt->close();
    $conn->close();
    go_back($page, "error", "Could not save your reservation. Please try again.");
}
