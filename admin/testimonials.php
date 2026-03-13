<?php
include("../config/db.php");

// Handle approve/delete actions
if (isset($_GET['approve'])) {
    $id = intval($_GET['approve']);
    mysqli_query($conn, "UPDATE testimonials SET status='approved' WHERE id=$id");
}
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM testimonials WHERE id=$id");
}

// Pagination Setup
$limit = 5;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Count total testimonials
$countResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM testimonials");
$totalRows = mysqli_fetch_assoc($countResult)['total'];
$totalPages = ceil($totalRows / $limit);

// Fetch testimonials with limit
$result = mysqli_query($conn, "SELECT * FROM testimonials ORDER BY created_at DESC LIMIT $offset, $limit");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Testimonials - Admin Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <h2 class="mb-4">Manage Customer Testimonials</h2>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Name</th>
        <th>Comment</th>
        <th>Status</th>
        <th>Date</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
      <tr>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['comment']) ?></td>
        <td><?= $row['status'] ?></td>
        <td><?= $row['created_at'] ?></td>
        <td>
          <?php if($row['status'] != 'approved') { ?>
            <a href="?approve=<?= $row['id'] ?>&page=<?= $page ?>" class="btn btn-success btn-sm">Approve</a>
          <?php } ?>
          <a href="?delete=<?= $row['id'] ?>&page=<?= $page ?>" onclick="return confirm('Delete this?')" class="btn btn-danger btn-sm">Delete</a>
        </td>
      </tr>
    <?php } ?>
    </tbody>
  </table>

  <!-- Pagination Links -->
  <nav>
    <ul class="pagination justify-content-center">
      <?php for ($i = 1; $i <= $totalPages; $i++) { ?>
        <li class="page-item <?= $i == $page ? 'active' : '' ?>">
          <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
        </li>
      <?php } ?>
    </ul>
  </nav>

</div>
</body>
</html>
