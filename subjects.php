<?php
session_start();

// User must login
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

include("db.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Subjects | Study Center</title>

<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="subjects.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<!-- ================= NAVBAR ================= -->

<header>

<nav>

<div class="logo">

<img src="logo1.png">

<span>Study Center</span>

</div>

<a href="index.php" class="back-btn">
← Back
</a>

<ul>

<li><a href="index.php">Home</a></li>

<li><a href="courses.php">Courses</a></li>

<li><a href="subjects.php" class="active">Subjects</a></li>

<li><a href="syllabus.php">Syllabus</a></li>

<li><a href="materials.php">Materials</a></li>

<li><a href="contact.php">Contact</a></li>

</ul>

</nav>

</header>

<!-- ================= HERO ================= -->

<section class="hero">

<h1>

📘 Our Subjects

</h1>

<p>

Choose your BCA Year and access Notes,
Question Papers and Study Materials.

</p>
<h2 class="explore-heading">
Explore BCA Subjects Year-wise 
</h2>

<p class="explore-text">
Select FY, SY or TY to view the available subjects and study materials.
<b>Scroll Down to Explore Subjects</b>
</p>

</section>
<p class="subjects-info">
Select your academic year to explore the available subjects and learning resources.
</p>

<!-- ================= YEAR BUTTONS ================= -->

<div class="year-buttons">

<button onclick="showYear('FY')" class="active">

FY

</button>

<button onclick="showYear('SY')">

SY

</button>

<button onclick="showYear('TY')">

TY

</button>

</div>

<!-- ================= SUBJECT AREA ================= -->

<div class="subjects-container">

<!-- FY -->

<div id="FY" class="year-section">

<h2>

First Year (FY)

</h2>

<div class="subjects-grid">

<?php

$result=mysqli_query($conn,
"SELECT * FROM subjects
WHERE year='FY'
ORDER BY subject_name");

while($row=mysqli_fetch_assoc($result))
{

?>

<div class="subject-card">

<h3>

<?php echo htmlspecialchars($row['subject_name']); ?>

</h3>

<p>

<?php echo htmlspecialchars($row['description']); ?>

</p>

<a href="materials.php?subject_id=<?php echo $row['id']; ?>">

📄 View Materials

</a>

</div>

<?php

}

?>

</div>

</div>
<!-- ================= SY ================= -->

<div id="SY" class="year-section" style="display:none;">

<h2>

Second Year (SY)

</h2>

<div class="subjects-grid">

<?php

$result=mysqli_query($conn,
"SELECT * FROM subjects
WHERE year='SY'
ORDER BY subject_name");

while($row=mysqli_fetch_assoc($result))
{

?>

<div class="subject-card">

<h3>

<?php echo htmlspecialchars($row['subject_name']); ?>

</h3>

<p>

<?php echo htmlspecialchars($row['description']); ?>

</p>

<a href="materials.php?subject_id=<?php echo $row['id']; ?>">

📄 View Materials

</a>

</div>

<?php

}

?>

</div>

</div>

<!-- ================= TY ================= -->

<div id="TY" class="year-section" style="display:none;">

<h2>

Third Year (TY)

</h2>

<div class="subjects-grid">

<?php

$result=mysqli_query($conn,
"SELECT * FROM subjects
WHERE year='TY'
ORDER BY subject_name");

while($row=mysqli_fetch_assoc($result))
{

?>

<div class="subject-card">

<h3>

<?php echo htmlspecialchars($row['subject_name']); ?>

</h3>

<p>

<?php echo htmlspecialchars($row['description']); ?>

</p>

<a href="materials.php?subject_id=<?php echo $row['id']; ?>">

📄 View Materials

</a>

</div>

<?php

}

?>

</div>

</div>

</div>

<!-- ================= JAVASCRIPT ================= -->

<script>

function showYear(year){

var sections=document.querySelectorAll(".year-section");

sections.forEach(function(sec){

sec.style.display="none";

});

document.getElementById(year).style.display="block";

var buttons=document.querySelectorAll(".year-buttons button");

buttons.forEach(function(btn){

btn.classList.remove("active");

});

event.target.classList.add("active");

}

</script>

</body>

</html>