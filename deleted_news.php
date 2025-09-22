<?php
require 'config.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}


$sql = "SELECT news.*, categories.name AS category_name 
        FROM news 
        JOIN categories ON news.category_id = categories.id 
        WHERE status='deleted'
        ORDER BY news.id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body>
<h2>الأخبار المحذوفة</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>العنوان</th>
        <th>الفئة</th>
        <th>التفاصيل</th>
        <th>الصورة</th>
        <th>الإجراءات</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['title']) ?></td>
        <td><?= htmlspecialchars($row['category_name']) ?></td>
        <td><?= nl2br(htmlspecialchars($row['details'])) ?></td>
        <td>
            <?php if ($row['image']): ?>
                <img src="<?= $row['image'] ?>" width="100">
            <?php else: ?>
                لا يوجد صورة
            <?php endif; ?>
        </td>
        <td>
            <a href="restore_news.php?id=<?= $row['id'] ?>"> استرجاع</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<br>
<a href="dashboard.php"> رجوع للوحة التحكم</a>
</body>
</html>
