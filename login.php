<?php 
require_once '../inc/config.php';
require_once '../inc/db.php';
require_once '../inc/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'البريد الإلكتروني وكلمة المرور مطلوبان';
    } else {
        $stmt = $pdo->prepare("SELECT id, name, password, role FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_type'] = $user['role'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['logged_in'] = true;
            
            // تحميل بيانات إضافية للحرفي إذا كان حرفي
            if ($user['role'] === 'artisan') {
                $stmt = $pdo->prepare("SELECT * FROM new_artisans WHERE user_id = ?");
                $stmt->execute([$user['id']]);
                $_SESSION['artisan_data'] = $stmt->fetch();
            }
            
            // التوجيه الصحيح حسب نوع المستخدم
            if ($user['role'] === 'shopper') {
                header('Location: ' . SITE_URL . '/public/index.php');
            } elseif ($user['role'] === 'artisan') {
                header('Location: ' . SITE_URL . '/admin/dashboard.php');
            } else {
                header('Location: ' . SITE_URL . '/admin/dashboard.php');
            }
            exit;
        } else {
            $error = 'البريد الإلكتروني أو كلمة المرور غير صحيحة';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - منصتنا</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background-color: #f8f9fa;
            color: #333;
        }
        .container {
            display: flex;
            min-height: 100vh;
        }
        .marketing-section {
            flex: 1;
            background: linear-gradient(135deg, #6a1b9a 0%, #9c27b0 100%);
            color: white;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .marketing-item {
            margin-bottom: 40px;
            max-width: 500px;
        }
        .marketing-item h2 {
            font-size: 24px;
            margin-bottom: 15px;
            position: relative;
            padding-bottom: 10px;
        }
        .marketing-item h2:after {
            content: '';
            position: absolute;
            bottom: 0;
            right: 0;
            width: 50px;
            height: 3px;
            background-color: #fff;
        }
        .marketing-item p {
            font-size: 16px;
            line-height: 1.6;
        }
        .highlight-box {
            background-color: rgba(255,255,255,0.1);
            padding: 20px;
            border-radius: 8px;
            margin-top: 10px;
        }
        .highlight-box strong {
            display: block;
            font-size: 18px;
            margin-bottom: 5px;
        }
        .login-section {
            width: 400px;
            background-color: white;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            box-shadow: -5px 0 15px rgba(0,0,0,0.1);
        }
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-header h1 {
            color: #6a1b9a;
            font-size: 28px;
            margin-bottom: 10px;
        }
        .login-header p {
            color: #666;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #555;
        }
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
        }
        .form-group input:focus {
            border-color: #9c27b0;
            outline: none;
        }
        .login-button {
            width: 100%;
            padding: 12px;
            background-color: #6a1b9a;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .login-button:hover {
            background-color: #9c27b0;
        }
        .login-links {
            display: flex;
            justify-content: space-between;
            margin: 20px 0;
        }
        .login-links a {
            color: #6a1b9a;
            text-decoration: none;
            font-size: 14px;
        }
        .login-links a:hover {
            text-decoration: underline;
        }
        .create-account {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        .create-account p {
            color: #666;
            margin-bottom: 10px;
        }
        .create-account a {
            display: inline-block;
            padding: 10px 20px;
            background-color: #f3e5f5;
            color: #6a1b9a;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s;
        }
        .create-account a:hover {
            background-color: #e1bee7;
        }
        .error-message {
            color: #e53935;
            text-align: center;
            margin-bottom: 15px;
            padding: 10px;
            background-color: #ffebee;
            border-radius: 5px;
            border: 1px solid #ef9a9a;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="container">
        <!-- القسم التسويقي البنفسجي -->
        <div class="marketing-section">
            <div class="marketing-item">
                <h2>إحصائيات متقدمة</h2>
                <p>احصل على تحليلات وأرقام مبيعات لمساعدتك في تطوير أعمالك.</p>
            </div>
            
            <div class="marketing-item">
                <h2>دورات تدريبية</h2>
                <p>احصل على فرص تدريبية لتطوير مهاراتك في الحرف والصناعات.</p>
                <div class="highlight-box">
                    <strong>الدورات</strong>
                    <span>المحتوى التدريبي المميز</span>
                </div>
            </div>
                <p>احصل على تحليلات وأرقام مبيعات لمساعدتك في تطوير أعمالك.</p>
        
        </div>
        
        <!-- قسم تسجيل الدخول -->
        <div class="login-section">
            <div class="login-header">
                <h1>تسجيل الدخول</h1>
                <p>أدخل بياناتك للوصول إلى حسابك</p>
            </div>

            <?php if (isset($_GET['error'])): ?>
                <div class="error-message">
                    <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="post">
                <div class="form-group">
                    <label for="email">البريد الإلكتروني</label>
                    <input type="email" id="email" name="email" placeholder="أدخل بريدك الإلكتروني" required>
                </div>
                <div class="form-group">
                    <label for="password">كلمة المرور</label>
                    <input type="password" id="password" name="password" placeholder="أدخل كلمة المرور" required>
                </div>
                <button type="submit" class="login-button">تسجيل الدخول</button>
            </form>

            <div class="login-links">
                <a href="forgot-password.php">نسيت كلمة المرور؟</a>
                <a href="register.php">إنشاء حساب جديد</a>
            </div>

            <div class="create-account">
                <p>ليس لديك حساب بعد؟</p>
                <a href="register.php">سجل الآن مجاناً</a>
            </div>
        </div>
    </div>
</body>
</body>
</html>