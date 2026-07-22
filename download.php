<?php
session_start();

// ✅ CORRECT LOGIN CHECK
if(!isset($_SESSION['user'])){   // 🔥 CHANGE HERE
    header("Location: login.php");
    exit();
}

if(isset($_GET['file'])){

    $file = basename($_GET['file']); // security
    $path = "syllabus/" . $file;

    if(file_exists($path)){

        // ✅ DOWNLOAD HEADERS
        header('Content-Description: File Transfer');
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="'.$file.'"');
        header('Content-Length: ' . filesize($path));

        readfile($path);
        exit();

    } else {
        echo "File not found!";
    }
}
?>