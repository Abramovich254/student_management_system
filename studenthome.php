<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
} else if ($_SESSION["usertype"] == "admin") {
    header("Location: adminhome.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">

    <!-- Your custom CSS -->
    <link rel="stylesheet" href="student.css">
</head>
<body>
  <?php include 'student_sidebar.php'; ?>
   
    <div class="content">
    <h1> Welcome to the Student Dashboard</h1>
    <p>Here you can view student information and more.</p>
</div>

</body>
</html>
