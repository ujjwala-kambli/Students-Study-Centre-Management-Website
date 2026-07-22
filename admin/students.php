<?php
session_start();
include("../db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

/* Delete */
if(isset($_GET['delete']))
{
    $id = (int) $_GET['delete'];
    mysqli_query($conn,"DELETE FROM students WHERE id=$id");

    header("Location: students.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Students</title>
<link rel="stylesheet" href="admin.css">
</head>
<body>

<?php include("../includes/admin_sidebar.php"); ?>
<?php include("../includes/admin_header.php"); ?>

<div class="main">

<h1>Students List</h1>

<table border="1" cellpadding="10">

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Action</th>
</tr>

<?php
$result = mysqli_query($conn,"SELECT * FROM students");

while($row = mysqli_fetch_assoc($result)){
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['full_name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td>
<a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete?')">Delete</a>
</td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>