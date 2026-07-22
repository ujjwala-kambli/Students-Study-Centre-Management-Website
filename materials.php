<?php
session_start();

// User must login first
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include("db.php");

// check subject_id
$subject_id = isset($_GET['subject_id']) ? $_GET['subject_id'] : null;
// check subject_id
$subject_id = isset($_GET['subject_id']) ? $_GET['subject_id'] : null;

// query
if($subject_id){
    $sql = "SELECT * FROM subjects WHERE id = $subject_id";
} else {
    $sql = "SELECT * FROM subjects";
}

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Materials</title>

<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="materials.css?v=3">

</head>

<body style="background: linear-gradient(to right, purple, blue); margin:0;">

<header>
<nav>
<div class="logo">
<img src="logo1.png">
<span>Study Center</span>
</div>

<ul>
<li><a href="index.php">Home</a></li>
<li><a href="courses.php">Courses</a></li>
<li><a href="subjects.php">Subjects</a></li>
<li><a href="syllabus.php">Syllabus</a></li>
<li><a href="materials.php">Materials</a></li>
<li><a href="contact.php">Contact</a></li>
</ul>
</nav>
</header>
<a href="index.php" class="back-btn">← Back</a>

<div class="materials-container">

<h1>📚 Study Materials</h1>

<div class="materials-grid">

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<div class="card">

<h3><?php echo $row['subject_name']; ?></h3>

<p>Select category</p>

<!-- ✅ BUTTON ROW FIX -->
<div class="btn-row">

<a href="notes.php?subject_id=<?php echo $row['id']; ?>" class="btn view">
📘 Notes
</a>

<a href="papers.php?subject_id=<?php echo $row['id']; ?>" class="btn download">
📝 Question Papers
</a>

</div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>