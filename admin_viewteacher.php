<?php
session_start();
error_reporting(0);

// Redirect if not admin
if (!isset($_SESSION["username"]) || $_SESSION["usertype"] == "student") {
    header("Location: login.php");
    exit();
}

// DB connection
$conn = new mysqli("localhost", "root", "", "schoolps");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle deletion
if (isset($_GET['teacher_id'])) {
    $teacher_id = intval($_GET['teacher_id']);
    $delete_sql = "DELETE FROM teacher WHERE id = $teacher_id";
    if ($conn->query($delete_sql)) {
        echo "<script>alert('Teacher deleted successfully'); window.location.href='admin_viewteacher.php';</script>";
        exit();
    } else {
        echo "<script>alert('Failed to delete teacher');</script>";
    }
}

// Search setup
$search = isset($_GET['search']) ? trim($conn->real_escape_string($_GET['search'])) : '';
$where_clause = "";
if (!empty($search)) {
    $where_clause = "WHERE name LIKE '%$search%' OR description LIKE '%$search%'";
}

// Pagination setup
$limit = 5;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Total count for pagination
$total_count_sql = "SELECT COUNT(*) AS total FROM teacher $where_clause";
$total_result = $conn->query($total_count_sql);
$total_row = $total_result->fetch_assoc();
$total_teachers = $total_row['total'];
$total_pages = ceil($total_teachers / $limit);

// Fetch teachers
$sql = "SELECT * FROM teacher $where_clause LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - View Teachers</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include 'admin_css.php'; ?>
</head>
<body>
<?php include 'admin_sidebar.php'; ?>

<div class="content p-4">
    <h1 class="mb-4">View All Teacher Data</h1>

    <!-- Search Form -->
    <form method="GET" class="mb-3 d-flex" role="search">
        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" class="form-control me-2" placeholder="Search teachers by name or description">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <!-- Export to PDF only -->
    <div class="mb-3">
        <a href="export_teachers_pdf.php" class="btn btn-outline-danger btn-sm">📄 Export to PDF</a>
    </div>

    <!-- Table -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Image</th>
                <th>Delete</th>
                <th>Update</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['description']) ?></td>
                        <td>
                            <img src="<?= htmlspecialchars($row['image']) ?>" alt="Teacher Image" style="width: 100px; height: 100px;">
                        </td>
                        <td>
                            <a href="admin_viewteacher.php?teacher_id=<?= $row['id'] ?>&search=<?= urlencode($search) ?>&page=<?= $page ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Are you sure you want to delete this teacher?');">
                                Delete
                            </a>
                        </td>
                        <td>
                            <a href="admin_update_teacher.php?teacher_id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Update</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6" class="text-center">No teachers found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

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
