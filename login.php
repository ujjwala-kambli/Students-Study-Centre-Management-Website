<?php
// 🔥 ERROR SHOW (white screen fix)
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("db.php");

$error = "";

if(isset($_POST['login']))
{
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role = $_POST['role'];

    // 🔴 ADMIN LOGIN
    if($role == "admin")
    {
        $sql = "SELECT * FROM admin WHERE email='$email'";
        $result = mysqli_query($conn, $sql);

        if($result && mysqli_num_rows($result) == 1)
        {
            $row = mysqli_fetch_assoc($result);

            // plain password match
            if($password == $row['password'])
            {
                $_SESSION['admin'] = $email;
                header("Location: http://localhost/Sakshi%20k/admin/admin_dashboard.php");
                exit();
            }
            else
            {
                $error = "Invalid Admin Password!";
            }
        }
        else
        {
            $error = "Admin not found!";
        }
    }

    // 🔵 USER LOGIN (hashed password)
    else if($role == "user")
    {
        $sql = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $sql);

        if($result && mysqli_num_rows($result) == 1)
        {
            $row = mysqli_fetch_assoc($result);

            if(password_verify($password, $row['password']))
            {
                $_SESSION['user'] = $email;
                header("Location: index.php");
                exit();
            }
            else
            {
                $error = "Invalid User Password!";
            }
        }
        else
        {
            $error = "User not found!";
        }
    }
    else
    {
        $error = "Please select role!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>
body{
    font-family: Arial;
    background: linear-gradient(to right, purple, blue);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.login-box{
    background:#fff;
    padding:30px;
    border-radius:10px;
    width:300px;
    text-align:center;
}

input, select{
    width:100%;
    padding:10px;
    margin:10px 0;
}

button{
    width:100%;
    padding:10px;
    background:#20c997;
    border:none;
    color:white;
    font-weight:bold;
    cursor:pointer;
}

.error{
    color:red;
    margin-bottom:10px;
}
</style>
</head>

<body>

<div class="login-box">
    <h2>Login</h2>

    <?php if($error != "") { ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST">
        <select name="role" required>
            <option value="">Select Role</option>
            <option value="user">student</option>
            <option value="admin">Admin</option>
        </select>

        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Enter Password" required>

        <button type="submit" name="login">Login</button>
    </form>
    <p style="text-align:center; margin-top:15px; font-size:15px;">
    Don't have an account?
    <a href="register.php" style="color:blue; font-weight:bold; text-decoration:none;">
        Register First
    </a>
</p>
</div>

</body>
</html>