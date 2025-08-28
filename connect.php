<?php
// تعريف ثوابت الاتصال
define("DB_SERVER", "localhost");
define("DB_USER", "root");
define("DB_PASS", "");
define("DB_NAME", "test");

// عمل الاتصال
$conn = new mysqli(DB_SERVER, DB_USER, DB_PASS, DB_NAME);

// فحص الاتصال
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

// تعيين الترميز إلى UTF-8 للدعم العربي
$conn->set_charset("utf8");
?>