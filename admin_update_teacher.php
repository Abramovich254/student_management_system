<?php
session_start();
error_reporting(0);

if (!isset($_SESSION["username"])) {
    echo "<script>alert('Please log in first.'); window.location.href = 'login.php';</script>";
    exit;
} elseif ($_SESSION["usertype"] == "student") {
    echo "<script>alert('Access denied for students.'); window.location.href = 'login.php';</script>";
    exit;
}

// Database connection
$host = "localhost";
$user = "root";
$password = "";
$db = "schoolps";
$data = mysqli_connect($host, $user, $password, $db);

if ($_GET['teacher_id']) {
    $teacher_id = $_GET['teacher_id'];
    $sql = "SELECT * FROM teacher WHERE id='$teacher_id'";
    $result = mysqli_query($data, $sql);
    $info = $result->fetch_assoc();
}

if (isset($_POST['update_teacher'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $description = $_POST['description'];

    // Check if a new image is uploaded
    if ($_FILES['image']['name']) {
        $image = $_FILES['image']['name'];
        $tmp_name = $_FILES['image']['tmp_name'];
        $dst = "./image/" . $image;
        $dst_db = "image/" . $image;

        if (move_uploaded_file($tmp_name, $dst)) {
            // Update the teacher's image in the database
            $sql = "UPDATE teacher SET name='$name', description='$description', image='$dst_db' WHERE id='$id'";
        } else {
            echo "<script>alert('Failed to upload image');</script>";
        }
    } else {
        // If no new image is uploaded, keep the old one
        $sql = "UPDATE teacher SET name='$name', description='$description' WHERE id='$id'";
    }

    if (mysqli_query($data, $sql)) {
        echo "<script>alert('Teacher updated successfully'); window.location.href = 'admin_viewteacher.php';</script>";
        exit;
    } else {
        echo "<script>alert('Failed to update teacher');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Home</title>
    <?php include 'admin_css.php'; ?>
    <style type="text/css">
        label {
            display: inline-block;
            width: 150px;
            text-align: right;
            padding-top: 10px;
            padding-bottom: 10px;
            font-weight: bold;
        }

        .form_deg {
            background-color: skyblue;
            padding-top: 70px;
            padding-bottom: 70px;
            width: 600px;
            margin: auto;
        }
    </style>
</head>
<body>
    <?php include 'admin_sidebar.php'; ?>

    <div class="content">
        <center>
            <h1>Update Teacher Data</h1>
            <form class="form_deg" action="#" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $info['id']; ?>">
                <div>
                    <label>Teacher Name:</label>
                    <input type="text" name="name" value="<?php echo $info['name']; ?>">
                </div>
                <div>
                    <label>Description:</label>
                    <textarea name="description" rows="4"><?php echo $info['description']; ?></textarea>
                </div>
                <div>
                    <label>Teacher Image:</label>
                    <img width="100px" height="100px" src="<?php echo $info['image']; ?>" alt="Teacher Image">
                </div>
                <div>
                    <label>Update Image:</label>
                    <input type="file" name="image">
                </div>
                <div>
                    <input type="submit" name="update_teacher" value="Update" class="btn btn-success">
                </div>
            </form>
        </center>
    </div>
</body>
</html>
