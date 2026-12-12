<?php
session_start();

if (!isset($_SESSION["username"]) || $_SESSION["usertype"] !== "admin") {
    header("Location: login.php");
    exit;
}

$host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'schoolps';
$message = '';

$conn = new mysqli($host, $db_user, $db_pass, $db_name);
$conn->set_charset('utf8mb4');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['username'] ?? '');
    $student_id = trim($_POST['student_id'] ?? '');
    $amount = floatval($_POST['amount'] ?? 0);
    $remarks = trim($_POST['remarks'] ?? '');
    $added_by = $_SESSION['username'];

    if ($name && $student_id && $amount > 0) {
        $stmt = $conn->prepare("INSERT INTO fees (username, student_id, amount, remarks, added_by) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('ssdss', $name, $student_id, $amount, $remarks, $added_by);

        if ($stmt->execute()) {
            $lastId = $stmt->insert_id;
            $message = "<div class='alert alert-success'>
                Fee added successfully.
                <a href='receipt1.php?id={$lastId}' class='btn btn-outline-success btn-sm ms-2' target='_blank'>Download Receipt</a>
            </div>";
        } else {
            $message = "<div class='alert alert-danger'>Error: " . htmlspecialchars($stmt->error) . "</div>";
        }

        $stmt->close();
    } else {
        $message = "<div class='alert alert-warning'>Please fill out all required fields correctly.</div>";
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Add Fees - Admin</title>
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
  </style>
</head>
<body>
  <?php include 'admin_sidebar.php'; ?>

  <div class="content">
    <h1 class="mb-4">Add Student Fee & Download Receipt</h1>
    <?= $message ?>

    <!-- View Fees Button -->
    <div class="d-flex justify-content-end mb-3">
        <a href="view_fees.php" class="btn btn-outline-secondary">View Fees</a>
    </div>

    <form method="post" class="needs-validation" novalidate>
      <div class="row mb-3">
        <div class="col-md-6">
          <label for="username" class="form-label">Student Name</label>
          <input type="text" id="username" name="username" class="form-control" required>
          <div class="invalid-feedback">Please enter the student's name.</div>
        </div>
        <div class="col-md-6">
          <label for="student_id" class="form-label">Student ID</label>
          <input type="text" id="student_id" name="student_id" class="form-control" required>
          <div class="invalid-feedback">Please enter the student ID.</div>
        </div>
      </div>

      <div class="mb-3">
        <label for="amount" class="form-label">Amount (KES)</label>
        <input type="number" id="amount" name="amount" class="form-control" step="0.01" min="0.01" required>
        <div class="invalid-feedback">Enter a valid amount greater than 0.</div>
      </div>

      <div class="mb-3">
        <label for="remarks" class="form-label">Remarks (optional)</label>
        <textarea id="remarks" name="remarks" class="form-control" rows="3"></textarea>
      </div>

      <button type="submit" class="btn btn-primary">Save Fee</button>
    </form>
  </div>

  <script>
    (function () {
      'use strict';
      const forms = document.querySelectorAll('.needs-validation');
      forms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
          if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
          }
          form.classList.add('was-validated');
        }, false);
      });
    })();
  </script>
</body>
</html>
