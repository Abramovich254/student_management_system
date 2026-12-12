<?php
error_reporting(0);
session_start();

$host = "localhost";
$username = "root";
$password = "";
$db = "schoolps";

$data = mysqli_connect($host, $username, $password, $db);
if (!$data) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['username'];
    $pass = $_POST['password'];

    $sql = "SELECT * FROM user WHERE username = '$name' AND password = '$pass'";
    $result = mysqli_query($data, $sql);
    $row = mysqli_fetch_array($result);

    if ($row) {
        $_SESSION["username"] = $row["username"];
        $_SESSION["usertype"] = $row["usertype"];

        if ($row["usertype"] == "admin") {
            header("Location: adminhome.php");
            exit();
        } elseif ($row["usertype"] == "student") {
            header("Location: studenthome.php");
            exit();
        }
    } else {
        $_SESSION['loginMessage'] = "Username or password is incorrect.";
        header("Location: login.php");
        exit();
    }
}
