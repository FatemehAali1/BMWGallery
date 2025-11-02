<!DOCTYPE html>
<html lang="fa"> <!-- تنظیم زبان صفحه به فارسی -->
<head>
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>پیام تشکر - BMW</title> <!-- عنوان صفحه -->

    <style>
        body {
            font-family: 'Arial', sans-serif; /* فونت استاندارد برای متن صفحه */
            text-align: center; /* تراز وسط متن */
            padding: 50px; /* فاصله داخلی برای زیبایی بیشتر */
            background-color: #f5f5f5; /* رنگ پس‌زمینه روشن */
        }
        .message-box {
            background-color: #1E2A47; /* رنگ آبی تیره برای هماهنگی با برند BMW */
            color: white; /* رنگ متن سفید */
            border-radius: 10px; /* گرد کردن گوشه‌های باکس پیام */
            padding: 20px; /* فاصله داخلی باکس */
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2); /* سایه برای زیبایی بیشتر */
            display: inline-block; /* نمایش باکس به صورت خطی */
            margin: 20px; /* فاصله از اطراف */
            font-size: 18px; /* اندازه فونت */
            max-width: 400px; /* حداکثر عرض باکس */
            width: 100%; /* عرض باکس */
        }
        .message-box button {
            background-color: #0066cc; /* رنگ آبی روشن برای دکمه */
            color: white; /* رنگ متن دکمه */
            border: none; /* حذف خطوط حاشیه دکمه */
            padding: 10px 20px; /* اندازه دکمه */
            margin-top: 10px; /* فاصله از بالا */
            border-radius: 5px; /* گرد کردن گوشه‌های دکمه */
            cursor: pointer; /* تغییر نشانگر موس به دست */
            font-size: 16px; /* اندازه فونت */
        }
        .message-box button:hover {
            background-color: #004c99; /* تغییر رنگ دکمه در حالت hover */
        }
    </style>
</head>
<body>

<!-- باکس پیام تشکر -->
<div class="message-box">
    <p>از خرید شما متشکریم! سفارش شما با موفقیت ثبت شد</p> <!-- پیام اصلی برای اطلاع‌رسانی به کاربر -->

    <!-- دکمه بستن که کاربر را به صفحه اصلی بازمی‌گرداند -->
    <a href="../index.php"><button onclick="closeMessage()">بستن</button></a>  
</div>

<script>
    // تابعی برای بستن پیام
    function closeMessage() {
        document.querySelector('.message-box').style.display = 'none'; // حذف نمایش باکس تشکر
    }
</script>

</body>
</html>
