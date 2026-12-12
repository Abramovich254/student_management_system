<?php
session_start();

if (!isset($_SESSION["username"]) || $_SESSION["usertype"] === "student") {
    header("Location: login.php");
    exit();
}

// DB connection
$conn = new mysqli("localhost", "root", "", "schoolps");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Delete a single entry
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $conn->query("DELETE FROM admission WHERE id = $delete_id");
    header("Location: admission.php");
    exit();
}

// Delete all entries
if (isset($_GET['delete_all']) && $_GET['delete_all'] === '1') {
    $conn->query("TRUNCATE TABLE admission"); // This also resets ID to 1
    header("Location: admission.php");
    exit();
}

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $limit;

// Total records
$total_sql = "SELECT COUNT(*) AS total FROM admission";
$total_result = $conn->query($total_sql);
$total_row = $total_result->fetch_assoc();
$total_admissions = $total_row['total'];
$total_pages = ceil($total_admissions / $limit);

// Fetch data
$sql = "SELECT * FROM admission ORDER BY id DESC LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - View Admissions</title>
    <?php include 'admin_css.php'; ?>
    <style>
        .content {
            margin-left: 220px;
            padding: 20px;
        }
        .table-container {
            max-height: 500px;
            overflow-y: auto;
            border: 1px solid #ccc;
        }
        .btn-delete {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
        }
        .btn-delete-all {
            background-color: #6c757d;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            float: right;
        }
        @media (max-width: 768px) {
            .content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

<?php include 'admin_sidebar.php'; ?>

<div class="content">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Students Who Applied for Admission</h1>
        <?php if ($total_admissions > 0): ?>
        <a href="admission.php?delete_all=1" onclick="return confirm('Delete ALL admission entries?');">
            <button class="btn-delete-all">Delete All</button>
        </a>
        <?php endif; ?>
    </div>

    <div class="table-container mb-3">
        <table class="table table-striped table-bordered mb-0">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Message</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $serial = $offset + 1;
                if ($result && $result->num_rows > 0):
                    while ($row = $result->fetch_assoc()):
                ?>
                        <tr>
                            <td><?= $serial++ ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['phone']) ?></td>
                            <td><?= htmlspecialchars($row['message']) ?></td>
                            <td>
                                <a href="admission.php?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this entry?');">
                                    <button class="btn-delete">Delete</button>
                                </a>
                            </td>
                        </tr>
                <?php
                    endwhile;
                else:
                    echo "<tr><td colspan='6' class='text-center'>No admission requests found.</td></tr>";
                endif;
                ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
        <nav>
            <ul class="pagination">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                        <a class="page-link" href="admission.php?page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>

</body>
</html>
<?php $conn->close(); ?>
