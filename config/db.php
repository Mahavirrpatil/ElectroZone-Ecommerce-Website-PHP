<?php
$host = "localhost";
$user = "root"; // your MySQL username
$password = ""; // your MySQL password
$dbname = "electrozone"; // your database name

$conn = mysqli_connect($host, $user, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
