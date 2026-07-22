<?php
$conn = new mysqli("localhost","root","","studycentre");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

if(isset($_POST['register'])){

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone_number = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Full Name Validation
    if(!preg_match("/^[A-Za-z ]+$/", $full_name)){
        $message = "Full Name should contain only letters and spaces!";
    }
    elseif(strlen(trim($full_name)) < 3){
        $message = "Full Name must be at least 3 characters!";
    }

    // Email Validation
    elseif(!preg_match("/^[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/", $email)){
        $message = "Email must be in small letters!";
    }
    //Duplicate Email
    $check=$conn->query(
        "SELECT id FROM users
        WHERE email='$email'");
        
        if($check->num_rows>0){
        
        $message="Email already exists!";
        
        }

    // Phone Validation
    elseif(!preg_match("/^[0-9]{10}$/", $phone_number)){
        $message = "Phone must be 10 digits!";
    }

    // Password Length Validation
    elseif(strlen($password) != 6){
        $message = "Password must be exactly 6 characters!";
    }

    // Confirm Password Validation
    elseif($password !== $confirm_password){
        $message = "Passwords do not match!";
    }

    else{

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $full_phone = "+91 " . $phone_number;

        // Duplicate Email Check
        $check = $conn->query("SELECT id FROM users WHERE email='$email'");

        if($check->num_rows > 0){
            $message = "Email already exists!";
        }
        else{

            $sql = "INSERT INTO users(full_name,email,phone,password)
                    VALUES('$full_name','$email','$full_phone','$hashed_password')";

            if($conn->query($sql)){
                header("Location: login.php");
                exit();
            }
            else{
                $message = "Error: " . $conn->error;
            }

        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="register.css">

<!-- ✅ ICON LIBRARY -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
.password-box{
    position: relative;
}
.password-box i{
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
}
</style>

</head>

<body>

<div class="container">
<div class="form-box">

<h2>Student Register</h2>

<?php if($message!=""){ ?>
<p class="msg"><?php echo $message; ?></p>
<?php } ?>

<form method="POST">
<input type="text"
       name="full_name"
       id="full_name"
       placeholder="Full Name"
       pattern="[A-Za-z ]+"
       title="Only letters and spaces allowed"
       required>

<small id="nameError" style="color:red;"></small>

<input type="email" name="email" placeholder="Email"
pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}"
title="Only small letters allowed" required>

<!-- PHONE -->
<div style="display:flex; gap:5px;">
    <input type="text" value="+91" readonly style="width:60px; background:#eee;">
    <input type="text" name="phone"id="phone" placeholder="Enter Phone number"
    maxlength="10" pattern="[0-9]{10}" required style="flex:1;">
</div>
<small id="phoneError" style="color:red;"></small>

<!-- ✅ PASSWORD WITH ICON -->
<div class="password-box">
<input type="password"
name="password"
id="password"
placeholder="Password"
minlength="6"
maxlength="6"
required>

<i class="fa-solid fa-eye"
onclick="togglePassword('password', this)"></i>

</div>

<small id="passError" style="color:red;"></small>


<!-- ✅ CONFIRM PASSWORD WITH ICON -->
<div class="password-box"><input type="password"
name="confirm_password"
id="confirm_password"
placeholder="Confirm Password"
minlength="6"
maxlength="6"
required>

<i class="fa-solid fa-eye" onclick="togglePassword('confirm_password', this)"></i>
</div>

<small id="confirmError" style="color:red;"></small>

<button type="submit" name="register">Register</button>

</form>

<p>Already have an account? <a href="login.php">Login</a></p>

</div>
</div>

<!-- ✅ JS -->
<script>
function togglePassword(id, icon){
    const input = document.getElementById(id);
    if(input.type === "password"){
        input.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        input.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}
const nameInput = document.getElementById("full_name");
const passInput = document.getElementById("password");
const confirmInput = document.getElementById("confirm_password");
const passError = document.getElementById("passError");
// Name Validation
nameInput.addEventListener("input",function(){

if(!/^[A-Za-z ]*$/.test(this.value)){

document.getElementById("nameError").innerHTML=
"Only letters and spaces allowed!";

}
else{

document.getElementById("nameError").innerHTML="";

}

});

// PHONE

const phoneInput=document.getElementById("phone");

phoneInput.addEventListener("input",function(){

if(!/^[0-9]*$/.test(this.value)){

document.getElementById("phoneError").innerHTML=
"Only numbers are allowed!";

}
else if(this.value.length<10){
    document.getElementById("phoneError").innerHTML=
"Phone must be 10 digits!";

}
else{

document.getElementById("phoneError").innerHTML="";

}

});

// Password Validation
// PASSWORD VALIDATION

passInput.addEventListener("keyup", function(){

    if(this.value.length != 6){

passError.innerHTML =
"Password must be exactly 6 characters!";

}
else{

passError.innerHTML="";

}

});

// Confirm Password Validation
confirmInput.addEventListener("input", function () {
    if (this.value !== passInput.value) {
        document.getElementById("confirmError").innerHTML =
            "Passwords do not match!";
    } else {
        document.getElementById("confirmError").innerHTML = "";
    }
});
</script>

</body>
</html>