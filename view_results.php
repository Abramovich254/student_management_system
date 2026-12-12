<?php
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if (!isset($_SESSION['usertype']) || $_SESSION['usertype'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$data = new mysqli('localhost', 'root', '', 'schoolps');
$data->set_charset('utf8mb4');

// Handle deletion
if (isset($_GET['delete_id'])) {
    $del_id = (int)$_GET['delete_id'];
    $stmt = $data->prepare("DELETE FROM results WHERE id = ?");
    $stmt->bind_param("i", $del_id);
    $stmt->execute();
    $stmt->close();
    header('Location: view_results.php?msg=deleted');
    exit;
}

// Handle search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$where = '';
$params = [];

if (!empty($search)) {
    $where = "WHERE username LIKE ? OR email LIKE ? OR course LIKE ?";
    $searchTerm = "%" . $search . "%";
    $params = [$searchTerm, $searchTerm, $searchTerm];
}

// Fetch all results (no pagination)
$sql = "SELECT id, username, email, course, results FROM results " . ($where ? $where : '') . " ORDER BY id DESC";
$stmt = $data->prepare($sql);
if ($where) {
    $stmt->bind_param('sss', ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Results</title>
    <?php include 'admin_css.php'; ?>
    <style>
        .content-area {
            margin-left: 220px;
            padding: 20px;
            margin-top: 56px;
        }

        .table-scroll {
            max-height: 600px;
            overflow-y: auto;
            border: 1px solid #ccc;
        }

        @media (max-width: 768px) {
            .content-area {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

<?php include 'admin_sidebar.php'; ?>

<div class="content-area">
    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
        <div class="alert alert-success">Result deleted successfully.</div>
    <?php endif; ?>

    <h1 class="mb-3">Student Results</h1>

    <!-- Search Form -->
    <form method="GET" class="mb-3 d-flex" role="search">
        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" class="form-control me-2" placeholder="Search by name, email, or course">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <!-- Scrollable Results Table -->
    <div class="table-scroll">
        <table class="table table-bordered table-striped mb-0">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Course</th>
                    <th>Result</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['username']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['course']) ?></td>
                            <td><?= htmlspecialchars($row['results']) ?></td>
                            <td>
                                <a href="edit_result.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Update</a>
                                <a href="view_results.php?delete_id=<?= $row['id'] ?>&search=<?= urlencode($search) ?>" 
                                   onclick="return confirm('Delete result for <?= htmlspecialchars($row['username']) ?>?');" 
                                   class="btn btn-sm btn-danger">Delete</a>
                                <a href="receipt.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-secondary">Slip</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center">No results found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>

<?php
$stmt->close();
$data->close();
?>
