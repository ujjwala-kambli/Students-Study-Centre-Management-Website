<?php
session_start();

// User must login first
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include("db.php");

$result = mysqli_query($conn, "SELECT * FROM syllabus");
?>

<!DOCTYPE html>
<html>
<head>
<title>Syllabus</title>

<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="syllabus.css?v=2">

</head>

<body style="background: linear-gradient(to right, purple, blue); margin:0; font-family: Arial;">

<!-- ✅ NAVBAR (SAME AS INDEX) -->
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
<a href="index.php" class="back-btn">← Back</a>

<!-- ✅ TITLE -->
<h2 class="title">📚 Syllabus Download</h2>

<div class="container">

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<div class="card">
    <h3><?php echo $row['year']; ?></h3>

    <!-- VIEW -->
    <a href="syllabus/<?php echo urlencode($row['file_name']); ?>" 
       target="_blank" 
       class="btn view">
       View
    </a>

    <!-- DOWNLOAD -->
    <a href="download.php?file=<?php echo urlencode($row['file_name']); ?>" 
class="btn download">
Download
</a>

</div>

<?php } ?>

</div>

</body>
</html>