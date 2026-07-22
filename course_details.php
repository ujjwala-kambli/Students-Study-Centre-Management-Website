<?php
include("db.php");

$id = $_GET['id'];

$sql = "SELECT * FROM courses WHERE id='$id'";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){
    $row = mysqli_fetch_assoc($result);
}else{
    echo "Course not found!";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo $row['course_name']; ?></title>

<style>
body{
    font-family: Arial;
    background: linear-gradient(to right, purple, blue);
    margin:0;
}

.course-details{
    max-width: 900px;
    margin: 40px auto;
    background: #fff;
    padding: 30px;
    border-radius: 10px;
}

.course-details h1{
    color: purple;
}

.course-details h3{
    margin-top: 20px;
    color: #333;
}

.course-details p{
    line-height: 1.6;
    color: #555;
}

.course-details ul{
    margin-left: 20px;
}

.back-btn{
    display:inline-block;
    margin-top:20px;
    padding:10px 20px;
    background:#20c997;
    color:#fff;
    text-decoration:none;
    border-radius:5px;
}
</style>

</head>

<body>

<div class="course-details">

<h1><?php echo $row['course_name']; ?></h1>

<p><?php echo nl2br($row['description']); ?></p>

<!-- ✅ EXTRA INFORMATION -->

<h3>Course Duration</h3>
<p>3 Years (6 Semesters)</p>

<h3>Eligibility</h3>
<p>12th pass (any stream, preferably with Mathematics)</p>

<h3>Subjects Covered</h3>
<ul>
<li>C Programming</li>
<li>C++</li>
<li>Java</li>
<li>Database Management System (DBMS)</li>
<li>Web Development (HTML, CSS, JavaScript)</li>
<li>Computer Networks</li>
<li>Operating System</li>
</ul>

<h3>Career Opportunities</h3>
<ul>
<li>Software Developer</li>
<li>Web Developer</li>
<li>Data Analyst</li>
<li>System Administrator</li>
<li>App Developer</li>
</ul>

<h3>Why Choose BCA?</h3>
<p>
BCA provides strong knowledge of programming and IT skills. 
It is one of the best courses for students who want to build a career in software development and technology industry.
</p>

<a href="courses.php" class="back-btn">⬅ Back</a>

</div>

</body>
</html>