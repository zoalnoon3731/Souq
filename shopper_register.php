<?php
require_once __DIR__ . '/../inc/config.php';
require_once __DIR__ . '/../inc/functions.php';

if (!defined('USER_TYPE_SHOPPER')) {
    define('USER_TYPE_SHOPPER', 'shopper');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_GET['type']) && $_GET['type'] === 'shopper') {
    $_SESSION['register_type'] = USER_TYPE_SHOPPER;
    header('Location: ' . SITE_URL . '/shopper_register.php');
    exit;
}

if (!isset($_SESSION['register_type']) || $_SESSION['register_type'] !== USER_TYPE_SHOPPER) {
    $_SESSION['register_type'] = USER_TYPE_SHOPPER;
    header('Location: ' . SITE_URL . '/shopper_register.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = filter_input(INPUT_POST, 'fullName', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirmPassword'];
    $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
    $gender = filter_input(INPUT_POST, 'gender', FILTER_SANITIZE_STRING);
    $city = filter_input(INPUT_POST, 'city', FILTER_SANITIZE_STRING);
    $district = filter_input(INPUT_POST, 'district', FILTER_SANITIZE_STRING);
    $street = filter_input(INPUT_POST, 'street', FILTER_SANITIZE_STRING);
    $building = filter_input(INPUT_POST, 'building', FILTER_SANITIZE_STRING);
    $postal = filter_input(INPUT_POST, 'postal', FILTER_SANITIZE_STRING);
    $newsletter = isset($_POST['newsletter']) ? 1 : 0;
    
    if ($password !== $confirm_password) {
        $error = 'كلمتا المرور غير متطابقتين';
    } elseif (strlen($password) < 8) {
        $error = 'كلمة المرور يجب أن تكون 8 أحرف على الأقل';
    } else {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'البريد الإلكتروني غير صحيح';
        } else {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() === 0) {
                try {
                    $pdo->beginTransaction();
                    
                    // تسجيل المستخدم في جدول users
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
                    
                    if ($stmt->execute([$full_name, $email, $hashedPassword, USER_TYPE_SHOPPER])) {
                        $user_id = $pdo->lastInsertId();
                        
                        // تسجيل بيانات المتسوق في جدول new_shoppers
                        $sql = "INSERT INTO new_shoppers (user_id, phone, gender, city, district, street, building, postal_code, newsletter) 
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                        $stmt = $pdo->prepare($sql);
                        
                        if ($stmt->execute([$user_id, $phone, $gender, $city, $district, $street, $building, $postal, $newsletter])) {
                            $pdo->commit();
                            
                            $_SESSION['user_id'] = $user_id;
                            $_SESSION['user_type'] = USER_TYPE_SHOPPER;
                            $_SESSION['user_name'] = $full_name;
                            $_SESSION['logged_in'] = true;
                            
                            $success = 'تم تسجيل الحساب بنجاح!';
                            echo "<meta http-equiv='refresh' content='3;url=".SITE_URL."/public/index.php'>";
                        } else {
                            $pdo->rollBack();
                            $error = 'حدث خطأ أثناء حفظ بيانات المتسوق';
                        }
                    } else {
                        $pdo->rollBack();
                        $error = 'حدث خطأ أثناء تسجيل المستخدم';
                    }
                } catch (PDOException $e) {
                    $pdo->rollBack();
                    $error = 'حدث خطأ في قاعدة البيانات: ' . $e->getMessage();
                }
            } else {
                $error = 'البريد الإلكتروني مسجل مسبقاً';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل متسوق جديد - <?= htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="<?= htmlspecialchars(SITE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/css/style.css">
    <style>
    :root {
            --primary: #4a148c;
            --primary-light: #7b1fa2;
            --secondary: #e1bee7;
            --light: #f5f5f5;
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
        
        .address-group {
            margin-top: 25px;
            padding-top: 25px;
            border-top: 1px dashed var(--border);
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
    </style>
</head>
<body>
<header class="header">
        <h1>تسجيل متسوق جديد</h1>
        <p>انضم إلى مجتمعنا واستمتع بتجربة تسوق فريدة</p>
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
                        <!-- المعلومات الأساسية -->
                        <div class="form-row">
                            <div class="form-group half">
                                <label for="fullName" class="form-label">الاسم الكامل</label>
                                <input type="text" id="fullName" name="fullName" class="form-control" required value="<?= isset($_POST['fullName']) ? htmlspecialchars($_POST['fullName'], ENT_QUOTES, 'UTF-8') : '' ?>">
                            </div>
                            
                            <div class="form-group half">
                                <label for="email" class="form-label">البريد الإلكتروني</label>
                                <input type="email" id="email" name="email" class="form-control" required value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8') : '' ?>">
                            </div>
                        </div>
                        
                        <!-- معلومات الاتصال -->
                        <div class="form-row">
                            <div class="form-group half">
                                <label for="phone" class="form-label">رقم الهاتف</label>
                                <input type="tel" id="phone" name="phone" class="form-control" required value="<?= isset($_POST['phone']) ? htmlspecialchars($_POST['phone'], ENT_QUOTES, 'UTF-8') : '' ?>">
                            </div>
                            
                            <div class="form-group half">
                                <label for="gender" class="form-label">الجنس</label>
                                <select id="gender" name="gender" class="form-select" required>
                                    <option value="" selected disabled>اختر الجنس</option>
                                    <option value="male" <?= (isset($_POST['gender']) && $_POST['gender'] === 'male') ? 'selected' : '' ?>>ذكر</option>
                                    <option value="female" <?= (isset($_POST['gender']) && $_POST['gender'] === 'female') ? 'selected' : '' ?>>أنثى</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- كلمة المرور -->
                        <div class="form-row">
                            <div class="form-group half">
                                <label for="password" class="form-label">كلمة المرور (8 أحرف على الأقل)</label>
                                <div class="password-container">
                                    <input type="password" id="password" name="password" class="form-control" required minlength="8">
                                    <span class="toggle-password" onclick="togglePassword('password')">👁️</span>
                                </div>
                            </div>
                            
                            <div class="form-group half">
                                <label for="confirmPassword" class="form-label">تأكيد كلمة المرور</label>
                                <div class="password-container">
                                    <input type="password" id="confirmPassword" name="confirmPassword" class="form-control" required minlength="8">
                                    <span class="toggle-password" onclick="togglePassword('confirmPassword')">👁️</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- عنوان الشحن -->
                        <div class="address-group">
                            <h3>عنوان الشحن</h3>
                            
                            <div class="form-row">
                                <div class="form-group half">
                                    <label for="city" class="form-label">المدينة</label>
                                    <input type="text" id="city" name="city" class="form-control" required value="<?= isset($_POST['city']) ? htmlspecialchars($_POST['city'], ENT_QUOTES, 'UTF-8') : '' ?>">
                                </div>
                                
                                <div class="form-group half">
                                    <label for="district" class="form-label">الحي</label>
                                    <input type="text" id="district" name="district" class="form-control" required value="<?= isset($_POST['district']) ? htmlspecialchars($_POST['district'], ENT_QUOTES, 'UTF-8') : '' ?>">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="street" class="form-label">الشارع</label>
                                <input type="text" id="street" name="street" class="form-control" required value="<?= isset($_POST['street']) ? htmlspecialchars($_POST['street'], ENT_QUOTES, 'UTF-8') : '' ?>">
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group half">
                                    <label for="building" class="form-label">المبنى</label>
                                    <input type="text" id="building" name="building" class="form-control" required value="<?= isset($_POST['building']) ? htmlspecialchars($_POST['building'], ENT_QUOTES, 'UTF-8') : '' ?>">
                                </div>
                                
                                <div class="form-group half">
                                    <label for="postal" class="form-label">الرمز البريدي</label>
                                    <input type="text" id="postal" name="postal" class="form-control" value="<?= isset($_POST['postal']) ? htmlspecialchars($_POST['postal'], ENT_QUOTES, 'UTF-8') : '' ?>">
                                </div>
                            </div>
                        </div>
                        
                        <!-- الاشتراكات -->
                        <div class="form-group">
                            <label for="newsletter" class="form-label" style="font-weight: normal; display: flex; align-items: center;">
                                <input type="checkbox" id="newsletter" name="newsletter" style="margin-left: 10px;" <?= (isset($_POST['newsletter']) || !isset($_POST['submit'])) ? 'checked' : '' ?>>
                                أشترك في النشرة البريدية للحصول على العروض والتخفيضات
                            </label>
                        </div>
                        
                        <!-- الشروط والأحكام -->
                        <div class="form-check">
                            <input type="checkbox" id="terms" name="terms" class="form-check-input" required>
                            <label for="terms" class="form-label" style="display: inline; font-weight: normal;">
                                أوافق على <a href="<?= htmlspecialchars(SITE_URL, ENT_QUOTES, 'UTF-8') ?>/terms.php" style="color: var(--primary);">شروط الاستخدام</a> 
                                و <a href="<?= htmlspecialchars(SITE_URL, ENT_QUOTES, 'UTF-8') ?>/privacy.php" style="color: var(--primary);">سياسة الخصوصية</a>
                            </label>
                        </div>
                        
                        <!-- زر التسجيل -->
                        <div class="form-group" style="margin-top: 30px;">
                            <button type="submit" class="btn btn-block">إنشاء حساب</button>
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
            if (field.type === "password") {
                field.type = "text";
            } else {
                field.type = "password";
            }
        }

        // التأكد من قبول الشروط قبل الإرسال
        document.querySelector('form').addEventListener('submit', function(e) {
            const termsCheckbox = document.getElementById('terms');
            if (!termsCheckbox.checked) {
                e.preventDefault();
                alert('يجب الموافقة على الشروط والأحكام قبل المتابعة');
                termsCheckbox.focus();
            }
        });
    </script>
</body>
</body>
</html>