<?php
session_start();

// مسح كل بيانات السيشن
session_unset();
session_destroy();

// رجوع لصفحة تسجيل الدخول
header("Location: login.php");
exit;
