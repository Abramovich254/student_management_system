<?php
session_start();
error_reporting(0);

// Ensure only admin can access
if (!isset($_SESSION["username"]) || $_SESSION["usertype"] == "student") {
    header("Location: login.php");
    exit();
}

// Database connection
$host = "localhost";
$user = "root";
$password = "";
$db = "schoolps";
$data = new mysqli($host, $user, $password, $db);

// Check connection
if ($data->connect_error) {
    die("Connection failed: " . $data->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_course'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $course = $_POST['course'];
    $course_price = trim($_POST['course_price']);

    if (!is_numeric($course_price)) {
        echo "<script>alert('Course price must be a valid number');</script>";
    } else {
        // Optional: Prevent duplicate course enrollments
        $check_stmt = $data->prepare("SELECT * FROM course WHERE username = ? AND course = ?");
        $check_stmt->bind_param("ss", $username, $course);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            echo "<script>alert('This student is already enrolled in this course.');</script>";
        } else {
            // Insert course
            $stmt = $data->prepare("INSERT INTO course (username, email, course, course_price) VALUES (?, ?, ?, ?)");
            if ($stmt === false) {
                die("Prepare failed: " . $data->error);
            }
            $stmt->bind_param("ssss", $username, $email, $course, $course_price);

            if ($stmt->execute()) {
                echo "<script>alert('Course added successfully');</script>";
            } else {
                echo "<script>alert('Error adding course: " . $stmt->error . "');</script>";
            }

            $stmt->close();
        }

        $check_stmt->close();
    }
}

$data->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Add Course</title>
    <?php include 'admin_css.php'; ?>
    <style>
        .div_deg {
            background-color: skyblue;
            padding-top: 50px;
            padding-bottom: 40px;
            width: 500px;
        }
        label {
            font-weight: bold;
            display: inline-block;
            width: 150px;
        }
    </style>
</head>
<body>
    <?php include 'admin_sidebar.php'; ?>

    <div class="content">
        <center>
            <h1>Add Course</h1>
            <br><br>
            <div class="div_deg">
                <form action="#" method="POST">
                    <div>
                        <label>Username:</label>
                        <input type="text" name="username" placeholder="Enter student username" required>
                    </div>
                    <br>
                    <div>
                        <label>Email:</label>
                        <input type="email" name="email" placeholder="Enter student email" required>
                    </div>
                    <br>
                    <div>
                        <label>Course:</label>
                        <select name="course" required>
                            <option value="web_design">Web design and development</option>
                            <option value="graphic_design">Graphic design</option>
                            <option value="digital_marketing">Digital marketing</option>
                        </select>
                    </div>
                    <br><br><br>
                    <div>
                        <label>Course Price:</label>
                        <input type="text" name="course_price" placeholder="Enter course price" required>
                    </div>
                    <br>
                    <div>
                        <input type="submit" name="add_course" value="Add Course" class="btn btn-success">
                    </div>
                </form>
            </div>
        </center>
    </div>
</body>
</html>
