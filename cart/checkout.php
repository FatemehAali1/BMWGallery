<?php
session_start(); // شروع جلسه کاربر

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // بررسی اینکه درخواست از نوع POST باشد
    // اتصال به پایگاه داده
    $conn = new mysqli('localhost', 'root', '', 'bmw_db');
    $conn->set_charset("utf8"); // تنظیم UTF-8 برای پشتیبانی از زبان فارسی
    
    // دریافت و ایمن‌سازی اطلاعات ورودی از فرم
    $customer_name = $conn->real_escape_string($_POST['name']); // دریافت نام مشتری و جلوگیری از حملات SQL Injection
    $customer_email = $conn->real_escape_string($_POST['email']); // دریافت ایمیل مشتری

    $total_amount = 0; // مقدار اولیه برای جمع کل مبلغ سفارش

    // محاسبه مجموع قیمت کالاهای موجود در سبد خرید
    foreach ($_SESSION['cart'] as $item) {
        $total_amount += $item['price'] * $item['quantity'];
    }

    // ثبت اطلاعات سفارش در دیتابیس
    $sql = "INSERT INTO orders (customer_name, customer_email, total_amount) 
            VALUES ('$customer_name', '$customer_email', $total_amount)";
    
    if ($conn->query($sql) === TRUE) { // بررسی موفقیت ثبت سفارش در دیتابیس
        // حذف سبد خرید بعد از ثبت موفق سفارش
        unset($_SESSION['cart']);

        // هدایت کاربر به صفحه "تشکر از خرید"
        header('Location: thank-you.php');
        exit(); // جلوگیری از اجرای کدهای بعدی پس از ریدایرکت
    }

    $conn->close(); // بستن اتصال به پایگاه داده
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8"> <!-- تنظیم کدگذاری UTF-8 برای پشتیبانی از زبان فارسی -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- ریسپانسیو کردن صفحه برای نمایش صحیح در موبایل و دسکتاپ -->
    <title>تکمیل خرید</title> <!-- عنوان صفحه -->
    <link rel="stylesheet" href="../css/checkout.css"> <!-- لینک به فایل استایل -->
</head>
<body>

<!-- پس‌زمینه صفحه -->
<div class="background-image"></div>

<!-- فرم پرداخت -->
<div class="checkout-container">
    <h1>تکمیل خرید</h1>

    <form method="POST" action="checkout.php" id="checkoutForm" onsubmit="handleSubmit(event)">
        <div class="form-group">
            <label for="fullName">نام و نام خانوادگی:</label>
            <input type="text" id="fullName" name="fullName" required> <!-- فیلد نام و نام خانوادگی -->
            <div class="error" id="fullNameError">لطفا نام و نام خانوادگی را وارد کنید</div> <!-- پیام خطا در صورت عدم ورود مقدار -->
        </div>
        
        <div class="form-group">
            <label for="email">ایمیل:</label>
            <input type="email" id="email" name="email" required> <!-- فیلد ایمیل -->
            <div class="error" id="emailError">لطفا یک ایمیل معتبر وارد کنید</div> <!-- پیام خطا در صورت ورود ایمیل نامعتبر -->
        </div>

        <button type="submit" class="btn btn-primary">پرداخت و ثبت سفارش</button> <!-- دکمه ارسال فرم -->
    </form>
</div>

</body>
</html>
