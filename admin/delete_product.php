<?php
include '../includes/config.php';
include '../includes/functions.php';

redirectIfNotAdmin();

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    // First fetch image to delete from uploads folder
    $res = $conn->query("SELECT image FROM products WHERE id = $id");
    if ($res && $res->num_rows > 0) {
        $img = $res->fetch_assoc()['image'];
        if (file_exists("uploads/$img")) {
            unlink("uploads/$img");  // Delete image file
        }
    }

    // Then delete the product
    $conn->query("DELETE FROM products WHERE id = $id");
}

header("Location: dashboard.php");
exit;
?>
