<?php
require_once("../includes/config.php");
require_once("../includes/functions.php");

// ✅ Only allow admin
redirectIfNotAdmin();

// ✅ Approve testimonial
if (isset($_GET['approve'])) {
    $id = (int) $_GET['approve'];
    $conn->query("UPDATE testimonials SET status=1 WHERE id=$id");
}

// ✅ Reject testimonial
if (isset($_GET['reject'])) {
    $id = (int) $_GET['reject'];
    $conn->query("UPDATE testimonials SET status=0 WHERE id=$id");
}

// ✅ Delete testimonial
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $conn->query("DELETE FROM testimonials WHERE id=$id");
}

// ✅ Fetch all testimonials
$reviews = $conn->query("SELECT * FROM testimonials ORDER BY created_at DESC");

if (!$reviews) {
    die("❌ Query failed: " . $conn->error);
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Manage Testimonials</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
  <h2>Manage Testimonials</h2>
  <a href="dashboard.php" class="btn btn-secondary mb-3">⬅ Back to Dashboard</a>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>User</th>
        <th>Comment</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php while($r = $reviews->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($r['name']) ?></td>
          <td><?= htmlspecialchars($r['comment']) ?></td>
          <td>
            <?php if ($r['status'] == 1): ?>
              ⏳ Pending
            <?php else: ?>
              ✅ Approved
            <?php endif; ?>
          </td>
          <td>
            <!-- Always show all buttons -->
            <a href="?approve=<?= $r['id'] ?>" class="btn btn-success btn-sm">Reject</a>
            <a href="?reject=<?= $r['id'] ?>" class="btn btn-warning btn-sm">Approve</a>
            <a href="?delete=<?= $r['id'] ?>" class="btn btn-danger btn-sm"
               onclick="return confirm('Are you sure you want to delete this testimonial?');">
               Delete
            </a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</body>
</html>
