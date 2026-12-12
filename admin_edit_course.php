<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Access control
if (!isset($_SESSION['username']) || $_SESSION['usertype'] === 'student') {
    header('Location: login.php');
    exit;
}

// DB connection
$data = mysqli_connect('localhost', 'root', '', 'schoolps') or die('Connection failed: ' . mysqli_connect_error());

// Validate ID
if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die('Invalid course ID');
}
$id = (int)$_GET['id'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($data, $_POST['username']);
    $email = mysqli_real_escape_string($data, $_POST['email']);
    $course = mysqli_real_escape_string($data, $_POST['course']);
    $price = mysqli_real_escape_string($data, $_POST['course_price']);

    $update = "UPDATE course SET username='$username', email='$email', course='$course', course_price='$price' WHERE id=$id";
    if (mysqli_query($data, $update)) {
        header("Location: admin_view_course.php?msg=updated");
        exit;
    } else {
        $error = "Update failed: " . mysqli_error($data);
    }
}

// Fetch existing course data
$query = "SELECT * FROM course WHERE id=$id";
$result = mysqli_query($data, $query);
$info = mysqli_fetch_assoc($result);

if (!$info) {
    die('Course not found.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Course</title>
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
  <h2>Edit Course #<?= $id ?></h2>

  <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= $error ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="form-group mb-3">
      <label>Username</label>
      <input name="username" class="form-control" value="<?= htmlspecialchars($info['username']) ?>" required>
    </div>

    <div class="form-group mb-3">
      <label>Email</label>
      <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($info['email']) ?>" required>
    </div>

    <div class="form-group mb-3">
      <label>Course</label>
      <select name="course" class="form-control" required>
        <option value="web_design" <?= $info['course'] === 'web_design' ? 'selected' : '' ?>>Web Design and Development</option>
        <option value="graphic_design" <?= $info['course'] === 'graphic_design' ? 'selected' : '' ?>>Graphic Design</option>
        <option value="digital_marketing" <?= $info['course'] === 'digital_marketing' ? 'selected' : '' ?>>Digital Marketing</option>
      </select>
    </div>

    <div class="form-group mb-4">
      <label>Course Price (KES)</label>
      <input type="number" name="course_price" class="form-control" value="<?= htmlspecialchars($info['course_price']) ?>" required>
    </div>

    <button type="submit" class="btn btn-success">Save Changes</button>
    <a href="admin_view_course.php" class="btn btn-secondary">Cancel</a>
  </form>
</div>
</body>
</html>
