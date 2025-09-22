<?php
require 'config.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// نتأكد إن فيه id جاي من الرابط
if (!isset($_GET['id'])) {
    echo "❌ لم يتم تحديد الخبر";
    exit;
}

$id = intval($_GET['id']);


$sql = "SELECT * FROM news WHERE id=? AND status='active'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$news = $result->fetch_assoc();

if (!$news) {
    echo "❌ الخبر غير موجود أو محذوف";
    exit;
}

// جلب الفئات لعرضها بالقائمة
$cats = $conn->query("SELECT * FROM categories");

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title   = trim($_POST['title']);
    $cat_id  = $_POST['category_id'];
    $details = trim($_POST['details']);
    $image_path = $news['image']; 
    // إذا المستخدم رفع صورة جديدة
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
            $errors[] = "فشل رفع الصورة الجديدة";
        }
    }

    if (empty($errors)) {
        $sql = "UPDATE news SET title=?, category_id=?, details=?, image=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sissi", $title, $cat_id, $details, $image_path, $id);

        if ($stmt->execute()) {
            header("Location: view_news.php");
            exit;
        } else {
            $errors[] = "خطأ أثناء التعديل";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body>
<h2>تعديل الخبر</h2>

<?php foreach($errors as $e) echo "<p style='color:red;'>$e</p>"; ?>

<form method="post" enctype="multipart/form-data">
    العنوان: <input type="text" name="title" value="<?= htmlspecialchars($news['title']) ?>" required><br><br>
    
    الفئة: 
    <select name="category_id" required>
        <?php while($c = $cats->fetch_assoc()): ?>
            <option value="<?= $c['id'] ?>" <?= $c['id']==$news['category_id']?'selected':'' ?>>
                <?= htmlspecialchars($c['name']) ?>
            </option>
        <?php endwhile; ?>
    </select><br><br>
    
    التفاصيل:<br>
    <textarea name="details" rows="5" cols="40" required><?= htmlspecialchars($news['details']) ?></textarea><br><br>
    
    الصورة الحالية: 
    <?php if ($news['image']): ?>
        <img src="<?= $news['image'] ?>" width="100"><br>
    <?php else: ?>
        لا يوجد صورة<br>
    <?php endif; ?>
    
    صورة جديدة (اختياري): <input type="file" name="image" accept="image/*"><br><br>
    
    <button type="submit"> حفظ التعديلات</button>
</form>

<br>
<a href="view_news.php"> رجوع لعرض الأخبار</a>
</body>
</html>
