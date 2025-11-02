<?php
session_start(); // شروع یا ادامه جلسه کاربر

// اگر سبد خرید خالی است، به صفحه اصلی هدایت می‌شود
if (!isset($_SESSION['cart'])) {
    header('Location: index.php'); // هدایت به صفحه اصلی اگر سبد خرید وجود ندارد
    exit();
}

// پاک کردن کل سبد خرید
if (isset($_GET['action']) && $_GET['action'] == 'clear') {
    $_SESSION['cart'] = array(); // خالی کردن سبد خرید
    $_SESSION['message'] = "سبد خرید خالی شد."; // ذخیره پیام برای نمایش در صفحه بعد
    header('Location: cart.php'); // هدایت به صفحه سبد خرید
    exit();
}

// بررسی عملیات‌های مختلف روی سبد خرید (افزایش، کاهش و حذف محصول)
if (isset($_GET['id']) && isset($_GET['action'])) {
    $product_id = (int)$_GET['id']; // دریافت شناسه محصول به صورت عددی
    $action = $_GET['action']; // دریافت عملیات مورد نظر (افزایش، کاهش، حذف)
    
    // جستجوی محصول در سبد خرید و اعمال عملیات روی آن
    foreach ($_SESSION['cart'] as $key => &$item) {
        if ($item['id'] == $product_id) { // تطابق شناسه محصول
            switch ($action) {
                case 'increase': // در صورت افزایش تعداد
                    $item['quantity']++; // افزایش تعداد محصول
                    break;
                    
                case 'decrease': // در صورت کاهش تعداد
                    $item['quantity']--; // کاهش تعداد محصول
                    // اگر تعداد محصول صفر یا منفی شد، محصول از سبد خرید حذف می‌شود
                    if ($item['quantity'] <= 0) {
                        unset($_SESSION['cart'][$key]); // حذف محصول از سبد خرید
                    }
                    break;
                    
                case 'remove': // در صورت حذف محصول
                    unset($_SESSION['cart'][$key]); // حذف محصول از سبد خرید
                    break;
            }
            break;
        }
    }
    
    // بازسازی آرایه سبد خرید برای اطمینان از ترتیب صحیح ایندکس‌ها
    $_SESSION['cart'] = array_values($_SESSION['cart']); // بازنشانی ایندکس‌ها برای جلوگیری از مشکلات در نمایش

}

// هدایت به صفحه سبد خرید پس از اعمال تغییرات
header('Location: cart.php'); 
exit();
?>
