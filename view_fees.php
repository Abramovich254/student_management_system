<?php
session_start();

if (!isset($_SESSION["username"]) || $_SESSION["usertype"] !== "admin") {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "schoolps");
$conn->set_charset("utf8mb4");

$search = trim($_GET['search'] ?? '');

// Delete entry if requested
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $conn->query("DELETE FROM fees WHERE id = $delete_id");
    header("Location: view_fees.php?search=" . urlencode($search));
    exit();
}

// Prepare search filter
$search_sql = "";
if ($search !== '') {
    $escaped = $conn->real_escape_string($search);
    $search_sql = "WHERE username LIKE '%$escaped%' OR student_id LIKE '%$escaped%'";
}

$query = "SELECT * FROM fees $search_sql ORDER BY id DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>All Fees - Admin</title>
  <?php include 'admin_css.php'; ?>
  <style>
    .content {
      margin-left: 220px;
      padding: 20px;
      margin-top: 60px;
    }

    @media (max-width: 768px) {
      .content {
        margin-left: 0;
      }
    }

    .table-container {
      max-height: 75vh;
      overflow-y: auto;
    }

    .btn-sm {
      padding: 3px 8px;
      font-size: 13px;
    }
  </style>
</head>
<body>
<?php include 'admin_sidebar.php'; ?>

<div class="content">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2>All Student Fees</h2>
    <a href="export_fees_pdf.php?search=<?= urlencode($search) ?>" class="btn btn-outline-danger btn-sm" target="_blank">
      Export PDF
    </a>
  </div>

  <form method="get" class="mb-3">
    <div class="input-group">
      <input type="text" name="search" class="form-control" placeholder="Search by name or student ID" value="<?= htmlspecialchars($search) ?>">
      <button type="submit" class="btn btn-outline-secondary">Search</button>
    </div>
  </form>

  <div class="table-container">
    <table class="table table-bordered table-hover table-striped">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Student Name</th>
          <th>Student ID</th>
          <th>Amount (KES)</th>
          <th>Remarks</th>
          <th>Date</th>
          <th>Added By</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php if ($result->num_rows > 0): ?>
        <?php
          $total = 0;
          while ($row = $result->fetch_assoc()):
            $total += $row['amount'];
        ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['username']) ?></td>
            <td><?= htmlspecialchars($row['student_id']) ?></td>
            <td><?= number_format($row['amount'], 2) ?></td>
            <td><?= htmlspecialchars($row['remarks']) ?></td>
            <td><?= isset($row['created_at']) && strtotime($row['created_at']) ? date("Y-m-d", strtotime($row['created_at'])) : 'N/A' ?></td>
            <td><?= htmlspecialchars($row['added_by']) ?></td>
            <td>
              <a href="?delete=<?= $row['id'] ?>&search=<?= urlencode($search) ?>" 
                 onclick="return confirm('Are you sure you want to delete this fee entry?');" 
                 class="btn btn-sm btn-danger">
                Delete
              </a>
            </td>
          </tr>
        <?php endwhile; ?>
        <tr class="fw-bold bg-light">
          <td colspan="3">Total Amount Collected</td>
          <td><?= number_format($total, 2) ?> KES</td>
          <td colspan="4"></td>
        </tr>
      <?php else: ?>
        <tr>
          <td colspan="8" class="text-center">No records found.</td>
        </tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
<?php $conn->close(); ?>
