<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION["username"]) || $_SESSION["usertype"] == "student") {
    header("Location: login.php");
    exit;
}

// Database connection
$host = "localhost";
$user = "root";
$password = "";
$db = "schoolps";
$data = new mysqli($host, $user, $password, $db);
if ($data->connect_error) {
    die("Connection failed: " . $data->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_result'])) {
    $name = $_POST['username'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $results = $_POST['results'];

    $stmt = $data->prepare("INSERT INTO results (username, email, course, results) VALUES (?, ?, ?, ?)");
    if ($stmt === false) {
        die("Prepare failed: " . $data->error);
    }
    $stmt->bind_param("ssss", $name, $email, $course, $results);

    if ($stmt->execute()) {
        echo "<script>alert('Results added successfully');</script>";
    } else {
        echo "<script>alert('Error adding result: " . $stmt->error . "');</script>";
    }
    $stmt->close();
}

$data->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Home - Add Results</title>
    <?php include 'admin_css.php'; ?>
    <style>
        .div_deg { background-color: skyblue; padding: 50px 0 40px; width: 500px; }
        label { font-weight: bold; display: inline-block; width: 150px; }
    </style>
</head>
<body>
    <?php include 'admin_sidebar.php'; ?>
    <div class="content">
        <center>
            <h1>Add Examination Results</h1>
            <div class="div_deg">
                <form action="#" method="POST">
                    <div><label>Name:</label><input type="text" name="username" placeholder="Enter student name" required></div><br>
                    <div><label>Email:</label><input type="email" name="email" placeholder="Enter student email" required></div><br>
                    <div>
                        <label>Course:</label>
                        <select name="course" required>
                            <option value="web_design">Web design and development</option>
                            <option value="graphic_design">Graphic design</option>
                            <option value="digital_marketing">Digital marketing</option>
                        </select>
                    </div><br><br><br>
                    <div><label>Results:</label><input type="text" name="results" placeholder="Enter course results" required></div><br>
                    <div><input type="submit" name="add_result" value="Add Result" class="btn btn-success"></div>
                </form>
            </div>
        </center>
    </div>
</body>
</html>
