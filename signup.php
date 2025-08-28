<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>إنشاء حساب جديد</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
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
      max-width: 500px;
    }

    .header {
      background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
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

    .signup-form {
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
      border-color: #f5576c;
      box-shadow: 0 0 0 2px rgba(245, 87, 108, 0.2);
      outline: none;
    }

    .input-group i {
      position: absolute;
      left: 15px;
      top: 40px;
      color: #f5576c;
      font-size: 18px;
    }

    .password-requirements {
      background-color: #f9f9f9;
      border-radius: 10px;
      padding: 15px;
      margin-bottom: 20px;
      font-size: 14px;
      color: #555;
    }

    .password-requirements h4 {
      margin-bottom: 10px;
      color: #f5576c;
    }

    .password-requirements ul {
      padding-right: 20px;
    }

    .password-requirements li {
      margin-bottom: 5px;
    }

    .terms {
      display: flex;
      gap: 10px;
      margin-bottom: 20px;
      font-size: 14px;
    }

    .terms a {
      color: #f5576c;
      text-decoration: none;
    }

    .terms a:hover {
      text-decoration: underline;
    }

    .btn {
      background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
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
      box-shadow: 0 5px 15px rgba(245, 87, 108, 0.4);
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

    .social-signup {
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

    .login-link {
      text-align: center;
      margin-top: 20px;
      color: #666;
    }

    .login-link a {
      color: #f5576c;
      text-decoration: none;
      font-weight: 600;
    }

    .login-link a:hover {
      text-decoration: underline;
    }

    .alert {
      padding: 15px;
      border-radius: 10px;
      margin-bottom: 20px;
      display: none;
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

    .password-toggle {
      position: absolute;
      right: 15px;
      top: 40px;
      cursor: pointer;
      color: #777;
    }

    @media (max-width: 480px) {
      .signup-form {
        padding: 20px;
      }
      
      .header {
        padding: 20px;
      }
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="header">
      <h2>انضم إلينا!</h2>
      <p>أنشئ حسابك الجديد واستمتع بجميع الميزات</p>
    </div>

    <div class="signup-form">
      <form action="signup_process.php" method="POST">
        <div class="input-group">
          <label for="username">اسم المستخدم</label>
          <i class="fas fa-user"></i>
          <input type="text" id="username" name="username" placeholder="أدخل اسم المستخدم" required>
        </div>

        <div class="input-group">
          <label for="email">البريد الإلكتروني</label>
          <i class="fas fa-envelope"></i>
          <input type="email" id="email" name="email" placeholder="أدخل بريدك الإلكتروني" required>
        </div>

        <div class="input-group">
          <label for="password">كلمة المرور</label>
          <i class="fas fa-lock"></i>
          <input type="password" id="password" name="password" placeholder="أنشئ كلمة مرور قوية" required>
          <span class="password-toggle" onclick="togglePassword('password')">
            <i class="fas fa-eye"></i>
          </span>
        </div>

        <div class="input-group">
          <label for="confirm-password">تأكيد كلمة المرور</label>
          <i class="fas fa-lock"></i>
          <input type="password" id="confirm-password" name="confirm-password" placeholder="أعد إدخال كلمة المرور" required>
          <span class="password-toggle" onclick="togglePassword('confirm-password')">
            <i class="fas fa-eye"></i>
          </span>
        </div>

        <div class="password-requirements">
          <h4>متطلبات كلمة المرور:</h4>
          <ul>
            <li>8 أحرف على الأقل</li>
            <li>تحتوي على حرف كبير على الأقل (A-Z)</li>
            <li>تحتوي على رقم على الأقل (0-9)</li>
            <li>تحتوي على رمز خاص على الأقل (!@#$%^&*)</li>
          </ul>
        </div>

        <div class="terms">
          <input type="checkbox" id="terms" required>
          <label for="terms">أوافق على <a href="#">الشروط والأحكام</a> و <a href="#">سياسة الخصوصية</a></label>
        </div>

        <button type="submit" class="btn">إنشاء حساب</button>
      </form>

      <div class="separator">أو</div>

      <div class="social-signup">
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

      <div class="login-link">
        لديك حساب بالفعل؟ <a href="login.php">تسجيل الدخول</a>
      </div>
    </div>
  </div>

  <script>
    // كود لإظهار وإخفاء كلمة المرور
    function togglePassword(inputId) {
      const passwordInput = document.getElementById(inputId);
      const eyeIcon = passwordInput.nextElementSibling.querySelector('i');
      
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeIcon.classList.remove('fa-eye');
        eyeIcon.classList.add('fa-eye-slash');
      } else {
        passwordInput.type = 'password';
        eyeIcon.classList.remove('fa-eye-slash');
        eyeIcon.classList.add('fa-eye');
      }
    }

    // كود للتحقق من قوة كلمة المرور
    document.getElementById('password').addEventListener('input', function() {
      const password = this.value;
      const requirements = document.querySelector('.password-requirements');
      
      // التحقق من طول كلمة المرور
      const hasMinLength = password.length >= 8;
      
      // التحقق من وجود حرف كبير
      const hasUpperCase = /[A-Z]/.test(password);
      
      // التحقق من وجود رقم
      const hasNumber = /[0-9]/.test(password);
      
      // التحقق من وجود رمز خاص
      const hasSpecialChar = /[!@#$%^&*]/.test(password);
      
      // تحديث النقاط في القائمة
      const requirementsList = requirements.querySelectorAll('li');
      requirementsList[0].style.color = hasMinLength ? '#2e7d32' : '#d32f2f';
      requirementsList[1].style.color = hasUpperCase ? '#2e7d32' : '#d32f2f';
      requirementsList[2].style.color = hasNumber ? '#2e7d32' : '#d32f2f';
      requirementsList[3].style.color = hasSpecialChar ? '#2e7d32' : '#d32f2f';
    });

    // كود للتحقق من تطابق كلمتي المرور
    document.getElementById('confirm-password').addEventListener('input', function() {
      const password = document.getElementById('password').value;
      const confirmPassword = this.value;
      
      if (confirmPassword && password !== confirmPassword) {
        this.style.borderColor = '#f44336';
      } else {
        this.style.borderColor = '#ddd';
      }
    });

    // كود لجعل رسائل PHP تظهر في الصفحة
    document.addEventListener('DOMContentLoaded', function() {
      <?php
      // محاكاة لرسائل PHP (في الواقع سيتم استبدالها بالكود الحقيقي)
      if (isset($_GET['error'])) {
        $error = $_GET['error'];
        if ($error === 'email_exists') {
          echo "showAlert('البريد الإلكتروني مسجل مسبقاً', 'error');";
        } else if ($error === 'weak_password') {
          echo "showAlert('كلمة المرور ضعيفة، يجب أن تستوفي جميع المتطلبات', 'error');";
        } else if ($error === 'passwords_mismatch') {
          echo "showAlert('كلمتا المرور غير متطابقتين', 'error');";
        }
      }
      
      if (isset($_GET['success'])) {
        echo "showAlert('تم إنشاء الحساب بنجاح! يرجى تسجيل الدخول', 'success');";
      }
      ?>
    });

    function showAlert(message, type) {
      const alertDiv = document.createElement('div');
      alertDiv.className = `alert alert-${type}`;
      alertDiv.textContent = message;
      
      const signupForm = document.querySelector('.signup-form');
      signupForm.insertBefore(alertDiv, signupForm.firstChild);
      
      alertDiv.style.display = 'block';
      
      // إخفاء التنبيه تلقائياً بعد 5 ثوان
      setTimeout(() => {
        alertDiv.style.display = 'none';
      }, 5000);
    }
  </script>
</body>
</html>