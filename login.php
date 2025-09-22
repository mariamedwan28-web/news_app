<?php
require 'config.php'; // 

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $pass  = $_POST['password'];

   
    $sql = "SELECT * FROM users WHERE email=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($pass, $user['password'])) {
      
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        header("Location: dashboard.php");
        exit;
    } else {
        $err = "الايميل أو كلمة المرور غير صحيحة";
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body>
<h2>تسجيل دخول</h2>

<?php if($err) echo "<p style='color:red;'>$err</p>"; ?>

<form method="post">
    الايميل: <input type="email" name="email" required><br><br>
    كلمة المرور: <input type="password" name="password" required><br><br>
    <button type="submit">دخول</button>
</form>
</body>
</html>
