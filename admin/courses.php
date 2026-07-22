<?php
session_start();
include("../db.php");

/* ✅ ADMIN CHECK */
if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit();
}

/* ✅ ADD COURSE */
if(isset($_POST['add'])){
    $name = $_POST['course_name'];
    $desc = $_POST['description'];

    mysqli_query($conn,"INSERT INTO courses(course_name,description) VALUES('$name','$desc')");
    header("Location: courses.php");
}

/* ✅ DELETE COURSE */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM courses WHERE id='$id'");
    header("Location: courses.php");
}

/* ✅ FETCH COURSES */
$result = mysqli_query($conn,"SELECT * FROM courses");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Courses</title>

<style>

/* RESET */
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Segoe UI;
}

/* BODY */
body{
background: linear-gradient(to right, purple, blue);
}

/* SIDEBAR */
.sidebar{
width:240px;
height:100vh;
background:#2c3e50;
position:fixed;
top:0;
left:0;
padding:20px;
}

.sidebar h2{
color:white;
text-align:center;
margin-bottom:20px;
}

.sidebar a{
display:block;
padding:12px;
margin:10px 0;
background:#34495e;
color:white;
text-decoration:none;
border-radius:6px;
}

/* MAIN */
.main{
margin-left:240px;
padding:20px;
}

/* TOPBAR */
.topbar{
display:flex;
justify-content:space-between;
align-items:center;
background:white;
padding:15px;
border-radius:10px;
margin-bottom:20px;
}

.logout{
background:red;
color:white;
padding:8px 15px;
text-decoration:none;
border-radius:5px;
}

/* TITLE */
h2{
color:white;
margin-bottom:15px;
}

/* FORM */
form{
background:white;
padding:20px;
border-radius:10px;
margin-bottom:20px;
display:flex;
gap:10px;
flex-wrap:wrap;
}

form input{
padding:10px;
border:1px solid #ccc;
border-radius:5px;
width:250px;
}

form button{
padding:10px 15px;
background:#20c997;
border:none;
color:white;
border-radius:5px;
cursor:pointer;
}

/* TABLE */
table{
width:100%;
border-collapse:collapse;
background:white;
border-radius:10px;
overflow:hidden;
}

th{
background:#2c3e50;
color:white;
}

th, td{
padding:12px;
text-align:center;
}

tr:nth-child(even){
background:#f2f2f2;
}

/* DELETE */
.delete{
color:red;
text-decoration:none;
font-weight:bold;
}

.delete:hover{
text-decoration:underline;
}

</style>

</head>

<body>

<!-- ✅ SIDEBAR -->
<?php include("../includes/admin_sidebar.php"); ?>

<div class="main">

<!-- TOPBAR -->
<div class="topbar">
    <h3>📚 Manage Courses</h3>
    <a href="../logout.php" class="logout">Logout</a>
</div>

<h2>Add Course</h2>

<!-- ADD FORM -->
<form method="POST">

<input type="text" name="course_name" placeholder="Course Name" required>

<input type="text" name="description" placeholder="Course Description" required>

<button type="submit" name="add">Add Course</button>

</form>

<h2>All Courses</h2>

<table>

<tr>
<th>ID</th>
<th>Course Name</th>
<th>Description</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['course_name']; ?></td>

<td><?php echo $row['description']; ?></td>

<td>
<a class="delete" 
href="courses.php?delete=<?php echo $row['id']; ?>" 
onclick="return confirm('Delete this course?')">
Delete
</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>