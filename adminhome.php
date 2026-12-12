<?php
session_start();

if (!isset($_SESSION["username"]) || $_SESSION["usertype"] !== "admin") {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "schoolps");
$conn->set_charset("utf8mb4");

// Total students (based on course records)
$students_result = $conn->query("SELECT COUNT(*) AS total_students FROM course");
$total_students = $students_result->fetch_assoc()['total_students'] ?? 0;

// Total teachers from teacher table
$teachers_result = $conn->query("SELECT COUNT(*) AS total_teachers FROM teacher");
$total_teachers = $teachers_result->fetch_assoc()['total_teachers'] ?? 0;

// Total fees collected (sum of course_price)
$fees_result = $conn->query("SELECT SUM(course_price) AS total_fees FROM course");
$total_fees = $fees_result->fetch_assoc()['total_fees'] ?? 0;

// Count of students per course from course table
$expected_courses = ['web_design', 'digital_marketing', 'graphic_design'];
$course_counts = array_fill_keys($expected_courses, 0);

$course_query = $conn->query("SELECT course, COUNT(*) AS total FROM course GROUP BY course");
if ($course_query) {
    while ($row = $course_query->fetch_assoc()) {
        $course = $row['course'];
        if (isset($course_counts[$course])) {
            $course_counts[$course] = $row['total'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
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
  <h1 class="mb-4">Welcome to the Admin Dashboard</h1>
  <p class="mb-5">Here you can manage student admissions, courses, and more.</p>

  <!-- Summary Cards -->
  <div class="row g-4 mb-5">
    <div class="col-md-4">
      <div class="card text-white bg-primary h-100">
        <div class="card-body">
          <h5 class="card-title">Total Students</h5>
          <p class="card-text fs-3"><?= $total_students ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card text-white bg-success h-100">
        <div class="card-body">
          <h5 class="card-title">Total Teachers</h5>
          <p class="card-text fs-3"><?= $total_teachers ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card text-white bg-warning h-100">
        <div class="card-body">
          <h5 class="card-title">Total Fees Collected</h5>
          <p class="card-text fs-3"><?= number_format($total_fees, 2) ?> KES</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Course Breakdown -->
  <h3 class="mb-3">Students Registered Per Course</h3>
  <table class="table table-bordered w-50">
    <thead class="table-light">
      <tr>
        <th>Course</th>
        <th>Number of Students</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>Web Design</td>
        <td><?= $course_counts['web_design'] ?></td>
      </tr>
      <tr>
        <td>Digital Marketing</td>
        <td><?= $course_counts['digital_marketing'] ?></td>
      </tr>
      <tr>
        <td>Graphic Design</td>
        <td><?= $course_counts['graphic_design'] ?></td> 
      </tr>
    </tbody>
  </table>
</div>

<?php $conn->close(); ?>
</body>
</html>
