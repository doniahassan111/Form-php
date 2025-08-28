<?php

session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include "connect.php";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_user'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO users (username, email, password) VALUES ('$name', '$email', '$password')";
    
    if ($conn->query($sql) === TRUE) {
        $success = "تم إضافة المستخدم بنجاح";
    } else {
        $error = "خطأ في إضافة المستخدم: " . $conn->error;
    }
}

// معالجة طلبات التعديل
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_user'])) {
    $id = $conn->real_escape_string($_POST['user_id']);
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    
    $sql = "UPDATE users SET username='$name', email='$email' WHERE id=$id";
    
    if ($conn->query($sql) === TRUE) {
        $success = "تم تعديل المستخدم بنجاح";
    } else {
        $error = "خطأ في تعديل المستخدم: " . $conn->error;
    }
}

// معالجة طلبات الحذف
if (isset($_GET['delete_id'])) {
    $id = $conn->real_escape_string($_GET['delete_id']);
    
    $sql = "DELETE FROM users WHERE id=$id";
    
    if ($conn->query($sql) === TRUE) {
        $success = "تم حذف المستخدم بنجاح";
    } else {
        $error = "خطأ في حذف المستخدم: " . $conn->error;
    }
}

// جلب بيانات المستخدمين من قاعدة البيانات
$sql = "SELECT id, username, email FROM users";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>إدارة المستخدمين</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
      padding: 20px;
      min-height: 100vh;
    }

    .container {
      max-width: 1000px;
      margin: 0 auto;
    }

    header {
      background: white;
      border-radius: 15px;
      padding: 20px;
      margin-bottom: 20px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .welcome {
      color: #333;
    }

    .welcome h1 {
      margin-bottom: 5px;
    }

    .logout {
      background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
      color: white;
      padding: 10px 20px;
      border-radius: 10px;
      text-decoration: none;
      font-weight: bold;
      transition: all 0.3s;
    }

    .logout:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(255, 107, 107, 0.4);
    }

    .main-content {
      background: white;
      border-radius: 15px;
      padding: 20px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .main-content h2 {
      margin-bottom: 20px;
      color: #333;
      text-align: center;
    }

    .data-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 20px;
    }

    .data-table th, .data-table td {
      padding: 12px 15px;
      text-align: right;
      border-bottom: 1px solid #ddd;
    }

    .data-table th {
      background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
      color: white;
    }

    .data-table tr:hover {
      background-color: #f5f5f5;
    }

    .action-btn {
      padding: 6px 12px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      transition: all 0.3s;
      margin-left: 5px;
      text-decoration: none;
      display: inline-block;
      color: white;
      font-size: 14px;
    }

    .edit-btn {
      background: #4cd137;
    }

    .delete-btn {
      background: #e84118;
    }

    .action-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
    }

    .add-form {
      background: #f9f9f9;
      padding: 20px;
      border-radius: 10px;
      margin-top: 20px;
    }

    .add-form h3 {
      margin-bottom: 15px;
      color: #333;
    }

    .form-group {
      margin-bottom: 15px;
    }

    .form-group label {
      display: block;
      margin-bottom: 5px;
      color: #555;
    }

    .form-group input {
      width: 100%;
      padding: 10px;
      border: 1px solid #ddd;
      border-radius: 5px;
    }

    .submit-btn {
      background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      cursor: pointer;
      transition: all 0.3s;
    }

    .submit-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(106, 17, 203, 0.4);
    }

    .alert {
      padding: 15px;
      border-radius: 10px;
      margin-bottom: 20px;
    }

    .alert-success {
      background-color: #e8f5e9;
      color: #2e7d32;
      border: 1px solid #4caf50;
    }

    .alert-error {
      background-color: #ffebee;
      color: #d32f2f;
      border: 1px solid #f44336;
    }

    .modal {
      display: none;
      position: fixed;
      z-index: 1000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.5);
    }

    .modal-content {
      background-color: white;
      margin: 10% auto;
      padding: 20px;
      border-radius: 10px;
      width: 50%;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }

    .close {
      color: #aaa;
      float: left;
      font-size: 28px;
      font-weight: bold;
      cursor: pointer;
    }

    .close:hover {
      color: black;
    }

    @media (max-width: 768px) {
      header {
        flex-direction: column;
        text-align: center;
        gap: 15px;
      }
      
      .data-table {
        display: block;
        overflow-x: auto;
      }
      
      .modal-content {
        width: 90%;
      }
    }
  </style>
