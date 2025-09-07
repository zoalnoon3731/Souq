<?php
// استبدال هذا السطر:
// require_once __DIR__ . '/config.php';

// بهذا السطر المعدل:
require_once dirname(__DIR__) . '/inc/config.php';


// التحقق إذا كان هناك نوع تسجيل محدد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register_type'])) {
    $_SESSION['register_type'] = $_POST['register_type'];
    $redirect = ($_POST['register_type'] === USER_TYPE_ARTISAN) 
        ? 'register_artisan.php' 
        : 'shopper_register.php';
    redirect($redirect);
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?> - إنشاء حساب</title>
    <style>
        body {
            font-family: 'Tajawal', sans-serif;
            background-color: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .register-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            padding: 40px;
            width: 100%;
            max-width: 800px;
            text-align: center;
        }
        .register-title {
            color: #6a0dad;
            margin-bottom: 30px;
        }
        .account-types {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }
        .account-type {
            flex: 1;
            border: 2px solid #ddd;
            border-radius: 10px;
            padding: 20px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .account-type:hover {
            border-color: #6a0dad;
        }
        .account-type input {
            display: none;
        }
        .account-type input:checked + label {
            border-color: #6a0dad;
            background-color: #f9f0ff;
        }
        .btn-submit {
            background-color: #6a0dad;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .btn-submit:hover {
            background-color: #5a0b9d;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <h1 class="register-title">إنشاء حساب جديد</h1>
        <p>اختر نوع الحساب الذي تريد إنشاءه</p>
        
        <form method="POST" action="register.php">
            <div class="account-types">
                <div class="account-type">
                    <input type="radio" id="artisan" name="register_type" value="<?= USER_TYPE_ARTISAN ?>" required>
                    <label for="artisan" style="display: block;">
                        <h3>حرفي</h3>
                        <p>أريد عرض منتجاتي وبيعها</p>
                    </label>
                </div>
                
                <div class="account-type">
                    <input type="radio" id="shopper" name="register_type" value="<?= USER_TYPE_SHOPPER ?>" required>
                    <label for="shopper" style="display: block;">
                        <h3>متسوق</h3>
                        <p>أريد شراء المنتجات الحرفية</p>
                    </label>
                </div>
            </div>
            
            <button type="submit" class="btn-submit">متابعة</button>
        </form>
    </div>
</body>
</html>