<?php
session_start();
error_reporting(0);

if (!isset($_SESSION['username']) || $_SESSION['usertype'] === 'student') {
    header('Location: login.php');
    exit;
}

// DB connection
$conn = new mysqli('localhost', 'root', '', 'schoolps');
if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}

// Handle deletion
if (isset($_GET['course_id'])) {
    $course_id = intval($_GET['course_id']);
    if ($conn->query("DELETE FROM course WHERE id = $course_id")) {
        header("Location: admin_view_course.php?msg=deleted");
        exit();
    } else {
        echo "<script>alert('Error deleting course: " . $conn->error . "');</script>";
    }
}

// Redirect to edit page
if (isset($_GET['edit_id'])) {
    header("Location: admin_edit_course.php?id=" . intval($_GET['edit_id']));
    exit;
}

// Search
$search = isset($_GET['search']) ? trim($conn->real_escape_string($_GET['search'])) : '';
$where = !empty($search) ? 
    "WHERE username LIKE '%$search%' OR email LIKE '%$search%' OR course LIKE '%$search%'" : '';

// Pagination
$limit = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Get total
$total_sql = "SELECT COUNT(*) AS total FROM course $where";
$total_result = $conn->query($total_sql);
$total_row = $total_result->fetch_assoc();
$total_courses = $total_row['total'];
$total_pages = ceil($total_courses / $limit);

// Fetch paginated
$sql = "SELECT * FROM course $where ORDER BY id DESC LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);

$serial = $offset + 1; // serial number starts here
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - View Courses</title>
    <?php include 'admin_css.php'; ?>
    <style>
        .content {
            margin-left: 220px;
            padding: 20px;
        }

        @media (max-width: 768px) {
            .content {
                margin-left: 0;
            }
        }

        .table-container {
            max-height: 500px;
            overflow-y: auto;
            border: 1px solid #dee2e6;
        }
    </style>
</head>
<body>

<?php include 'admin_sidebar.php'; ?>

<div class="content">
    <h1 class="mb-4">View Courses and Download Receipt</h1>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
        <div class="alert alert-success">Course deleted successfully.</div>
    <?php endif; ?>

    <!-- Search -->
    <form method="GET" class="mb-3 d-flex" role="search">
        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" class="form-control me-2" placeholder="Search by name, email, or course">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <!-- Scrollable Table -->
    <div class="table-container mb-3">
        <table class="table table-bordered table-striped mb-0">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Course</th>
                    <th>Price</th>
                    <th>Delete</th>
                    <th>Update</th>
                    <th>Receipt</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $serial++ ?></td>
                            <td><?= htmlspecialchars($row['username']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['course']) ?></td>
                            <td><?= htmlspecialchars($row['course_price']) ?></td>
                            <td>
                                <a href="admin_view_course.php?course_id=<?= $row['id'] ?>&search=<?= urlencode($search) ?>&page=<?= $page ?>" 
                                   onclick="return confirm('Delete this course?');"
                                   class="btn btn-danger btn-sm">Delete</a>
                            </td>
                            <td>
                                <a href="admin_view_course.php?edit_id=<?= $row['id'] ?>&search=<?= urlencode($search) ?>&page=<?= $page ?>" 
                                   class="btn btn-primary btn-sm">Update</a>
                            </td>
                            <td>
                                <a href="generate_receipt.php?course_id=<?= $row['id'] ?>" class="btn btn-success btn-sm">Receipt</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="8" class="text-center">No courses found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
        <nav>
            <ul class="pagination">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>

</body>
</html>
