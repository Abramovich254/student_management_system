<?php
session_start();

if (!isset($_SESSION["username"])) {

    header("Location: login.php");
    

}
else if ($_SESSION["usertype"] == "student") {
    header("Location: login.php");}

// Database connection
$host = "localhost";
$user = "root";
$password = "";
$db = "schoolps";
$data = mysqli_connect($host, $user, $password, $db);

if (isset($_POST['add_teacher'])) {
    $t_name = $_POST['name'];
    $t_description = $_POST['description'];
    $t_image = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    $dst = "./image/" . $t_image;
    $dst_db = "image/" . $t_image;

    if (move_uploaded_file($tmp_name, $dst)) {
        $sql = "INSERT INTO teacher (name, description, image) VALUES ('$t_name', '$t_description', '$dst_db')";
        $result = mysqli_query($data, $sql);
        if ($result) {
            echo "<script>alert('Teacher added successfully');</script>";
        
        } else {
            echo "<script>alert('Failed to add teacher');</script>";
        
        }
    }

}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin home</title>
    <style> 
    .div_deg{
        background-color: skyblue;
        padding-top: 70px;
        padding-bottom: 70px;
        width: 500px;
    }
    label {
        font-weight: bold;
        display: inline-block;
        text-align: right;
    
    }
    </style>
    <?php include 'admin_css.php'; ?>
   
</head>
<body>
    <?php include 'admin_sidebar.php'; ?>
  

<div class="content">
    <center>
    <h1> Add Teacher.</h1><br><br>
    <div class="div_deg">
        <form action="#" method="POST" enctype="multipart/form-data">
            <div>
                <label> Teachername:</label>
                <input type="text" name="name" placeholder="Enter username">
            </div>
            <br>
            <div>
                <label> Description:</label>
                <textarea type="text" name= "description"></textarea>
            </div>
            <br>
            <div>
                <label> Image:</label>
                <input type="file" name="image">
            </div>
            <br>
            <div>
        
                <input type="submit" name="add_teacher" value="Add Teacher" class="btn btn-success">
            </div>
        
    
</div>



    

    
</body>
</html>