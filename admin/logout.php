<?php
session_start();

session_unset();
session_destroy();

header("Location: http://localhost/Sakshi%20k/login.php");
exit();