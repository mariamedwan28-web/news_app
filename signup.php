<?php
require 'config.php'; // 
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $pass  = $_POST['password'];

 
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "الايميل غير صحيح";
    }

    if (strlen($pass) < 6) {
        $errors[] = "كلمة المرور لازم تكون 6 أحرف على الأقل";
    }

    if (empty($errors)) {
        $hash = password_hash($pass, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (name, email, password) VALUES (?,?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $name, $email, $hash);

        if ($stmt->execute()) {
            echo "تم التسجيل بنجاح  <a href='login.php'>سجلي الدخول</a>";
            exit;
        } else {
            $errors[] = "الايميل مسجل من قبل";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body>
<h2>تسجيل حساب جديد</h2>

<?php foreach($errors as $e) echo "<p style='color:red;'>$e</p>"; ?>

<form method="post">
    الاسم: <input type="text" name="name" required><br><br>
    الايميل: <input type="email" name="email" required><br><br>
    كلمة المرور: <input type="password" name="password" required><br><br>
    <button type="submit">تسجيل</button>
</form>
</body>
</html>
