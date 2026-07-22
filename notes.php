<?php
include("db.php");

/* SUBJECT CHECK */
if(!isset($_GET['subject_id']) || empty($_GET['subject_id'])){
    die("Subject not selected");
}

$subject_id = $_GET['subject_id'];

/* FETCH NOTES */
$sql = "SELECT * FROM notes WHERE subject_id='$subject_id'";
$result = mysqli_query($conn,$sql);

/* ERROR CHECK */
if(!$result){
    die("Query Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Notes</title>

<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="materials.css">
</head>

<body>

<h2 style="text-align:center;">📘 Notes</h2>

<div class="options">

<?php if(mysqli_num_rows($result) > 0){ ?>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<div class="card">
<h3><?php echo $row['title']; ?></h3>

<!-- ✅ FIXED LINK -->
<a href="admin/uploads/<?php echo rawurlencode($row['file']); ?>" target="_blank">View</a>

<a href="admin/uploads/<?php echo rawurlencode($row['file']); ?>" download>Download</a>
</div>

<?php } ?>

<?php } else { ?>

<p style="text-align:center;">No Notes Available</p>

<?php } ?>

</div>

</body>
</html>