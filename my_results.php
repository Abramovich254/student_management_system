<?php
session_start();
if (!isset($_SESSION["username"]) || $_SESSION["usertype"] !== "student") {
    header("Location: login.php");
    exit();
}

$student_username = $_SESSION["username"];
$conn = new mysqli("localhost", "root", "", "schoolps");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all result data for the student
$stmt = $conn->prepare("SELECT id, username, email, course, results FROM results WHERE username = ?");
$stmt->bind_param("s", $student_username);
$stmt->execute();
$result = $stmt->get_result();

include "student_sidebar.php"; // Ensures consistent layout with your existing design
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
<link rel="stylesheet" href="student.css">
<center>
<div class="results-container">
    <h2>My Results</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Course</th>
                <th>Result</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['username']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['course']) ?></td>
                    <td><?= htmlspecialchars($row['results']) ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <div class="download-btn">
        <a href="generate_results_pdf.php" target="_blank">
            <button>Download PDF</button>
        </a>
    </div>
</div>
            </center>

<style>
.results-container {
    max-width: 1000px;
    margin: 20px auto;
    padding: 20px;
    background: #1e1e2f;
    border-radius: 10px;
    color: #fff;
    font-family: Arial, sans-serif;
    margin-left:250px;
}
.results-container h2 {
    text-align: center;
    margin-bottom: 20px;
}
table {
    width: 100%;
    border-collapse: collapse;
    background-color: #2c2c3e;
    border-radius: 10px;
    overflow: hidden;
}
th, td {
    border: 1px solid #444;
    padding: 12px;
    text-align: center;
}
th {
    background-color: #3e3e5e;
    color: #fff;
}
td {
    background-color: orange;
}
.download-btn {
    text-align: center;
    margin-top: 20px;
}
button {
    background-color: #28a745;
    color: white;
    border: none;
    padding: 12px 25px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
}
button:hover {
    background-color: #218838;
}
</style>
