<?php
require 'config.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}


$sql = "SELECT * FROM categories";
$cats = $conn->query($sql);

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title   = trim($_POST['title']);
    $cat_id  = $_POST['category_id'];
    $details = trim($_POST['details']);
    $user_id = $_SESSION['user_id'];

  
    $image_path = null;
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $imageName = uniqid() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $imageName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $image_path = $targetFile;
        } else {
            $errors[] = "فشل رفع الصورة";
        }
    }

    if (empty($errors)) {
        $sql = "INSERT INTO news (title, category_id, details, image, user_id) VALUES (?,?,?,?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sissi", $title, $cat_id, $details, $image_path, $user_id);

        if ($stmt->execute()) {
            echo " تم إضافة الخبر بنجاح<br>";
            echo "<a href='view_news.php'>عرض الأخبار</a>";
            exit;
        } else {
            $errors[] = "خطأ أثناء الحفظ";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body>
<h2>إضافة خبر جديد</h2>

<?php foreach($errors as $e) echo "<p style='color:red;'>$e</p>"; ?>

<form method="post" enctype="multipart/form-data">
    العنوان: <input type="text" name="title" required><br><br>
    
    الفئة: 
    <select name="category_id" required>
        <option value="">-- اختر فئة --</option>
        <?php while($c = $cats->fetch_assoc()): ?>
            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
        <?php endwhile; ?>
    </select><br><br>
    
    التفاصيل:<br>
    <textarea name="details" rows="5" cols="40" required></textarea><br><br>
    
    صورة: <input type="file" name="image" accept="image/*"><br><br>
    
    <button type="submit">إضافة</button>
</form>

<br>
<a href="dashboard.php">رجوع للوحة التحكم</a>
</body>
</html>
