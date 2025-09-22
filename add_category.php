<?php
require 'config.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);

    if ($name == '') {
        $errors[] = "اسم الفئة مطلوب";
    } else {
        $sql = "INSERT INTO categories (name) VALUES (?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $name);

        if ($stmt->execute()) {
            echo " تم إضافة الفئة بنجاح<br>";
            echo "<a href='view_categories.php'>عرض الفئات</a>";
            exit;
        } else {
            $errors[] = "حصل خطأ أثناء الحفظ";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body>
<h2>إضافة فئة جديدة</h2>

<?php foreach($errors as $e) echo "<p style='color:red;'>$e</p>"; ?>

<form method="post">
    اسم الفئة: <input type="text" name="name" required><br><br>
    <button type="submit">إضافة</button>
</form>

<br>
<a href="dashboard.php"> رجوع للوحة التحكم</a>
</body>
</html>
