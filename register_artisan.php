<?php
declare(strict_types=1);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

if (!isset($_SERVER['HTTP_HOST'])) {
    die('الوصول المباشر للملف غير مسموح');
}

require_once realpath(dirname(__FILE__)) . '/../inc/config.php';
require_once realpath(dirname(__FILE__)) . '/../inc/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!defined('USER_TYPE_ARTISAN')) {
    define('USER_TYPE_ARTISAN', 'artisan');
}

if (!isset($_SESSION['register_type'])) {
    $_SESSION['register_type'] = USER_TYPE_ARTISAN;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = htmlspecialchars(trim($_POST['full_name'] ?? ''), ENT_QUOTES, 'UTF-8');
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $phone = htmlspecialchars(trim($_POST['phone'] ?? ''), ENT_QUOTES, 'UTF-8');
    $address = htmlspecialchars(trim($_POST['address'] ?? ''), ENT_QUOTES, 'UTF-8');
    $craft = htmlspecialchars(trim($_POST['craft'] ?? ''), ENT_QUOTES, 'UTF-8');
    $bio = htmlspecialchars(trim($_POST['bio'] ?? ''), ENT_QUOTES, 'UTF-8');
    $gender = $_POST['gender'] ?? 'male';
    $experience_years = $_POST['experience_years'] ?? 1;

    if (empty($full_name) || empty($email) || empty($password) || empty($confirm_password) || empty($phone) || empty($address) || empty($craft) || empty($bio)) {
        $error = 'جميع الحقول مطلوبة';
    } elseif ($password !== $confirm_password) {
        $error = 'كلمتا المرور غير متطابقتين';
    } elseif (strlen($password) < 8) {
        $error = 'كلمة المرور يجب أن تكون 8 أحرف على الأقل';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'البريد الإلكتروني غير صحيح';
    } else {
        try {
            $pdo->beginTransaction();
            
            // تسجيل المستخدم في جدول users
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            
            if ($stmt->execute([$full_name, $email, $hashedPassword, USER_TYPE_ARTISAN])) {
                $user_id = $pdo->lastInsertId();
                
                // تسجيل بيانات الحرفي في جدول new_artisans
                $sql = "INSERT INTO new_artisans (user_id, phone, gender, workshop_name, workshop_address, specialty, experience_years, bio) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                
                if ($stmt->execute([$user_id, $phone, $gender, $full_name, $address, $craft, $experience_years, $bio])) {
                    $pdo->commit();
                    
                    // تخزين بيانات الجلسة
                    $_SESSION['user_id'] = $user_id;
                    $_SESSION['user_type'] = USER_TYPE_ARTISAN;
                    $_SESSION['user_name'] = $full_name;
                    $_SESSION['logged_in'] = true;
                    
                    $success = 'تم إنشاء الحساب بنجاح! سيتم توجيهك خلال 3 ثواني';
                    echo "<meta http-equiv='refresh' content='3;url=".SITE_URL."/admin/dashboard.php'>";
                } else {
                    $pdo->rollBack();
                    $error = 'حدث خطأ أثناء تسجيل بيانات الحرفي';
                }
            } else {
                $pdo->rollBack();
                $error = 'حدث خطأ أثناء تسجيل المستخدم';
            }
        } catch (PDOException $e) {
            $pdo->rollBack();
            if ($e->getCode() == '23000') {
                $error = 'البريد الإلكتروني مسجل مسبقاً';
            } else {
                $error = 'حدث خطأ في النظام: ' . $e->getMessage();
            }
            error_log($error);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل حرفي جديد - <?= htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8') ?></title>
    <base href="<?= SITE_URL ?>/">
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #6a0dad;
            --primary-light: #7b1fa2;
            --secondary: #e1bee7;
            --light: #f8f1ff;
            --dark: #212121;
            --gray: #757575;
            --border: #e0e0e0;
            --error: #d32f2f;
            --success: #388e3c;
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Tajawal', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: var(--light);
            color: var(--dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            line-height: 1.6;
        }
        
        .header {
            background: linear-gradient(to right, var(--primary), var(--primary-light));
            color: white;
            padding: 25px 0;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px 15px;
        }
        
        .register-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 850px;
            overflow: hidden;
            margin: 20px 0;
        }
        
        .register-header {
            background-color: var(--primary);
            color: white;
            padding: 25px;
            text-align: center;
        }
        
        .form-row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -10px;
        }
        
        .form-group {
            flex: 0 0 100%;
            padding: 0 10px;
            margin-bottom: 15px;
        }
        
        @media (min-width: 768px) {
            .form-group.half {
                flex: 0 0 50%;
            }
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--dark);
        }
        
        .form-control {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(74, 20, 140, 0.1);
        }
        
        .form-select {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 16px;
            background-color: white;
        }
        
        .btn {
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 15px 25px;
            font-size: 17px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s, transform 0.2s;
        }
        
        .btn:hover {
            background-color: var(--primary-light);
            transform: translateY(-2px);
        }
        
        .login-link {
            text-align: center;
            margin-top: 25px;
            color: var(--gray);
        }
        
        .login-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }

        .password-container {
            position: relative;
        }
        
        .toggle-password {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: var(--primary);
            user-select: none;
        }
        
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-weight: 500;
        }
        
        .alert-error {
            color: var(--error);
            background-color: #ffebee;
            border-left: 4px solid var(--error);
        }
        
        .alert-success {
            color: var(--success);
            background-color: #e8f5e9;
            border-left: 4px solid var(--success);
        }
        
        .form-check {
            margin: 20px 0;
            display: flex;
            align-items: center;
        }
        
        .form-check-input {
            margin-left: 10px;
        }
        
        h3 {
            font-size: 1.2rem;
            margin-bottom: 20px;
            color: var(--primary);
        }
        
        .register-title {
            color: var(--primary);
            margin-bottom: 20px;
            text-align: center;
            font-size: 28px;
        }
        
        .register-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 600px;
            padding: 40px;
        }
        
        .submit-btn {
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 15px;
            font-size: 18px;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s;
            margin-top: 10px;
        }
        
        .submit-btn:hover {
            background-color: #5a0b9d;
        }
        
        .error {
            color: #e74c3c;
            margin-bottom: 20px;
            text-align: center;
            padding: 10px;
            background-color: #fde8e8;
            border-radius: 5px;
        }
        
        .success {
            color: #388e3c;
            margin-bottom: 20px;
            text-align: center;
            padding: 10px;
            background-color: #e8f5e9;
            border-radius: 5px;
        }
    </style>
