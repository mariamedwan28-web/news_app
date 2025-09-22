<?php
require 'config.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}


$sql = "SELECT * FROM categories ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body>
<h2>قائمة الفئات</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>اسم الفئة</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<br>
<a href="add_category.php"> إضافة فئة جديدة</a><br>
<a href="dashboard.php"> رجوع للوحة التحكم</a>
</body>
</html>
