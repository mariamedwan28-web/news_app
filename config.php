<?php
// config.php : ملف الاتصال بقاعدة البيانات

session_start(); // لتفعيل الجلسات
// بيانات الاتصال
$host = "localhost";
$user = "root";     // 
$pass = "";         // 
$db   = "news_db";  // 


$conn = new mysqli($host, $user, $pass, $db);


if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}
?>
