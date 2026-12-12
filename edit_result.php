<?php
// Enable error reporting for debugging (disable in production)
ini_set('display_errors', 1);
error_reporting(E_ALL);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

session_start();
if (!isset($_SESSION['usertype']) || $_SESSION['usertype'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$data = new mysqli('localhost', 'root', '', 'schoolps');
$data->set_charset('utf8mb4');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id = (int) $_POST['id'];
    $name = trim($_POST['name']);
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    $course = $_POST['course'];
    $results = trim($_POST['results']);
    $allowed_courses = ['web_design', 'graphic_design', 'digital_marketing'];

    if (!$email || !in_array($course, $allowed_courses, true)) {
        $error = 'Invalid input—check email and course!';
    } else {
        $stmt = $data->prepare("UPDATE results SET username=?, email=?, course=?, results=? WHERE id=?");
        $stmt->bind_param("ssssi", $name, $email, $course, $results, $id);
        $stmt->execute();
        $stmt->close();
        header('Location: view_results.php?msg=updated');
        exit;
    }
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if (!$id) {
    die('Invalid or missing record ID.');
}

$stmt = $data->prepare("SELECT username, email, course, results FROM results WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
$stmt->close();

if (!$row) {
    die('Record not found.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Result #<?= htmlspecialchars($id) ?></title>
    <?php include 'admin_css.php'; ?>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Minimalist Form Styling */
        body, html {
            height: 100%;
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
        }
        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }
        label {
            font-weight: bold;
        }
        .form-control {
            margin-bottom: 15px;
        }
        .btn {
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="container">
        <form method="post">
            <h2 class="text-center mb-4">Edit Student Result</h2>
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
            <div class="mb-3">
                <label for="name" class="form-label">Name:</label>
                <input type="text" class="form-control" id="username" name="name" required value="<?= htmlspecialchars($row['username']) ?>">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email:</label>
                <input type="email" class="form-control" id="email" name="email" required value="<?= htmlspecialchars($row['email']) ?>">
            </div>
            <div class="mb-3">
                <label for="course" class="form-label">Course:</label>
                <select class="form-select" id="course" name="course" required>
                    <option value="web_design" <?= $row['course'] == 'web_design' ? 'selected' : '' ?>>Web Design & Dev</option>
                    <option value="graphic_design" <?= $row['course'] == 'graphic_design' ? 'selected' : '' ?>>Graphic Design</option>
                    <option value="digital_marketing" <?= $row['course'] == 'digital_marketing' ? 'selected' : '' ?>>Digital Marketing</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="results" class="form-label">Results:</label>
                <input type="text" class="form-control" id="results" name="results" required value="<?= htmlspecialchars($row['results']) ?>">
            </div>
            <button type="submit" name="update" class="btn btn-primary">Save Changes</button>
            <a href="view_results.php" class="btn btn-secondary mt-2">Cancel</a>
        </form>
    </div>
</body>
</html>
<?php
$data->close();
?>
