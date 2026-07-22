<?php
session_start();

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user']);
$userName = $isLoggedIn ? $_SESSION['user'] : "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us - Student Study Centre</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- HEADER (Same Navbar) -->
<header>
    <nav>
    <div class="logo">
    <img src="logo1.png" alt="Study Center Logo">
    <span>Study Center</span>
</div>

        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="courses.php">Courses</a></li>
            <li><a href="subjects.php">Subjects</a></li>
            <li><a href="syllabus.php">Syllabus</a></li>
            <li><a href="materials.php">Materials</a></li>
            <li><a href="profile.php">Profile</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>

        <div class="auth-buttons">
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </div>
    </nav>
</header>

<!-- ABOUT HERO SECTION -->
<section class="about-hero">
    <h2>About Student Study Centre</h2>
    <p>Empowering Students for a Brighter Future</p>
</section>

<!-- ABOUT CONTENT -->
<section class="about-content">

    <div class="about-container">

        <div class="about-text">
            <h3>Who We Are</h3>
            <p>
                Student Study Centre is a dedicated platform designed to help
                students achieve academic excellence. We provide structured
                courses, study materials, and expert guidance to ensure every
                learner reaches their full potential.
            </p>

            <h3>Our Mission</h3>
            <p>
                Our mission is to create an accessible and supportive learning
                environment where students can enhance their skills,
                gain knowledge, and succeed in their academic journey.
            </p>

            <h3>Why Choose Us?</h3>
            <ul>
                <li>✔ Experienced Mentors</li>
                <li>✔ Quality Study Materials</li>
                <li>✔ Student-Friendly Environment</li>
                <li>✔ Easy Course Enrollment</li>
            </ul>
        </div>

        <!-- <div class="about-image">
            <img src="images/about.jpg" alt="About Us">
        </div> -->

    </div>

</section>

<!-- FOOTER -->
<footer>
    <p>Contact: info@studycentre.com</p>
    <p>&copy; <?php echo date("Y"); ?> Student Study Centre. All Rights Reserved.</p>
</footer>

</body>
</html>
