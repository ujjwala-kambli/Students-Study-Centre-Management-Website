<?php
$conn = new mysqli("localhost","root","","studycentre");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$status = "";
$color = "red";

if(isset($_GET['token'])){

$token = $_GET['token'];

$result = $conn->query("SELECT * FROM users WHERE token='$token'");

if($result->num_rows > 0){

$conn->query("UPDATE users SET is_verified=1, token='' WHERE token='$token'");

$status = "🎉 Your account has been verified successfully!";
$color = "green";

}else{
$status = "❌ Invalid or expired verification link!";
}

}else{
$status = "⚠️ No verification token provided!";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Email Verification</title>

<style>
body{
    margin:0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.verify-box{
    background:white;
    padding:40px;
    border-radius:10px;
    text-align:center;
    width:350px;
    box-shadow:0 5px 20px rgba(0,0,0,0.2);
}

.verify-box h2{
    margin-bottom:20px;
}

.verify-msg{
    font-size:16px;
    margin-bottom:20px;
}

.btn{
    display:inline-block;
    padding:10px 20px;
    background:#28a745;
    color:white;
    text-decoration:none;
    border-radius:5px;
}

.btn:hover{
    background:#218838;
}
</style>

</head>

<body>

<div class="verify-box">

<h2>Email Verification</h2>

<p class="verify-msg" style="color: <?php echo $color; ?>;">
<?php echo $status; ?>
</p>

<a href="login.php" class="btn">Go to Login</a>

</div>

</body>
</html>