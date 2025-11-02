<?php
session_start(); // شروع یا ادامه دادن جلسه کاربر
require_once 'config.php'; //بارگذاری فایل پیکربندی برای اتصال به دیتابیس 
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl"> <!-- مشخص کردن زبان فارسی و راست به چپ بودن متن -->
<head>
    <meta charset="UTF-8"> <!-- تنظیم کدگذاری یونیکد برای پشتیبانی از حروف فارسی -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- تنظیمات ریسپانسیو برای نمایش صحیح در دستگاه‌های مختلف -->
    <title>BMWGallery</title> <!-- عنوان صفحه -->
    <link rel="stylesheet" href="./css/style.css"> <!-- لینک به فایل استایل CSS -->
    <link rel="icon" href="./images/Logo/favicon.webp" type="image/x-icon"> <!-- آیکون سایت -->
</head>
<body>

    <?php include './menu_header.php'; ?> <!-- بارگذاری منو از فایل جداگانه -->
    <?php include 'header.php'; ?> <!-- بارگذاری هدر سایت -->
    <main>
        <!-- محتوای اصلی صفحه -->
         <?php include 'services.php';?> <!-- بارگذاری بخش خدمات -->
         <?php include 'product.php';?> <!-- بارگذاری بخش محصولات -->
         <?php include 'video.php';?> <!-- بارگذاری بخش ویدیو -->

    </main>
    <footer>
    <?php include 'Footer.php';?> <!-- بارگذاری فوتر سایت -->

    </footer>
    <script src="./javascript/script.js"></script> <!-- لینک به فایل جاوا اسکریپت -->
</body>
</html>