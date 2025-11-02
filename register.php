<?php
// شروع یک جلسه (session) برای ذخیره اطلاعات کاربر در طول بازدید
session_start();

// فراخوانی فایل پیکربندی برای اتصال به دیتابیس
require_once 'config.php';

// بررسی درخواست ارسال شده از نوع POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // دریافت نام کاربری از فرم و جلوگیری از حملات SQL Injection با استفاده از تابع escape
    $username = escape($conn, $_POST['username']);
    // دریافت ایمیل از فرم و جلوگیری از حملات SQL Injection
    $email = escape($conn, $_POST['email']);
    // هش کردن رمز عبور با استفاده از تابع password_hash برای امنیت بیشتر
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // نوشتن کوئری SQL برای وارد کردن کاربر جدید در دیتابیس
    $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
    
    // اجرای کوئری و بررسی موفقیت آن
    if ($conn->query($sql) === TRUE) {
        // اگر ثبت‌نام موفق بود، اطلاعات کاربر در سشن ذخیره می‌شود
        $_SESSION['user_id'] = $conn->insert_id;  // ذخیره ID کاربر جدید در سشن
        $_SESSION['username'] = $username;        // ذخیره نام کاربری در سشن
        // انتقال کاربر به صفحه اصلی (index.php)
        header("Location: index.php");
        exit();
    } else {
        // اگر ثبت‌نام موفق نبود، انتقال به صفحه اصلی با پیامی برای خطا
        header("Location: index.php?error=registration_failed");
        exit();
    }
}
?>
