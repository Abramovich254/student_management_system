<?php
session_start();

if (!isset($_SESSION["username"]) || $_SESSION["usertype"] !== "admin") {
    header("Location: login.php");
    exit();
}

$host = "localhost";
$user = "root";
$password = "";
$db = "schoolps";
$conn = new mysqli($host, $user, $password, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_GET["id"]) || empty($_GET["id"])) {
    die("No student ID specified.");
}

$student_id = intval($_GET["id"]);

// Fetch student data
$stmt = $conn->prepare("SELECT username, email, phone FROM user WHERE id = ? AND usertype = 'student'");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();

if (!$student) {
    die("Student not found.");
}

$success_message = "";
$error_message = "";

// Update logic
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_student"])) {
    $new_username = trim($_POST["username"]);
    $new_email = trim($_POST["email"]);
    $new_phone = trim($_POST["phone"]);
    $new_password = $_POST["password"];

    if (empty($new_username) || empty($new_email)) {
        $error_message = "Username and email are required.";
    } else {
        $check_stmt = $conn->prepare("SELECT id FROM user WHERE username = ? AND id != ?");
        $check_stmt->bind_param("si", $new_username, $student_id);
        $check_stmt->execute();
        $check_stmt->store_result();

        if ($check_stmt->num_rows > 0) {
            $error_message = "Username already exists.";
        } else {
            $check_stmt->close();

            if (!empty($new_password)) {
                $update_stmt = $conn->prepare("UPDATE user SET username = ?, email = ?, phone = ?, password = ? WHERE id = ?");
                $update_stmt->bind_param("ssssi", $new_username, $new_email, $new_phone, $new_password, $student_id);
            } else {
                $update_stmt = $conn->prepare("UPDATE user SET username = ?, email = ?, phone = ? WHERE id = ?");
                $update_stmt->bind_param("sssi", $new_username, $new_email, $new_phone, $student_id);
            }

            if ($update_stmt->execute()) {
                $success_message = "Student updated successfully.";
                $student["username"] = $new_username;
                $student["email"] = $new_email;
                $student["phone"] = $new_phone;
            } else {
                $error_message = "Failed to update student.";
            }
            $update_stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Student</title>
    <?php include 'admin_css.php'; ?>
    <style>
        .content {
            padding: 30px;
            margin-left: 220px;
        }
        .form-box {
            width: 500px;
            background-color: skyblue;
            padding: 30px;
            border-radius: 10px;
        }
        label {
            font-weight: bold;
            display: inline-block;
            width: 120px;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 250px;
            padding: 6px;
            margin-bottom: 15px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
    </style>
</head>
<body>
<?php include 'admin_sidebar.php'; ?>
<div class="content">
    <h2>Update Student</h2>
    <form method="POST">
        <div class="form-box">

            <?php if (!empty($success_message)): ?>
                <div class="alert alert-success"><?= $success_message ?></div>
            <?php endif; ?>

            <?php if (!empty($error_message)): ?>
                <div class="alert alert-danger"><?= $error_message ?></div>
            <?php endif; ?>

            <div>
                <label>Username:</label>
                <input type="text" name="username" value="<?= htmlspecialchars($student['username']) ?>" required>
            </div>
            <div>
                <label>Email:</label>
                <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required>
            </div>
            <div>
                <label>Phone:</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($student['phone']) ?>">
            </div>
            <div>
                <label>Password:</label>
                <input type="password" name="password" placeholder="Change password.">
            </div>
            <br>
            <input class="btn btn-primary" type="submit" name="update_student" value="Update Student">
        </div>
    </form>
</div>
</body>
</html>
