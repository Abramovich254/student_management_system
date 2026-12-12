<?php
session_start();

if (!isset($_SESSION["username"]) || $_SESSION["usertype"] === "student") {
    header("Location: login.php");
    exit();
}

$host = "localhost";
$user = "root";
$password = "";
$db = "schoolps";

$data = new mysqli($host, $user, $password, $db);
if ($data->connect_error) {
    die("Connection failed: " . $data->connect_error);
}

if (isset($_POST['add_student'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $usertype = "student";
    $password_plain = $_POST['password']; // plain-text

    // Check if username exists
    $stmt = $data->prepare("SELECT id FROM user WHERE username = ?");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $stmt->store_result();
    $row_count = $stmt->num_rows;

    if ($row_count > 0) {
        echo "<script>alert('Username already exists.')</script>";
        echo "<script>window.location.href='add_student.php'</script>";
        exit();
    } else {
        // Generate unique student_id
        $result = $data->query("SELECT MAX(student_id) AS max_id FROM user WHERE student_id LIKE 'STD%'");
        $row = $result->fetch_assoc();

        if ($row['max_id']) {
            $last_id_num = (int)substr($row['max_id'], 3); // Extract numeric part
            $new_id_num = $last_id_num + 1;
            $student_id = "STD" . str_pad($new_id_num, 3, '0', STR_PAD_LEFT);
        } else {
            $student_id = "STD001"; // First ID
        }

        // Insert new student
        $stmt = $data->prepare("INSERT INTO user (student_id, username, phone, email, usertype, password) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $student_id, $name, $phone, $email, $usertype, $password_plain);

        if ($stmt->execute()) {
            echo "<script>alert('Student added successfully.')</script>";
        } else {
            echo "<script>alert('Failed to add student.')</script>";
        }

        echo "<script>window.location.href='add_student.php'</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
    <?php include 'admin_css.php'; ?>
    <style>
        label {
            display: inline-block;
            text-align: right;
            width: 100px;
            padding: 10px 0;
            font-weight: bold;
        }
        .div-deg {
            width: 400px;
            background-color: skyblue;
            padding: 70px 30px;
            border-radius: 10px;
        }
        input {
            width: 250px;
            padding: 5px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
<?php include 'admin_sidebar.php'; ?>
<center>
    <div class="content">
        <h1>Add Student</h1>
        <div class="div-deg">
            <form method="POST">
                <div>
                    <label>Username:</label>
                    <input type="text" name="name" required>
                </div>
                <div>
                    <label>Email:</label>
                    <input type="email" name="email" required>
                </div>
                <div>
                    <label>Phone:</label>
                    <input type="text" name="phone" required>
                </div>
                <div>
                    <label>Password:</label>
                    <input type="text" name="password" required>
                </div>
                <div>
                    <input type="submit" class="btn btn-primary" name="add_student" value="Add Student">
                </div>
            </form>
        </div>
    </div>
</center>
</body>
</html>
