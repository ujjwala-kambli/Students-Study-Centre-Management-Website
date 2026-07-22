<?php
session_start();
include("db.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Study Centre</title>

<link rel="stylesheet" href="style.css">

<style>

/* CARD */
.material-card{
    position: relative;
    text-align: center;
    padding: 25px;
    border-radius: 15px;
    background: #fff;
    overflow: hidden;
    transition: 0.4s;
}

/* 🌈 GRADIENT BORDER */
.material-card::before{
    content: "";
    position: absolute;
    inset: -2px;
    background: linear-gradient(45deg, #ff00cc, #3333ff, #00ffcc);
    z-index: -1;
    border-radius: 15px;
    opacity: 0;
    transition: 0.4s;
}

/* GLOW ON HOVER */
.material-card:hover::before{
    opacity: 1;
}

/* SHADOW */
.material-card:hover{
    transform: translateY(-12px) scale(1.05);
    box-shadow: 0 20px 40px rgba(0,0,0,0.3);
}

/* ✨ SHINE EFFECT */
.material-card::after{
    content: "";
    position: absolute;
    top: 0;
    left: -100%;
    width: 50%;
    height: 100%;
    background: rgba(255,255,255,0.4);
    transform: skewX(-25deg);
}

.material-card:hover::after{
    animation: shine 0.7s;
}

@keyframes shine{
    100%{
        left: 150%;
    }
}

/* 🌈 ICON GRADIENT */
.material-card img{
    width: 70px;
    height: 70px;
    margin-bottom: 10px;

    filter: invert(30%) sepia(90%) saturate(600%) hue-rotate(260deg);
    transition: 0.4s;
}

.material-card:hover img{
    filter: invert(60%) sepia(100%) saturate(800%) hue-rotate(180deg);
    transform: scale(1.15) rotate(5deg);
}

</style>

</head>

<body>

<!-- NAVBAR -->
<header>
<nav>
<div class="logo">
    <img src="logo1.png" alt="Study Centre Logo">
    <span>Study Centre</span>
</div>

<ul>
<li><a href="index.php">Home</a></li>
<li><a href="courses.php">Courses</a></li>
<li><a href="subjects.php">Subjects</a></li>
<li><a href="syllabus.php">Syllabus</a></li>
<li><a href="materials.php">Materials</a></li>
<li><a href="contact.php">Contact</a></li>

<?php if(isset($_SESSION['user'])) { ?>
    <li><a href="profile.php">Profile</a></li>
    <li><a href="logout.php">Logout</a></li>
<?php } else { ?>
    <li><a href="login.php">Login</a></li>
    <li><a href="register.php">Register</a></li>
<?php } ?>
</ul>

</nav>
</header>

<!-- HERO -->
<div class="hero">
<h1>Student Study Centre Management System</h1>
<p>Manage Students • Courses • Study Materials</p>
<a href="courses.php">
    <button class="btn">Explore Courses</button>
</a>
</div>

<!-- 🔥 STUDY MATERIAL ULTRA -->
<section>
<h2 class="title">Study Materials</h2>

<div class="card-container">

<div class="card material-card">
    <img src="https://img.icons8.com/ios-filled/100/book.png"/>
    <h3>Notes</h3>
    <p>Subject wise notes available</p>
    <a href="materials.php" class="btn view">View</a>
</div>

<div class="card material-card">
    <img src="https://img.icons8.com/ios-filled/100/test-passed.png"/>
    <h3>Question Papers</h3>
    <p>Subjects wise papers available</p>
    <a href="materials.php" class="btn view">View</a>
</div>

<div class="card material-card">
    <img src="https://img.icons8.com/ios-filled/100/open-book.png"/>
    <h3>Syllabus</h3>
    <p>Get your syllabus</p>
    <a href="syllabus.php" class="btn view">View</a>
</div>

<div class="card material-card">
    <img src="https://img.icons8.com/ios-filled/100/open-book.png"/>

    <h3>Important Links</h3>
    <a href="https://bcanotes.tech/notes"target="_blank">
    Explore BCA Notes
</a>

<a href="https://www.geeksforgeeks.org" target="_blank">
GeeksforGeeks
</a>

<br><br>

<a href="https://www.w3schools.com" target="_blank">
W3Schools
</a>

<br><br>

<a href="https://www.tutorialspoint.com" target="_blank">
TutorialsPoint
</a>
</div>
</section>

<!-- ABOUT -->
<section>
    <h2 class="title">About Study Centre</h2>

    <p style="text-align:center; max-width:850px; margin:auto; line-height:1.7; font-size:16px;">
        The Student Study Centre Management System is a smart and user-friendly platform designed to simplify 
        the academic experience for both students and administrators. It allows seamless management of courses, 
        subjects, study materials, and user data in one centralized system.
        
        <br><br>

        Students can easily explore available courses, access subject-wise notes, download previous year question 
        papers, and stay updated with the latest syllabus. The system is designed to provide quick access to all 
        essential study resources, helping students save time and focus more on learning.

        <br><br>

        On the other hand, administrators have full control to manage students, upload study materials, update 
        syllabus content, and organize academic data efficiently. The platform ensures smooth communication and 
        better organization of educational content.

        <br><br>
    </p>
</section>

<!-- FOOTER -->
<footer>
©️ 2026 Student Study Centre | Designed by Sakshi
</footer>

<script>
function explore(){
    window.location.href = "courses.php";
}
</script>

</body>
</html>