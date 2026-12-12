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

$conn = new mysqli($host, $user, $password, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get search term
$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$search_term = "%$search%";

// Pagination settings
$limit = 10;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $limit;

// Count total matching students
$count_stmt = $conn->prepare("SELECT COUNT(*) AS total FROM user WHERE usertype='student' AND username LIKE ?");
$count_stmt->bind_param("s", $search_term);
$count_stmt->execute();
$total_students = $count_stmt->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_students / $limit);

// Get student data for current page
$stmt = $conn->prepare("SELECT id, student_id, username, email, phone FROM user 
                        WHERE usertype='student' AND username LIKE ? 
                        ORDER BY id DESC LIMIT ? OFFSET ?");
$stmt->bind_param("sii", $search_term, $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM user WHERE id = $id AND usertype = 'student'");
    header("Location: view_student.php?search=" . urlencode($search));
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Students</title>
    <?php include 'admin_css.php'; ?>
    <style>
        .content { padding: 30px; }
        table { border-collapse: collapse; width: 95%; margin-top: 20px; background-color: #fff; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: center; }
        th { background-color: skyblue; }
        .pagination { margin-top: 20px; }
        .pagination a {
            padding: 6px 12px;
            background-color: #ddd;
            color: black;
            margin: 0 3px;
            text-decoration: none;
            border-radius: 4px;
        }
        .pagination a.active {
            background-color: skyblue;
            font-weight: bold;
        }
        .action-btn {
            padding: 5px 10px;
            margin: 2px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .update-btn { background-color: #4CAF50; color: white; }
        .delete-btn { background-color: #f44336; color: white; }
        .export-btn {
            background-color: #2196F3;
            color: white;
            border: none;
            padding: 8px 16px;
            margin-bottom: 10px;
            border-radius: 4px;
            cursor: pointer;
        }
        .search-box input[type="text"] {
            padding: 5px;
            width: 200px;
        }
        .search-box input[type="submit"] {
            padding: 5px 10px;
        }
    </style>
</head>
<body>
<?php include 'admin_sidebar.php'; ?>
<div class="content">
    <center>
        <h1>Registered Students</h1>

        <form method="GET" class="search-box">
            <input type="text" name="search" placeholder="Search by name" value="<?= htmlspecialchars($search) ?>">
            <input type="submit" value="Search">
            <a href="export_students_pdf.php">
                <button type="button" class="export-btn">Export All to PDF</button>
            </a>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['student_id']) ?></td>
                        <td><?= htmlspecialchars($row['username']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['phone']) ?></td>
                        <td>
                            <a href="update_student.php?id=<?= $row['id'] ?>">
                                <button class="action-btn update-btn">Update</button>
                            </a>
                            <a href="?delete=<?= $row['id'] ?>&search=<?= urlencode($search) ?>" onclick="return confirm('Are you sure you want to delete this student?');">
                                <button class="action-btn delete-btn">Delete</button>
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5">No students found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>

        <div class="pagination">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?search=<?= urlencode($search) ?>&page=<?= $i ?>" class="<?= ($i == $page) ? 'active' : '' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
    </center>
</div>
</body>
</html>
