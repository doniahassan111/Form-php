<?php
session_start();
include "connect.php";

// جلب البيانات
$email = $_POST['email'];
$pass  = $_POST['password'];

// التحقق من إدخال البيانات
if(empty($email) || empty($pass)) {
    echo "❌ يرجى ملء جميع الحقول";
    exit;
}

// التحقق من صحة البريد الإلكتروني
if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "❌ صيغة البريد الإلكتروني غير صحيحة";
    exit;
}

// التحقق من المستخدم
$sql = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);

if ($stmt === false) {
    echo "❌ خطأ في إعداد الاستعلام: " . $conn->error;
    exit;
}

$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();

    // التحقق من كلمة المرور
    if (password_verify($pass, $row['password'])) {
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['email'] = $row['email'];
        
        echo "success";
        exit;
    } else {
        echo "❌ كلمة المرور غير صحيحة";
    }
} else {
    echo "❌ البريد الإلكتروني غير موجود في النظام";
}

$stmt->close();
$conn->close();
?>