<?php
$host = "localhost";
$db = "electrozone";
$user = "root";  // use your MySQL username
$pass = "";      // use your MySQL password

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
