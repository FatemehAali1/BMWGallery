<?php
session_start(); 

// نمایش پیام موفقیت (در صورت وجود)
if (isset($_SESSION['message'])) {
    echo '<div class="message">' . $_SESSION['message'] . '</div>';
    unset($_SESSION['message']); // حذف پیام بعد از نمایش
}

// بررسی سبد خرید برای نمایش آیتم‌ها
if (!empty($_SESSION['cart'])) {
    echo '<div class="cart-items">'; // نمایش آیتم‌های داخل سبد خرید
    $total = 0; // مقدار اولیه مجموع قیمت‌ها

    foreach ($_SESSION['cart'] as $item) {
        $subtotal = $item['price'] * $item['quantity']; // محاسبه قیمت کل هر محصول (قیمت × تعداد)
        $total += $subtotal; // افزودن به مجموع کل خرید

        echo '
        <div class="cart-item">
            <img src="' . htmlspecialchars($item['image']) . '" alt="' . htmlspecialchars($item['name']) . '"> 
            <div class="cart-item-info">
                <h3>' . htmlspecialchars($item['name']) . '</h3>
                <p class="cart-item-price">' . number_format($item['price']) . ' تومان</p>
            </div>
        </div>';
    }

    echo '</div>'; // پایان نمایش آیتم‌های سبد خرید

    // نمایش بخش پرداخت و گزینه خالی کردن سبد خرید
    echo '
    <div class="checkout-section">
        <h2>جمع کل: ' . number_format($total) . ' تومان</h2>
        <a href="checkout.php" class="btn btn-primary">پرداخت نهایی</a>
        <a href="update-cart.php?action=clear" class="btn btn-secondary" style="margin-top: 1rem;">خالی کردن سبد خرید</a>
    </div>';
} else {
    echo '<p>سبد خرید شما خالی است.</p>'; // نمایش پیام در صورتی که سبد خرید خالی باشد
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8"> <!-- تنظیم یونیکد برای پشتیبانی از زبان فارسی -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- نمایش صحیح در موبایل و دسکتاپ -->
    <title>فروشگاه BMW - سبد خرید</title> <!-- عنوان صفحه -->
    <link rel="stylesheet" href="../css/cart.css"> <!-- لینک به فایل استایل سبد خرید -->
    <link rel="icon" href="../images/Logo/favicon.webp" type="image/x-icon"> <!-- آیکون سایت -->
</head>
<body>

<main class="cart-container">
    <h1>انتخاب از مدل‌های نمایشگاه</h1>

    <?php
    // اتصال به دیتابیس
    $conn = new mysqli('localhost', 'root', '', 'bmw_db'); // تنظیمات سرور محلی
    $conn->set_charset("utf8"); // تنظیم کاراکتر برای پشتیبانی از فارسی

    // بررسی خطا در اتصال به دیتابیس
    if ($conn->connect_error) {
        die("خطا در اتصال به دیتابیس: " . $conn->connect_error);
    }

    // دریافت اطلاعات محصولات از دیتابیس
    $sql = "SELECT * FROM products";
    $result = $conn->query($sql);

    // بررسی اینکه آیا محصولی در دیتابیس وجود دارد
    if ($result->num_rows > 0) {
        echo '<div class="product-grid">'; // شروع بخش نمایش محصولات
        while($row = $result->fetch_assoc()) { // پیمایش در محصولات موجود
            echo '
            <div class="product-card">
                <img src="' . htmlspecialchars($row['image']) . '" alt="' . htmlspecialchars($row['name']) . '" class="product-image">
                <div class="product-info">
                    <h2 class="product-title">' . htmlspecialchars($row['name']) . '</h2>
                    <p class="product-price">' . number_format($row['price']) . ' تومان</p>
                    <a href="add-to-cart.php?id=' . $row['id'] . '" class="btn btn-primary">افزودن به سبد خرید</a>
                </div>
            </div>';
        }
        echo '</div>'; // پایان نمایش محصولات
    }

    $conn->close(); // بستن اتصال به دیتابیس
    ?>

</main>

</body>
</html>
