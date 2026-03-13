<?php
session_start();
require_once("../includes/config.php");

// Always return JSON
header("Content-Type: application/json");

// Check login
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_name'])) {
    echo json_encode(["success" => false, "message" => "Login required."]);
    exit;
}

$name    = $_SESSION['user_name'];  // take from session
$comment = trim($_POST['comment'] ?? '');

if ($comment === "") {
    echo json_encode(["success" => false, "message" => "Review cannot be empty."]);
    exit;
}

// Insert into DB
$stmt = $conn->prepare("INSERT INTO testimonials (name, comment, status, created_at) VALUES (?, ?, 'pending', NOW())");
$stmt->bind_param("ss", $name, $comment);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Review submitted! Pending admin approval."]);
} else {
    echo json_encode(["success" => false, "message" => "Error saving review: " . $conn->error]);
}

$stmt->close();
?>
