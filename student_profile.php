<?php
session_start();
error_reporting(0);

// Allow only logged-in users
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Connect to DB
$mysqli = new mysqli("localhost", "root", "", "schoolps");
if ($mysqli->connect_errno) {
    die("Connection failed: " . $mysqli->connect_error);
}

$current_user = $_SESSION['username'];
$usertype = $_SESSION['usertype'];

// Determine whose profile is being edited
if ($usertype === 'admin' && isset($_GET['id'])) {
    $target_username = $_GET['id'];
} else {
    $target_username = $current_user;
}

// Fetch profile
$stmt = $mysqli->prepare("SELECT username, email, phone FROM user WHERE username = ?");
$stmt->bind_param("s", $target_username);
$stmt->execute();
$result = $stmt->get_result();
$info = $result->fetch_assoc();
$stmt->close();

$success_message = "";
$error_message = "";

// Handle update
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update_profile'])) {
    $updated_username = trim($_POST['username']);
    $updated_email    = trim($_POST['email']);
    $updated_phone    = trim($_POST['phone']);
    $updated_pass     = $_POST['password'];

    if ($updated_username === "" || $updated_email === "") {
        $error_message = "Username and email are required.";
    } else {
        // Check for duplicate username (exclude current)
        $check_stmt = $mysqli->prepare("SELECT username FROM user WHERE username = ? AND username != ?");
        $check_stmt->bind_param("ss", $updated_username, $target_username);
        $check_stmt->execute();
        $check_stmt->store_result();

        if ($check_stmt->num_rows > 0) {
            $error_message = "Username already taken.";
            $check_stmt->close();
        } else {
            $check_stmt->close();

            // Update logic
            if (!empty($updated_pass)) {
                $update_stmt = $mysqli->prepare("UPDATE user SET username = ?, email = ?, phone = ?, password = ? WHERE username = ?");
                $update_stmt->bind_param("sssss", $updated_username, $updated_email, $updated_phone, $updated_pass, $target_username);
            } else {
                $update_stmt = $mysqli->prepare("UPDATE user SET username = ?, email = ?, phone = ? WHERE username = ?");
                $update_stmt->bind_param("ssss", $updated_username, $updated_email, $updated_phone, $target_username);
            }

            if ($update_stmt->execute()) {
                // If student updated themselves, update session
                if ($target_username === $current_user) {
                    $_SESSION['username'] = $updated_username;
                }
                $success_message = "Profile updated successfully!";
                $info['username'] = $updated_username;
                $info['email'] = $updated_email;
                $info['phone'] = $updated_phone;
                $target_username = $updated_username;
            } else {
                $error_message = "Error updating profile: " . $update_stmt->error;
            }

            $update_stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Update Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="student.css">
  <style>
    label {
        font-weight: bold;
        display: inline-block;
        text-align: right;
        width: 100px;
        padding-top: 10px;
        padding-bottom: 10px;
    }
    .div_deg {
        background-color: skyblue;
        width: 500px;
        padding: 40px 20px;
        border-radius: 10px;
    }
    .content {
        margin-left: 20%;
        margin-top: 5%;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        min-height: 60vh;
    }
    input[type="text"], input[type="email"], input[type="password"] {
        width: 250px;
        padding: 5px;
        margin-top: 5px;
        margin-bottom: 15px;
        border-radius: 4px;
        border: 1px solid #ccc;
    }
  </style>
</head>
<body>
  <?php include 'student_sidebar.php'; ?>

  <br><br><br>
  <center>
    <h1>Update Profile</h1><br><br>
    <div class="content">
      <form method="POST" action="">
        <div class="div_deg">

          <?php if (!empty($success_message)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              <?= $success_message ?>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          <?php endif; ?>

          <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              <?= $error_message ?>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          <?php endif; ?>

          <div>
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" value="<?= htmlspecialchars($info['username']) ?>" required>
          </div>
          <div>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($info['email']) ?>" required>
          </div>
          <div>
            <label for="phone">Phone:</label>
            <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($info['phone']) ?>">
          </div>
          <div>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" placeholder="Change password (optional)">
          </div>
          <input class="btn btn-primary" type="submit" name="update_profile" value="Update Profile">
        </div>
      </form>
    </div>
  </center>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
