<?php
require 'config.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $sql = "UPDATE news SET status='active' WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: deleted_news.php");
        exit;
    } else {
        echo "❌ حصل خطأ أثناء الاسترجاع";
    }
} else {
    echo "❌ لم يتم تحديد الخبر";
}
