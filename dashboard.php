<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Study Centre Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="dashboard">

    <h1>Welcome, <?php echo htmlspecialchars($user); ?> 🎉</h1>

    <p>You have successfully logged into the <b>Student Study Centre</b>.</p>

    <br>

    <a href="home.php" class="btn btn-home">Go to Home</a>
    <a href="logout.php" class="btn btn-logout">Logout</a>


</div>

</body>
</html>
