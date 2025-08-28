<?php
session_start();
include "connect.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // جلب البيانات
    $email = $_POST['email'];
    $pass = $_POST['password'];

    // التحقق من إدخال البيانات
    if(empty($email) || empty($pass)) {
        $error = "❌ يرجى ملء جميع الحقول";
    } 
    // التحقق من صحة البريد الإلكتروني
    else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "❌ صيغة البريد الإلكتروني غير صحيحة";
    } else {
        // التحقق من المستخدم
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        
        if ($stmt === false) {
            $error = "❌ خطأ في إعداد الاستعلام: " . $conn->error;
        } else {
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
                    $_SESSION['last_activity'] = time();
                    
                    // إذا كان هناك عنوان للعودة إليه، انتقل إليه
                    if (isset($_SESSION['redirect_url'])) {
                        $redirect_url = $_SESSION['redirect_url'];
                        unset($_SESSION['redirect_url']);
                        header("Location: " . $redirect_url);
                        exit;
                    } else {
                        header("Location: home.php");
                        exit;
                    }
                } else {
                    $error = "❌ كلمة المرور غير صحيحة";
                }
            } else {
                $error = "❌ البريد الإلكتروني غير موجود في النظام";
            }
            
            $stmt->close();
        }
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>تسجيل الدخول</title>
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
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      padding: 20px;
    }

    .container {
      background: white;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
      width: 100%;
      max-width: 450px;
    }

    .header {
      background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
      padding: 30px;
      text-align: center;
      color: white;
    }

    .header h2 {
      font-size: 28px;
      margin-bottom: 10px;
    }

    .header p {
      font-size: 16px;
      opacity: 0.9;
    }

    .login-form {
      padding: 30px;
    }

    .input-group {
      margin-bottom: 20px;
      position: relative;
    }

    .input-group label {
      display: block;
      margin-bottom: 8px;
      color: #444;
      font-weight: 500;
    }

    .input-group input {
      width: 100%;
      padding: 15px 15px 15px 45px;
      border: 1px solid #ddd;
      border-radius: 10px;
      font-size: 16px;
      transition: all 0.3s;
    }

    .input-group input:focus {
      border-color: #6a11cb;
      box-shadow: 0 0 0 2px rgba(106, 17, 203, 0.2);
      outline: none;
    }

    .input-group i {
      position: absolute;
      left: 15px;
      top: 40px;
      color: #6a11cb;
      font-size: 18px;
    }

    .remember-forgot {
      display: flex;
      justify-content: space-between;
      margin-bottom: 20px;
      font-size: 14px;
    }

    .remember {
      display: flex;
      align-items: center;
      gap: 5px;
    }

    .forgot-password {
      color: #6a11cb;
      text-decoration: none;
    }

    .forgot-password:hover {
      text-decoration: underline;
    }

    .btn {
      background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
      color: white;
      border: none;
      padding: 15px;
      border-radius: 10px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s;
      width: 100%;
    }

    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(106, 17, 203, 0.4);
    }

    .separator {
      display: flex;
      align-items: center;
      text-align: center;
      margin: 25px 0;
      color: #777;
    }

    .separator::before,
    .separator::after {
      content: '';
      flex: 1;
      border-bottom: 1px solid #ddd;
    }

    .separator:not(:empty)::before {
      margin-right: .5em;
    }

    .separator:not(:empty)::after {
      margin-left: .5em;
    }

    .social-login {
      display: flex;
      justify-content: center;
      gap: 15px;
      margin-bottom: 25px;
    }

    .social-btn {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 20px;
      cursor: pointer;
      transition: all 0.3s;
    }

    .facebook {
      background: #3b5998;
    }

    .google {
      background: #dd4b39;
    }

    .twitter {
      background: #1da1f2;
    }

    .social-btn:hover {
      transform: translateY(-3px);
    }

    .signup-link {
      text-align: center;
      margin-top: 20px;
      color: #666;
    }

    .signup-link a {
      color: #6a11cb;
      text-decoration: none;
      font-weight: 600;
    }

    .signup-link a:hover {
      text-decoration: underline;
    }

    .alert {
      padding: 15px;
      border-radius: 10px;
      margin-bottom: 20px;
      text-align: center;
    }

    .alert-error {
      background-color: #ffebee;
      color: #d32f2f;
      border: 1px solid #f44336;
    }

    @media (max-width: 480px) {
      .login-form {
        padding: 20px;
      }
      
      .header {
        padding: 20px;
      }
      
      .remember-forgot {
        flex-direction: column;
        gap: 10px;
      }
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="header">
      <h2>مرحباً بعودتك!</h2>
      <p>يسعدنا رؤيتك مرة أخرى. يرجى تسجيل الدخول للوصول إلى حسابك.</p>
    </div>

    <div class="login-form">
      <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
      <?php endif; ?>
      
      <form method="POST" action="">
        <div class="input-group">
          <label for="email">البريد الإلكتروني</label>
          <i class="fas fa-envelope"></i>
          <input type="email" id="email" name="email" placeholder="أدخل بريدك الإلكتروني" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
        </div>

        <div class="input-group">
          <label for="password">كلمة المرور</label>
          <i class="fas fa-lock"></i>
          <input type="password" id="password" name="password" placeholder="أدخل كلمة المرور" required>
        </div>

        <div class="remember-forgot">
          <div class="remember">
            <input type="checkbox" id="remember" name="remember">
            <label for="remember">تذكرني</label>
          </div>
          <a href="#" class="forgot-password">نسيت كلمة المرور؟</a>
        </div>

        <button type="submit" class="btn">تسجيل الدخول</button>
      </form>

      <div class="separator">أو</div>

      <div class="social-login">
        <div class="social-btn facebook">
          <i class="fab fa-facebook-f"></i>
        </div>
        <div class="social-btn google">
          <i class="fab fa-google"></i>
        </div>
        <div class="social-btn twitter">
          <i class="fab fa-twitter"></i>
        </div>
      </div>

      <div class="signup-link">
        ليس لديك حساب؟ <a href="signup.php">إنشاء حساب جديد</a>
      </div>
    </div>
  </div>
</body>
</html>