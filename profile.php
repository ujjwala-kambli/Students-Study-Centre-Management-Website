<?php
session_start();
include "db.php";

// 🔒 LOGIN CHECK
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$email = $_SESSION['user'];

// ✅ FETCH USER DATA
$sql = "SELECT * FROM users WHERE email='$email'";
$result = mysqli_query($conn, $sql);

if(!$result){
    die("Query Error: " . mysqli_error($conn));
}

if(mysqli_num_rows($result) > 0){
    $row = mysqli_fetch_assoc($result);
}else{
    echo "User not found!";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>My Profile</title>

<!-- Main CSS -->
<link rel="stylesheet" href="style.css">

<!-- Profile CSS -->
<link rel="stylesheet" href="profile.css">

<style>
/* 👉 navbar खाली space साठी */
.profile-section{
    margin-top:20px;
}
</style>

</head>

<body>

<!-- ✅ NAVBAR (INDEX SAME) -->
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

<!-- PROFILE SECTION -->
<section class="profile-section">

<div class="profile-card">

<h2><?php echo htmlspecialchars($row['full_name']); ?></h2>

<div class="profile-info">
<p><span>Email:</span> <?php echo htmlspecialchars($row['email']); ?></p>
<p><span>Phone:</span> <?php echo htmlspecialchars($row['phone']); ?></p>
</div>

<a href="logout.php" class="profile-btn">Logout</a>

</div>

</section>

</body>
</html>