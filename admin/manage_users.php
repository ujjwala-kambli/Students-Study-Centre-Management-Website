<?php
session_start();
include("../db.php");

/* ✅ ADMIN CHECK */
if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit();
}

/* ✅ DELETE USER */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM users WHERE id='$id'");
    header("Location: manage_users.php");
}

/* ✅ FETCH USERS */
$result = mysqli_query($conn,"SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Users</title>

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
color:#fff;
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

<!-- MAIN -->
<div class="main">

<!-- TOPBAR -->
<div class="topbar">
    <h3>👥 Manage Users</h3>
    <a href="../logout.php" class="logout">Logout</a>
</div>

<h2>All Users</h2>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Role</th>
<th>Created</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['full_name']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['phone']; ?></td>

<td><?php echo $row['role']; ?></td>

<td><?php echo $row['created_at']; ?></td>

<td>
<a class="delete" 
href="manage_users.php?delete=<?php echo $row['id']; ?>" 
onclick="return confirm('Delete this user?')">
Delete
</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>