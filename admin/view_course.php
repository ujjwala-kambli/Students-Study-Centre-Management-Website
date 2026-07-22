<?php
session_start();
include("db.php");

$sql = "SELECT * FROM courses";
$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>View Courses</title>
<link rel="stylesheet" href="admin.css">
</head>
<body>
<?php include("../includes/admin_sidebar.php"); ?>
<?php include("../includes/admin_header.php"); ?>

<table>
<tr>
<th>ID</th>
<th>Course</th>
<th>Description</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['course_name']; ?></td>
<td><?php echo $row['description']; ?></td>
<td>
<a href="delete_course.php?id=<?php echo $row['id']; ?>">Delete</a>
</td>
</tr>

<?php } ?>

</table>

</body>
</html>