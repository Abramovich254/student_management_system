<?php
session_start();

$host = "localhost";
$user = "root";
$password = "";
$db = "schoolps";
$data = mysqli_connect($host, $user, $password, $db);

if ($data === false) {
    die("ERROR: Could not connect to the database.");
}

if (isset($_GET['student_id'])) {
    $user_id = $_GET['student_id'];

    // Prepare and bind to prevent SQL injection
    $stmt = mysqli_prepare($data, "DELETE FROM user WHERE id = ? AND usertype = 'student'");
    mysqli_stmt_bind_param($stmt, "i", $user_id);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['message'] = "Student deleted successfully.";
    } else {
        $_SESSION['message'] = "Error deleting student.";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($data);

    // Redirect to the view_student.php page
    header("Location: view_student.php");
    exit();
}
?>
