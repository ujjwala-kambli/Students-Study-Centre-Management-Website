<?php
session_start();
include("db.php");
?>

<!DOCTYPE html>
<html>
<head>
<title>Courses - Study Center</title>

<link rel="stylesheet" href="style.css">

<style>
body{
    font-family: Arial;
    background: linear-gradient(to right, purple, blue);
    margin:0;
}

/* BACK BUTTON */
.back-btn{
    position: fixed;
    top: 80px;
    left: 20px;
    background: #20c997;
    color: white;
    padding: 10px 15px;
    border-radius: 8px;
    text-decoration: none;
}

/* SECTION */
.course-section{
    padding: 20px;
    text-align: center;
}

/* TITLE */
.course-section h1{
    color:white;
    margin-bottom:10px;
}

/* IMAGE */
.course-image{
    width:90%;
    max-width:800px;
    height:320px;
    margin:10px auto;
    border-radius:15px;
    background:url('https://images.unsplash.com/photo-1498050108023-c5249f4df085');
    background-size:cover;
    background-position:center;
    position:relative;
    overflow:hidden;
    transition:0.5s;
}

.course-image:hover{
    transform: scale(1.08);
    filter: brightness(1.1);
}

/* TEXT OVER IMAGE */
.overlay{
    position:absolute;
    top:50%;
    left:50%;
    transform:translate(-50%,-50%);
    color:white;
}

.overlay h2{
    font-size:34px;
    margin:0;
}

.overlay p{
    margin-top:10px;
    font-size:16px;
}

/* CARD */
.course-container{
    display:flex;
    justify-content:center;
    margin-top:30px;
}

.course-card{
    background:white;
    padding:35px;
    width:320px;
    border-radius:15px;
    transition:0.3s;
}

.course-card:hover{
    transform: translateY(-10px);
    box-shadow: 0 0 25px rgba(32,201,151,0.8);
}

.course-card h2{
    color:purple;
}

/* BUTTON */
.view-btn{
    display:inline-block;
    margin-top:15px;
    padding:12px 22px;
    background: linear-gradient(45deg, #20c997, #007bff);
    color:white;
    border-radius:8px;
    text-decoration:none;
    transition:0.3s;
}

.view-btn:hover{
    transform: scale(1.1);
}

/* STATS */
.stats{
    margin-top:30px;
    color:white;
}
</style>

</head>

<body>

<!-- NAVBAR -->
<header>
<nav>
<div class="logo">
<img src="logo1.png">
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

<section class="course-section">

<h1>Our Course</h1>

<!-- IMAGE WITH TEXT -->
<div class="course-image">
    <div class="overlay">
        <h2>BCA Course</h2>
        <p>Build your future in IT with programming & web development</p>
    </div>
</div>

<!-- CARD -->
<div class="course-container">

<?php
$query = "SELECT * FROM courses";
$result = mysqli_query($conn, $query);

while($row = mysqli_fetch_assoc($result)) {
?>

<div class="course-card">

<h2><?php echo $row['course_name']; ?></h2>

<p><?php echo $row['description']; ?></p>

<p>💻 Programming</p>
<p>🌐 Web Development</p>
<p>🗄️ Database</p>

<a href="course_details.php?id=<?php echo $row['id']; ?>" class="view-btn">
View Details
</a>

</div>

<?php } ?>

</div>

<!-- STATS -->
<div class="stats">
<h3>Why Choose BCA?</h3>
<p>✔ 3 Years Course</p>
<p>✔ High Demand IT Jobs</p>
<p>✔ Practical Learning</p>
</div>

</section>

</body>
</html>