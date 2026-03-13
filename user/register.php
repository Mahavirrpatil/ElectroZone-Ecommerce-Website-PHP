<?php
session_start();
header("Content-Type: application/json");
require_once("../includes/config.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  echo json_encode(["success" => false, "message" => "Invalid request"]);
  exit;
}

$name  = trim($_POST['name'] ?? "");
$email = trim($_POST['email'] ?? "");
$pass  = $_POST['password'] ?? "";

if ($name === "" || $email === "" || $pass === "") {
  echo json_encode(["success" => false, "message" => "All fields are required"]);
  exit;
}

// Check duplicate email
$chk = $conn->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
$chk->bind_param("s", $email);
$chk->execute();
$chk->store_result();
if ($chk->num_rows > 0) {
  echo json_encode(["success" => false, "message" => "Email already registered"]);
  exit;
}

$hash = password_hash($pass, PASSWORD_DEFAULT);
$ins = $conn->prepare("INSERT INTO users (name, email, password, created_at) VALUES (?,?,?,NOW())");
$ins->bind_param("sss", $name, $email, $hash);
$ins->execute();

$_SESSION['user_id']   = $ins->insert_id;
$_SESSION['user_name'] = $name;

echo json_encode(["success" => true, "message" => "Registration successful"]);
