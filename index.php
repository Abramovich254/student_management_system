<?php
error_reporting(0);
session_start();
session_destroy();

if ($_SESSION['message']) {
    $message = $_SESSION['message'];
    echo "<script type='text/javascript'>alert('$message');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System.</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
</head>
<body>

<nav>
    <label class="logo">Valence School</label>
    <ul>
        <li><a href="">Home</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="">Admission</a></li>
        <li><a href="login.php" class="btn btn-success">Login</a></li>
    </ul>
</nav>

<div class="section1">
    <label class="img-text">We teach students with care</label>
    <img class="main-img" src="school.png">
</div>

<div class="container">
    <div class="row">
        <div class="col-md-4">
            <img class="welcome-img" src="playground.jpg">
        </div>
        <div class="col-md-8">
            <h1>Welcome to Valence School</h1>
            <p>At Valence School, we believe in nurturing the potential of every student. Our dedicated faculty and comprehensive curriculum ensure that each child receives the attention and education they deserve. Join us in creating a brighter future for our students.</p>
            <p>Our school offers a wide range of extracurricular activities, modern facilities, and a supportive learning environment. We are committed to fostering academic excellence and personal growth in all our students.</p>
        </div>
    </div>
</div>

<center>
    <h1>Our Teachers.</h1>
</center>
<div class="container">
    <div class="row">
        <div class="col-md-4">
            <img class="teacher-img" src="teacher1.png">
            <p>This is a vibrant, academically challenging and encouraging environment where manifold viewpoints are prized and celebrated.</p>
        </div>
        <div class="col-md-4">
            <img class="teacher-img" src="teacher2.png">
            <p>Our school is a place where students are encouraged to explore their interests and develop their talents in a supportive and inclusive environment.</p>
        </div>
        <div class="col-md-4">
            <img class="teacher-img" src="teacher3.png">
            <p>We are committed to providing a high-quality education that prepares our students for success in the future.</p>
        </div>
    </div>
</div>

<center>
    <h1>Our courses.</h1>
</center>
<div class="container">
    <div class="row">
        <div class="col-md-4">
            <img class="teacher-img" src="web_development.png">
            <h3>Web Development</h3>
            <p>Learn the fundamentals of web development, including HTML, CSS, and JavaScript. Build your own websites and applications.</p>
        </div>
        <div class="col-md-4">
            <img class="teacher-img" src="digital_marketing.png">
            <h3>Digital Marketing</h3>
            <p>Explore the world of digital marketing, including SEO, social media marketing, and content creation. Develop skills to promote businesses online.</p>
        </div>
        <div class="col-md-4">
            <img class="teacher-img" src="graphic_design.png">
            <h3>Graphic Design</h3>
            <p>Discover the principles of graphic design, including typography, color theory, and layout. Create stunning visuals for print and digital media.</p>
        </div>
    </div>
</div>

<center>
    <h1>Admission Form</h1>
</center>
<div align="center" class="admission-form">
    <form action="data-check.php" method="POST">
        <div class="adm-int">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control">
        </div>
        <div class="adm-int">
            <label class="form-label">Email</label>
            <input type="text" name="email" class="form-control">
        </div>
        <div class="adm-int">
            <label class="form-label">Phone Number</label>
            <input type="text" name="phone" class="form-control">
        </div>
        <div class="adm-int">
            <label>Message</label>
            <textarea class="input-txt" name="message"></textarea>
        </div>
        <button type="submit" id="submit" class="btn btn-primary" value="apply" name="apply">Apply</button>
    </form>
</div>

<footer style="background:black; padding:20px; text-align:center; color:black;">
    <p>&copy; 2025 Valence School. All rights reserved.</p>
    
</footer>

</body>
</html>
