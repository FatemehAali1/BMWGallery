<?php
// شروع یک جلسه (session) برای ذخیره اطلاعات کاربر در طول بازدید
session_start();

// فراخوانی فایل پیکربندی برای اتصال به دیتابیس
require_once 'config.php';

// بررسی درخواست ارسال شده از نوع POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // دریافت نام کاربری از فرم و جلوگیری از حملات SQL Injection با استفاده از تابع escape
    $username = escape($conn, $_POST['username']);
    // دریافت رمز عبور از فرم
    $password = $_POST['password'];

    // نوشتن کوئری SQL برای جستجوی کاربر بر اساس نام کاربری
    $sql = "SELECT id, username, password FROM users WHERE username = '$username'";
    // اجرای کوئری
    $result = $conn->query($sql);

    // اگر نتیجه‌ای از دیتابیس یافت شد
    if ($result->num_rows > 0) {
        // دریافت اطلاعات کاربر از دیتابیس
        $row = $result->fetch_assoc();
        // بررسی صحت رمز عبور با استفاده از تابع password_verify
        if (password_verify($password, $row['password'])) {
            // ذخیره اطلاعات کاربر در سشن
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            // انتقال کاربر به صفحه اصلی (index.php)
            header("Location: index.php");
            exit();
        }
    }

    // اگر ورود نامعتبر بود، انتقال کاربر به صفحه ورود با پیامی برای خطا
    header("Location: index.php?error=invalid_login");
    exit();
}
?> 
