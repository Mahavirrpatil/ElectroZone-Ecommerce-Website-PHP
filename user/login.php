<?php
session_start();
header("Content-Type: application/json");
require_once("../includes/config.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  echo json_encode(["success" => false, "message" => "Invalid request"]);
  exit;
}

$email = trim($_POST['email'] ?? "");
$pass  = $_POST['password'] ?? "";

if ($email === "" || $pass === "") {
  echo json_encode(["success" => false, "message" => "Email and password required"]);
  exit;
}

$stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email=? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();

if ($res && $res->num_rows === 1) {
  $u = $res->fetch_assoc();
  if (password_verify($pass, $u['password'])) {
    $_SESSION['user_id']   = $u['id'];
    $_SESSION['user_name'] = $u['name'];
    echo json_encode(["success" => true, "message" => "Login successful"]);
    exit;
  }
}

echo json_encode(["success" => false, "message" => "Invalid email or password"]);
