<?php
$conn = mysqli_connect("localhost", "root", "", "studycentre");

/* ADD */
if(isset($_POST['add'])){
    $title=$_POST['title'];
    $subject_id=$_POST['subject_id'];

    $file=$_FILES['file']['name'];
    $tmp=$_FILES['file']['tmp_name'];

    $new=time()."_".$file;

    if(move_uploaded_file($tmp,"uploads/".$new)){
        mysqli_query($conn,"INSERT INTO question_papers(subject_id,title,file)
        VALUES('$subject_id','$title','$new')");
    }
}

/* DELETE */
if(isset($_GET['delete'])){
    $id=$_GET['delete'];

    $res=mysqli_query($conn,"SELECT file FROM question_papers WHERE id='$id'");
    $row=mysqli_fetch_assoc($res);

    unlink("uploads/".$row['file']);

    mysqli_query($conn,"DELETE FROM question_papers WHERE id='$id'");
}

/* EDIT FETCH */
$edit_data = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $edit_query = mysqli_query($conn,"SELECT * FROM question_papers WHERE id='$id'");
    $edit_data = mysqli_fetch_assoc($edit_query);
}

/* UPDATE */
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $title = $_POST['title'];
    $subject_id = $_POST['subject_id'];

    if(!empty($_FILES['file']['name'])){
        $file=$_FILES['file']['name'];
        $tmp=$_FILES['file']['tmp_name'];
        $new=time()."_".$file;

        // delete old file
        $res=mysqli_query($conn,"SELECT file FROM question_papers WHERE id='$id'");
        $old=mysqli_fetch_assoc($res);
        unlink("uploads/".$old['file']);

        move_uploaded_file($tmp,"uploads/".$new);

        mysqli_query($conn,"UPDATE question_papers 
        SET subject_id='$subject_id', title='$title', file='$new'
        WHERE id='$id'");
    }else{
        mysqli_query($conn,"UPDATE question_papers 
        SET subject_id='$subject_id', title='$title'
        WHERE id='$id'");
    }

    header("Location: papers.php");
}

/* FETCH */
$papers=mysqli_query($conn,"SELECT qp.*,s.subject_name 
FROM question_papers qp
JOIN subjects s ON qp.subject_id=s.id");

$subjects=mysqli_query($conn,"SELECT * FROM subjects");
?>

<!DOCTYPE html>
<html>
<head>
<title>Papers</title>

<style>
body{margin:0;display:flex;font-family:Segoe UI;background:linear-gradient(to right,purple,blue);}

.sidebar{width:240px;height:100vh;background:#2f4156;color:white;padding:20px;}
.sidebar h2{text-align:center;margin-bottom:20px;}
.sidebar a{display:block;padding:12px;margin:10px 0;background:#3e5369;color:white;text-decoration:none;border-radius:8px;}

.main{flex:1;padding:20px;}
.header{background:#eee;padding:15px;border-radius:10px;margin-bottom:20px;display:flex;justify-content:space-between;}

form{background:white;padding:15px;border-radius:10px;margin-bottom:20px;}
input,select{padding:8px;margin:5px;}
button{background:green;color:white;border:none;padding:8px 15px;}

.edit-btn{
background:#3498db;
color:white;
padding:5px 10px;
text-decoration:none;
border-radius:5px;
margin-right:5px;
}

table{width:100%;background:white;border-collapse:collapse;}
th{background:#2c3e50;color:white;}
th,td{padding:10px;text-align:center;border:1px solid #ddd;}
</style>

</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
<h2>⚙️ Admin</h2>

<a href="admin_dashboard.php">🏠 Dashboard</a>
<a href="manage_users.php">👥 Manage Users</a>
<a href="courses.php">📚 Courses</a>
<a href="subjects.php">📘 Subjects</a>
<a href="notes.php">📄 Notes</a>
<a href="papers.php">📝 Question Papers</a>
<a href="syllabus.php">📑 Syllabus</a>
<a href="logout.php">🚪 Logout</a>
</div>

<div class="main">

<div class="header">
<h3>📝 Question Papers</h3>
<a href="logout.php">Logout</a>
</div>

<!-- FORM -->
<form method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?php echo $edit_data['id'] ?? ''; ?>">

<select name="subject_id" required>
<option value="">Select Subject</option>
<?php while($s=mysqli_fetch_assoc($subjects)){ ?>
<option value="<?php echo $s['id']; ?>"
<?php if(isset($edit_data) && $edit_data['subject_id']==$s['id']) echo "selected"; ?>>
<?php echo $s['subject_name']; ?>
</option>
<?php } ?>
</select>

<input type="text" name="title" placeholder="Paper Title"
value="<?php echo $edit_data['title'] ?? ''; ?>" required>

<input type="file" name="file">

<?php if($edit_data){ ?>
<button name="update">Update</button>
<?php } else { ?>
<button name="add">Upload</button>
<?php } ?>

</form>

<!-- TABLE -->
<table>
<tr>
<th>ID</th><th>Subject</th><th>Title</th><th>File</th><th>Date</th><th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($papers)){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['subject_name']; ?></td>
<td><?php echo $row['title']; ?></td>
<td><a href="uploads/<?php echo $row['file']; ?>" target="_blank">View</a></td>
<td><?php echo $row['uploaded_at']; ?></td>
<td>
<a href="?edit=<?php echo $row['id']; ?>" class="edit-btn">Edit</a>
<a href="?delete=<?php echo $row['id']; ?>">Delete</a>
</td>
</tr>
<?php } ?>

</table>

</div>
</body>
</html>