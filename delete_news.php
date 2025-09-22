<?php
require 'config.php';

// إذا المستخدم مش داخل، يرجعه لصفحة الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// تأكد إن في id جاي من الرابط
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // نغير الحالة إلى deleted بدل ما نحذف
    $sql = "UPDATE news SET status='deleted' WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: view_news.php");
        exit;
    } else {
        echo "❌ حصل خطأ أثناء الحذف";
    }
} else {
    echo "❌ لم يتم تحديد الخبر";
}
