<?php
session_start();
include("../db.php");

if(!isset($_SESSION['admin']))
{
    header("Location: http://localhost/Sakshi%20k/login.php");
    exit();
}

/* ✅ COUNT LOGIC */

// total users
$user_count = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM users"))['total'];

// total courses
$course_count = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM courses"))['total'];

// total uploads (notes + papers)
$notes_count = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM notes"))['total'];
$papers_count = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM question_papers"))['total'];

$total_uploads = $notes_count + $papers_count;
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI';}
body{background: linear-gradient(to right, purple, blue);}

.sidebar{
width:240px;height:100vh;background:#2c3e50;
position:fixed;top:0;left:0;padding:20px;
}

.sidebar h2{color:white;text-align:center;margin-bottom:20px;}

.sidebar a{
display:block;padding:12px;margin:10px 0;
background:#34495e;color:white;text-decoration:none;border-radius:6px;
}

.main{margin-left:240px;padding:20px;}

.topbar{
display:flex;justify-content:space-between;
background:white;padding:15px;border-radius:10px;
}

.cards{
margin-top:20px;
display:grid;
grid-template-columns:repeat(auto-fit, minmax(200px,1fr));
gap:20px;
}

.card{
background:white;padding:20px;
border-radius:10px;text-align:center;
}
</style>

</head>

<body>

<!-- ✅ SAME SIDEBAR -->
<?php include("../includes/admin_sidebar.php"); ?>

<div class="main">

<div class="topbar">
<h2>Welcome, <?php echo $_SESSION['admin']; ?></h2>
<a href="logout.php">Logout</a>
</div>

<div class="cards">

<div class="card">
<h1><?php echo $user_count; ?></h1>
<p>Users</p>
</div>

<div class="card">
<h1><?php echo $course_count; ?></h1>
<p>Courses</p>
</div>

<div class="card">
<h1><?php echo $total_uploads; ?></h1>
<p>Uploads</p>
</div>

</div>

</div>

</body>
</html>