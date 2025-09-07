<?php
require_once '../inc/config.php';

// إلغاء جميع قيم الجلسة
$_SESSION = array();

// إذا كان بالإمكان إلغاء ملف تعريف الارتباط الخاص بالجلسة
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// تدمير الجلسة
session_destroy();

// إعادة التوجيه إلى الصفحة الرئيسية
header('Location: ../index.php');
exit;