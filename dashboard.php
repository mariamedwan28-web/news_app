<?php
require 'config.php';

// إذا المستخدم مش مسجل دخول يرجعه لصفحة login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body>
<h2>أهلاً <?= htmlspecialchars($_SESSION['user_name']) ?> </h2>
<p>أنت الآن داخل النظام</p>

<ul>
    <li><a href="add_category.php">إضافة فئة</a></li>
    <li><a href="view_categories.php">عرض الفئات</a></li>
    <li><a href="add_news.php">إضافة خبر</a></li>
    <li><a href="view_news.php">عرض الأخبار</a></li>
    <li><a href="deleted_news.php">عرض الأخبار المحذوفة</a></li>
    <li><a href="logout.php">تسجيل خروج</a></li>
</ul>
</body>
</html>
