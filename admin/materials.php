<?php
session_start();
include("../db.php");

/* Admin Login Check */

if(!isset($_SESSION['admin_id'])){
header("Location: admin_login.php");
exit();
}

/* Upload Material */

if(isset($_POST['upload']))
{

$title = $_POST['title'];

$file_name = $_FILES['file']['name'];
$tmp_name = $_FILES['file']['tmp_name'];

$folder = "uploads/".$file_name;

move_uploaded_file($tmp_name,$folder);

$sql = "INSERT INTO materials(title,file) VALUES('$title','$file_name')";
mysqli_query($conn,$sql);

header("Location: materials.php");
}

/* Delete Material */

if(isset($_GET['delete']))
{

$id = $_GET['delete'];

$get = mysqli_query($conn,"SELECT * FROM materials WHERE id=$id");
$row = mysqli_fetch_assoc($get);

unlink("uploads/".$row['file']);

mysqli_query($conn,"DELETE FROM materials WHERE id=$id");

header("Location: materials.php");
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Materials</title>
<link rel="stylesheet" href="admin.css">

</head>

<body class="dashboard-body">

<div class="container">

<!-- Sidebar -->

<div class="sidebar">
<h2>Admin Panel</h2>
<ul>
<li><a href="#">Dashboard</a></li>
<li><a href="#">Courses</a></li>
<li><a href="#">Students</a></li>
<li><a href="#">Materials</a></li>
<li><a href="#">Syllabus</a></li>
<li><a href="#">Logout</a></li>
</ul>
</div>

<!-- Main Content -->

<div class="main">

<h1>Upload Study Material</h1>

<form method="POST" enctype="multipart/form-data" class="course-form">

<input type="text" name="title" placeholder="Material Title" required>

<input type="file" name="file" required>

<button type="submit" name="upload">Upload Material</button>

</form>

<h2>Uploaded Materials</h2>

<table>

<tr>

<th>ID</th>
<th>Title</th>
<th>File</th>
<th>Action</th>

</tr>

<?php

$result = mysqli_query($conn,"SELECT * FROM materials");

while($row = mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['title']; ?></td>

<td>

<a href="uploads/<?php echo $row['file']; ?>" target="_blank">
View File
</a>

</td>

<td>

<a href="materials.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this file?')">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>

</html>