</head>
<body>
<header class="header">
        <h1>تسجيل حرفي جديد</h1>
        <p>انضم إلى مجتمع الحرفيين واستعرض أعمالك الفنية</p>
    </header>
    
    <div class="container">
        <div class="register-card">
            <div class="register-header">
                <h2>معلومات الحساب</h2>
            </div>
            
            <div style="padding: 30px 25px;">
                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php else: ?>
                    <form method="POST" action="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>" novalidate>
                        <div class="form-row">
                            <div class="form-group half">
                                <label for="full_name" class="form-label">الاسم الكامل</label>
                                <input type="text" id="full_name" name="full_name" class="form-control" required>
                            </div>
                            
                            <div class="form-group half">
                                <label for="email" class="form-label">البريد الإلكتروني</label>
                                <input type="email" id="email" name="email" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group half">
                                <label for="password" class="form-label">كلمة المرور (8 أحرف على الأقل)</label>
                                <div class="password-container">
                                    <input type="password" id="password" name="password" class="form-control" required minlength="8">
                                    <span class="toggle-password" onclick="togglePassword('password')"><i class="fas fa-eye"></i></span>
                                </div>
                            </div>
                            
                            <div class="form-group half">
                                <label for="confirm_password" class="form-label">تأكيد كلمة المرور</label>
                                <div class="password-container">
                                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" required minlength="8">
                                    <span class="toggle-password" onclick="togglePassword('confirm_password')"><i class="fas fa-eye"></i></span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group half">
                                <label for="phone" class="form-label">رقم الهاتف</label>
                                <input type="tel" id="phone" name="phone" class="form-control" required>
                            </div>
                            
                            <div class="form-group half">
                                <label for="craft" class="form-label">الحرفة</label>
                                <select id="craft" name="craft" class="form-select" required>
                                    <option value="">اختر الحرفة</option>
                                    <option value="نحت">نحت</option>
                                    <option value="خزف">خزف</option>
                                    <option value="نسيج">نسيج</option>
                                    <option value="نجارة">نجارة</option>
                                    <option value="حدادة">حدادة</option>
                                    <option value="حياكة">حياكة</option>
                                    <option value="رسم">رسم</option>
                                    <option value="أخرى">أخرى</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="address" class="form-label">العنوان</label>
                            <input type="text" id="address" name="address" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="bio" class="form-label">نبذة عنك</label>
                            <textarea id="bio" name="bio" class="form-control" rows="4" required></textarea>
                        </div>
                        
                        <div class="form-group" style="margin-top: 30px;">
                            <button type="submit" class="btn btn-block">إنشاء حساب حرفي</button>
                        </div>
                    </form>
                <?php endif; ?>
                
                <div class="login-link">
                    <p>لديك حساب بالفعل؟ <a href="<?= htmlspecialchars(SITE_URL, ENT_QUOTES, 'UTF-8') ?>/login.php">تسجيل الدخول</a></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // دالة لإظهار/إخفاء كلمة المرور
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = field.nextElementSibling.querySelector('i');
            
            if (field.type === "password") {
                field.type = "text";
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                field.type = "password";
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // التأكد من صحة النموذج قبل الإرسال
        document.querySelector('form').addEventListener('submit', function(e) {
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('confirm_password');
            
            if (password.value !== confirmPassword.value) {
                e.preventDefault();
                alert('كلمتا المرور غير متطابقتين');
                password.focus();
            }
        });
    </script>
    <!-- ... -->
</body>
</html>