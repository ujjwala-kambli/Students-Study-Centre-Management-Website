<?php
session_start();
include "db.php";

$msg="";

if(isset($_POST['send']))
{
    $name=$_POST['name'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    $message=$_POST['message'];

    // VALIDATION
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $msg="Invalid Email!";
    }
    else if(!preg_match("/^[0-9]{10}$/", $phone)){
        $msg="Phone must be 10 digits!";
    }
    else{
        $sql="INSERT INTO contact_messages(name,email,phone,message)
              VALUES('$name','$email','$phone','$message')";

        if(mysqli_query($conn,$sql)){
            $msg="Message sent successfully!";
        }
        else{
            $msg="Error sending message.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Contact Us</title>

<link rel="stylesheet" href="style.css">

<style>

/* SAME BG */
body{
    font-family:'Segoe UI', sans-serif;
    background: linear-gradient(to right, purple, blue);
    margin:0;
}

/* FORM CENTER */
.contact-section{
    display:flex;
    justify-content:center;
    align-items:flex-start;
    gap:40px;
    padding:50px 20px;
    flex-wrap:wrap;
}

/* BOX */
.contact-container{
    background:#fff;
    padding:30px;
    border-radius:15px;
    width:350px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

/* FORM */
.contact-form{
    display:flex;
    flex-direction:column;
}

.contact-form input,
.contact-form textarea{
    padding:10px;
    margin:8px 0;
}

/* BUTTON */
.contact-form button{
    padding:10px;
    background:#20c997;
    border:none;
    color:white;
    cursor:pointer;
}

/* MSG */
.msg{
    text-align:center;
    color:red;
}
/* INFORMATION BOX */
.info-box{
    width:360px;
    background:#fff;
    padding:30px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

.info-box h2{
    color:#4b0082;
    margin-bottom:8px;
}

.info-box p{
    color:#555;
    line-height:1.7;
}

.info-item{
    display:flex;
    margin:18px 0;
}

.info-icon{
    font-size:25px;
    margin-right:15px;
}

.info-item h4{
    margin:0;
    color:#4b0082;
}

.info-item p{
    margin:4px 0 0;
}

.trust{
    margin-top:20px;
    padding-top:15px;
    border-top:1px solid #ddd;
}

.trust ul{
    padding-left:18px;
}

.trust li{
    margin:8px 0;
}

</style>
</head>

<body>

<!-- ✅ NAVBAR SAME AS INDEX -->
<header>
<nav>

<div class="logo">
<img src="logo1.png">
<span>Study Center</span>
</div>

<ul>
<li><a href="index.php">Home</a></li>
<li><a href="courses.php">Courses</a></li>
<li><a href="subjects.php">Subjects</a></li>
<li><a href="syllabus.php">Syllabus</a></li>
<li><a href="materials.php">Materials</a></li>

<?php if(isset($_SESSION['user_id'])) { ?>
<li><a href="profile.php">Profile</a></li>
<?php } ?>

<li><a href="contact.php">Contact</a></li>
</ul>

<div class="auth-buttons">

<?php if(isset($_SESSION['user_id'])) { ?>
<a href="logout.php">Logout</a>
<?php } else { ?>
<a href="login.php">Login</a>
<a href="register.php">Register</a>
<?php } ?>

</div>

</nav>
</header>
<a href="index.php" class="back-btn">← Back</a>

<!-- CONTACT FORM -->
<section class="contact-section">
<div class="info-box">

<h2>🎓 Student Study Centre</h2>

<p>
Welcome to the Student Study Centre Management System.
We provide quality study materials, notes, question papers,
and syllabus in one secure platform.
</p>

<div class="info-item">
<div class="info-icon">📍</div>

<div>
<h4>Address</h4>
<p>Maharashtra, India</p>
</div>

</div>

<div class="info-item">

<div class="info-icon">📧</div>

<div>
<h4>Email</h4>
<p>support@studycentre.com</p>
</div>

</div>

<div class="info-item">

<div class="info-icon">📞</div>

<div>
<h4>Phone</h4>
<p>+91 xxxxxx2488</p>
</div>

</div>

<div class="info-item">

<div class="info-icon">🕒</div>

<div>
<h4>Working Hours</h4>
<p>Monday - Saturday<br>
09:00 AM - 06:00 PM</p>
</div>

</div>

<div class="trust">

<h3>Why Students Trust Us?</h3>

<ul>

<li>✔ Verified Study Materials</li>

<li>✔ Subject-wise Notes</li>


<li>✔ Latest University Syllabus</li>

<li>✔ Secure Student Portal</li>

<li>✔ Fast & Easy Access</li>

</ul>

</div>

</div>

<div class="contact-container">

<h2>Contact Us</h2>

<?php if($msg!=""){ ?>
<div class="msg"><?php echo $msg; ?></div>
<?php } ?>

<form method="POST" class="contact-form">

<label>Name</label>
<input type="text" name="name" required>

<label>Email</label>
<input type="email" name="email" required>

<label>Phone</label>
<input type="text" name="phone" maxlength="10" required>

<label>Message</label>
<textarea name="message" rows="4" required></textarea>

<button type="submit" name="send">Send Message</button>

</form>

</div>

</section>

</body>
</html>