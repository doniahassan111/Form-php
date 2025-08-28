<?php
// تشغيل الأخطاء
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "connect.php"; // استدعاء ملف الاتصال

// جلب البيانات من الفورم
$user  = $_POST['username'];
$email = $_POST['email'];
$pass  = $_POST['password'];

// تشفير الباسورد
$hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

// ✅ التحقق إذا الإيميل مسجل قبل كده
$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo "❌ Email already registered! Try another one.";
    echo "<br><a href='signup.php'>Go Back</a>";
    exit;
}

// ✅ إدخال البيانات
$sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $user, $email, $hashed_pass);

if ($stmt->execute()) {
    echo "<h2>✅ Account created successfully!</h2>";
    echo "<p><b>Username:</b> $user</p>";
    echo "<p><b>Email:</b> $email</p>";
    echo "<a href='login.php'>Go to Login</a>";
} else {
    echo "❌ Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
