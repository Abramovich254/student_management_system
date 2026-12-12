<?php
session_start();

if (!isset($_SESSION["username"]) || $_SESSION["usertype"] !== "student") {
    header("Location: login.php");
    exit();
}

$student_username = $_SESSION["username"];

// Connect to DB
$conn = new mysqli("localhost", "root", "", "schoolps");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch enrolled courses
$sql = "SELECT course, course_price, email FROM course WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $student_username);
$stmt->execute();
$result = $stmt->get_result();
$courses = $result->fetch_all(MYSQLI_ASSOC);

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Fees</title>
    <link rel="stylesheet" href="student.css">
     <?php include 'student_css.php'; ?>
   
    <style>
        /* Beautified Table Styling */
        table {
            width: 90%;
            border-collapse: collapse;
            margin-top: 30px;
            font-family: Arial, sans-serif;
            font-size: 14px;
            background-color: #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        table th, table td {
            border: 1px solid #dee2e6;
            padding: 12px 15px;
            text-align: left;
        }

        table th {
            background-color: #3498db;
            color: white;
            font-weight: bold;
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table tr:hover {
            background-color: #f1f1f1;
        }

        .content {
            margin-left: 200px;
            padding: 20px;
        }

        .btn-download {
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #2ecc71;
            border: none;
            color: white;
            font-size: 14px;
            cursor: pointer;
            border-radius: 4px;
        }

        .btn-download:hover {
            background-color: #27ae60;
        }
    </style>
</head>
<body>

<!-- Header -->
  <?php include 'student_sidebar.php'; ?>

<!-- Main Content -->
<div class="content">
    <h2>My Course Fees</h2>

    <table>
        <tr>
            <th>Course</th>
            <th>Course Price</th>
            <th>Email</th>
        </tr>
        <?php foreach ($courses as $course): ?>
        <tr>
            <td><?php echo htmlspecialchars($course['course']); ?></td>
            <td><?php echo htmlspecialchars($course['course_price']); ?></td>
            <td><?php echo htmlspecialchars($course['email']); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <form method="post" action="generate_fees_pdf.php">
        <button type="submit" class="btn-download">Download PDF</button>
    </form>
</div>

</body>
</html>
