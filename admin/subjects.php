<?php
session_start();
include("../db.php");

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit();
}

/* ADD */
if(isset($_POST['add'])){
    $name = $_POST['subject_name'];
    $desc = $_POST['description'];
    $year = $_POST['year'];

    mysqli_query($conn,"INSERT INTO subjects(subject_name,description,year)
    VALUES('$name','$desc','$year')");

    header("Location: subjects.php");
    exit();
}

/* DELETE */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM subjects WHERE id='$id'");
    header("Location: subjects.php");
    exit();

}

/* EDIT FETCH */
$edit_data = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $edit_query = mysqli_query($conn,"SELECT * FROM subjects WHERE id='$id'");
    $edit_data = mysqli_fetch_assoc($edit_query);
}

/* UPDATE */

if(isset($_POST['update'])){

    $id = $_POST['id'];
    $name = $_POST['subject_name'];
    $desc = $_POST['description'];
    $year = $_POST['year'];
    
    mysqli_query($conn,"
    UPDATE subjects
    SET subject_name='$name',
    description='$desc',
    year='$year'
    WHERE id='$id'");
    
    header("Location: subjects.php");
    exit();
    
    }

/* FETCH */
$result = mysqli_query($conn,"SELECT * FROM subjects");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Subjects</title>

<style>

/* SAME CSS (NO CHANGE) */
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

.sidebar a:hover{background:#1abc9c;}

.main{margin-left:240px;padding:20px;}

.topbar{
display:flex;justify-content:space-between;
background:white;padding:15px;border-radius:10px;
}

.form-box{
margin-top:20px;background:white;
padding:15px;border-radius:10px;
}

input{
padding:10px;margin:5px;border-radius:5px;border:1px solid #ccc;
}

button{
padding:10px 15px;background:#2ecc71;
border:none;color:white;border-radius:5px;
}

.edit-btn{
background:#3498db;
color:white;
padding:5px 10px;
border-radius:5px;
text-decoration:none;
margin-right:5px;
}

table{
width:100%;margin-top:20px;
background:white;border-radius:10px;overflow:hidden;
}

th{background:#2c3e50;color:white;padding:10px;}
td{padding:10px;text-align:center;}
tr:nth-child(even){background:#f2f2f2;}

.delete{color:red;text-decoration:none;}

</style>
</head>

<body>

<!-- SIDEBAR -->
<?php include("../includes/admin_sidebar.php"); ?>

<div class="main">

<!-- TOPBAR -->
<div class="topbar">
<h2>📘 Manage Subjects</h2>
<span>Welcome, <?php echo $_SESSION['admin']; ?></span>
</div>

<!-- FORM -->
<form method="POST">

<input type="hidden" name="id"
value="<?php echo $edit_data['id'] ?? ''; ?>">


<input type="text"
name="subject_name"
placeholder="Subject Name"
value="<?php echo $edit_data['subject_name'] ?? ''; ?>"
required>


<input type="text"
name="description"
placeholder="Description"
value="<?php echo $edit_data['description'] ?? ''; ?>"
required>


<select name="year" required>

<option value="">Select Year</option>

<option value="FY">FY</option>

<option value="SY">SY</option>

<option value="TY">TY</option>

</select>


<!-- hidden id for update -->
<input type="hidden" name="id" value="<?php echo $edit_data['id'] ?? ''; ?>">

<input type="text" name="subject_name" placeholder="Subject Name"
value="<?php echo $edit_data['subject_name'] ?? ''; ?>" required>

<input type="text" name="description" placeholder="Description"
value="<?php echo $edit_data['description'] ?? ''; ?>" required>

<?php if($edit_data){ ?>
<button type="submit" name="update">Update Subject</button>
<?php } else { ?>
<button type="submit" name="add">Add Subject</button>
<?php } ?>

</form method="POST">
</div>

<!-- TABLE -->
<table>

<tr>
<th>ID</th>
<th>Subject</th>
<th>Description</th>
<th>Year</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['subject_name']; ?></td>
<td><?php echo $row['description']; ?></td>
<td>
<?php echo $row['year']; ?>
</td>
<td>

<a href="subjects.php?edit=<?php echo $row['id']; ?>" class="edit-btn">Edit</a>

<a href="subjects.php?delete=<?php echo $row['id']; ?>" class="delete">Delete</a>

</td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>