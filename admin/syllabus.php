<?php
session_start();
require_once("config.php");

/* ADD */
if(isset($_POST['add'])){
    $year = $_POST['year'];
    $file_name = $_POST['file_name'];

    mysqli_query($conn,"INSERT INTO syllabus(year,file_name) VALUES('$year','$file_name')");
    header("Location: syllabus.php");
}

/* DELETE */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM syllabus WHERE id='$id'");
    header("Location: syllabus.php");
}

/* EDIT FETCH */
$edit_data = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $edit_query = mysqli_query($conn,"SELECT * FROM syllabus WHERE id='$id'");
    $edit_data = mysqli_fetch_assoc($edit_query);
}

/* UPDATE */
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $year = $_POST['year'];
    $file_name = $_POST['file_name'];

    mysqli_query($conn,"UPDATE syllabus SET year='$year', file_name='$file_name' WHERE id='$id'");
    header("Location: syllabus.php");
}

/* FETCH */
$result = mysqli_query($conn,"SELECT * FROM syllabus");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Syllabus</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    background: linear-gradient(to right, purple, blue);
}

/* SIDEBAR */
.sidebar{
    width:240px;
    height:100vh;
    background:#2c3e50;
    padding:20px;
    position:fixed;
    top:0;
    left:0;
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
    color:white;
    text-decoration:none;
    background:#34495e;
    border-radius:6px;
}

.sidebar a.active{
    background:#1abc9c;
}

/* MAIN */
.main{
    margin-left:260px;
    padding:30px;
}

/* TOPBAR */
.topbar{
    display:flex;
    justify-content:space-between;
    margin-bottom:20px;
    color:white;
}

/* ✅ FIXED LOGOUT BUTTON */
.logout-btn{
    background:#e74c3c;
    padding:8px 12px;
    color:white;
    text-decoration:none;
    border-radius:5px;
}

.logout-btn:hover{
    background:#c0392b;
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
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}

form input{
    padding:10px;
    border:1px solid #ccc;
    border-radius:5px;
}

form button{
    padding:10px 15px;
    background:#20c997;
    border:none;
    color:white;
    border-radius:5px;
    cursor:pointer;
}

/* EDIT BUTTON */
.edit-btn{
    background:#3498db;
    color:white;
    padding:5px 10px;
    border-radius:5px;
    text-decoration:none;
    margin-right:5px;
}

/* TABLE */
table{
    width:100%;
    margin-top:20px;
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
    font-weight:bold;
    text-decoration:none;
}
</style>

</head>

<body>

<!-- SIDEBAR -->
<?php include("../includes/admin_sidebar.php"); ?>

<div class="main">

<!-- ✅ TOPBAR -->
<div class="topbar">
<h2>📄 Manage Syllabus</h2>
<a href="../logout.php" class="logout-btn">Logout</a>
</div>

<!-- FORM -->
<form method="POST">

<input type="hidden" name="id" value="<?php echo $edit_data['id'] ?? ''; ?>">

<input type="text" name="year" placeholder="Enter Year (FY / SY / TY)"
value="<?php echo $edit_data['year'] ?? ''; ?>" required>

<input type="text" name="file_name" placeholder="Enter File Name"
value="<?php echo $edit_data['file_name'] ?? ''; ?>" required>

<?php if($edit_data){ ?>
<button type="submit" name="update">Update</button>
<?php } else { ?>
<button type="submit" name="add">Add</button>
<?php } ?>

</form>

<!-- TABLE -->
<table>

<tr>
<th>ID</th>
<th>Year</th>
<th>File Name</th>
<th>Uploaded At</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['year']; ?></td>
<td><?php echo $row['file_name']; ?></td>
<td><?php echo $row['uploaded_at']; ?></td>

<td>
<a href="syllabus.php?edit=<?php echo $row['id']; ?>" class="edit-btn">Edit</a>

<a class="delete" href="syllabus.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete?')">
Delete
</a>
</td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>