</head>
<body>

  <div class="container">
    <header>
      <div class="welcome">
        <h1>مرحباً، <?php echo $_SESSION['username']; ?>! 🎉</h1>
        <p>لوحة تحكم إدارة المستخدمين</p>
      </div>
      <a href="logout.php" class="logout">تسجيل الخروج</a>
    </header>

    <div class="main-content">
      <h2>إدارة المستخدمين</h2>
      
      <?php if (isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
      <?php endif; ?>
      
      <?php if (isset($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
      <?php endif; ?>
      
      <table class="data-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>الاسم</th>
            <th>البريد الإلكتروني</th>
            <th>الإجراءات</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
              echo "<tr>
                      <td>{$row['id']}</td>
                      <td>{$row['username']}</td>
                      <td>{$row['email']}</td>
                      <td>
                        <a href='#' class='action-btn edit-btn' onclick='openEditModal({$row['id']}, \"{$row['username']}\", \"{$row['email']}\")'>تعديل</a>
                        <a href='users.php?delete_id={$row['id']}' class='action-btn delete-btn' onclick='return confirm(\"هل أنت متأكد من أنك تريد حذف هذا المستخدم؟\")'>حذف</a>
                      </td>
                    </tr>";
            }
          } else {
            echo "<tr><td colspan='4' style='text-align: center;'>لا توجد مستخدمين</td></tr>";
          }
          ?>
        </tbody>
      </table>

      <div class="add-form">
        <h3>إضافة مستخدم جديد</h3>
        <form method="POST" action="">
          <input type="hidden" name="add_user" value="1">
          <div class="form-group">
            <label for="name">الاسم</label>
            <input type="text" id="name" name="name" required>
          </div>
          <div class="form-group">
            <label for="email">البريد الإلكتروني</label>
            <input type="email" id="email" name="email" required>
          </div>
          <div class="form-group">
            <label for="password">كلمة المرور</label>
            <input type="password" id="password" name="password" required>
          </div>
          <button type="submit" class="submit-btn">إضافة مستخدم</button>
        </form>
      </div>
    </div>
  </div>

  <!-- نموذج التعديل -->
  <div id="editModal" class="modal">
    <div class="modal-content">
      <span class="close">&times;</span>
      <h2>تعديل المستخدم</h2>
      <form method="POST" action="">
        <input type="hidden" name="edit_user" value="1">
        <input type="hidden" id="edit_user_id" name="user_id">
        <div class="form-group">
          <label for="edit_name">الاسم</label>
          <input type="text" id="edit_name" name="name" required>
        </div>
        <div class="form-group">
          <label for="edit_email">البريد الإلكتروني</label>
          <input type="email" id="edit_email" name="email" required>
        </div>
        <button type="submit" class="submit-btn">حفظ التعديلات</button>
      </form>
    </div>
  </div>

  <script>
    // فتح نافذة التعديل
    function openEditModal(id, name, email) {
      document.getElementById('edit_user_id').value = id;
      document.getElementById('edit_name').value = name;
      document.getElementById('edit_email').value = email;
      document.getElementById('editModal').style.display = 'block';
    }

    // إغلاق نافذة التعديل
    document.querySelector('.close').addEventListener('click', function() {
      document.getElementById('editModal').style.display = 'none';
    });

    // إغلاق النافذة عند النقر خارجها
    window.addEventListener('click', function(event) {
      if (event.target == document.getElementById('editModal')) {
        document.getElementById('editModal').style.display = 'none';
      }
    });
  </script>
</body>
</html>

<?php
// إغلاق الاتصال بقاعدة البيانات
$conn->close();
?>