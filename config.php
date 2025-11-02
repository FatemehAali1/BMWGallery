<?php
// تنظیمات پایگاه داده
define('DB_SERVER', 'localhost');  // سرور پایگاه داده
define('DB_USERNAME', 'root');     // نام کاربری برای اتصال به پایگاه داده
define('DB_PASSWORD', '');         // کلمه عبور برای اتصال به پایگاه داده
define('DB_NAME', 'bmw_db');       // نام پایگاه داده

// تلاش برای اتصال به پایگاه داده MySQL
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// بررسی اتصال
if($conn === false){
    die("خطا: اتصال برقرار نشد. " . $conn->connect_error);  // در صورت عدم اتصال، پیغام خطا نمایش داده می‌شود
}

// تنظیم مجموعه کاراکتر صحیح
$conn->set_charset("utf8mb4");  // تنظیم مجموعه کاراکتر برای پشتیبانی از کاراکترهای یونیکد و زبان‌های مختلف

// تابع برای ایمن‌سازی مقادیر در دستورات SQL
function escape($conn, $value) {
    return $conn->real_escape_string($value);  // جلوگیری از حملات SQL Injection با استفاده از real_escape_string
}
?>
