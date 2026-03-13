<?php
session_start();
header('Content-Type: application/json');

$response = ['logged_in' => false]; // match JS snake_case
if (isset($_SESSION['user_id'])) {
    $response['logged_in'] = true;
}

echo json_encode($response);
?>
