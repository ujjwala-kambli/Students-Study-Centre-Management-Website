<?php
include("../includes/db.php");

$message = "";   // this line add

if(isset($_POST['register'])){

$name = mysqli_real_escape_string($conn,$_POST['name']);
$email = mysqli_real_escape_string($conn,$_POST['email']);
$phone = $_POST['phone'];

if(strlen($phone) != 10){
    echo "Phone number must be 10 digits";
    exit();
}
$password = $_POST['password'];

$sql = "INSERT INTO admin (name,email,phone,password)
VALUES ('$name','$email','$phone','$password')";

if(mysqli_query($conn,$sql)){
$message = "Admin Registered Successfully!";
}else{
$message = "Error: ".mysqli_error($conn);
}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Register</title>
<link rel="stylesheet" href="admin.css">
</head>

<body>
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
<div class="login-box">

<h2>Admin Register</h2>

<?php if($message!=""){ ?>
<p><?php echo $message; ?></p>
<?php } ?>

<form method="POST">

<input type="text" name="name" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="text" name="phone" placeholder="Phone Number" maxlength="10" pattern="[0-9]{10}" oninput="this.value=this.value.replace(/[^0-9]/g,'')" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="register">Register</button>

</form>

<p class="switch">
Already have an account?
<a href="admin_login.php">Login</a>
</p>

</div>

</body>
</html>