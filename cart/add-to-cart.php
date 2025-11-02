<?php
session_start();

// اگر سبد خرید وجود نداشت، ایجاد کن
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

if (isset($_GET['id'])) {
    $product_id = (int)$_GET['id'];
    
    // اتصال به دیتابیس
    $conn = new mysqli('localhost', 'root', '', 'bmw_db');
    $conn->set_charset("utf8");
    
    if ($conn->connect_error) {
        die("خطا در اتصال به دیتابیس: " . $conn->connect_error);
    }
    
    // بررسی وجود محصول
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        // بررسی اگر محصول قبلاً در سبد خرید بود
        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $product_id) {
                $item['quantity']++;
                $found = true;
                break;
            }
        }
        
        // اگر محصول در سبد نبود، اضافه کن
        if (!$found) {
            $_SESSION['cart'][] = array(
                'id' => $row['id'],
                'name' => $row['name'],
                'price' => $row['price'],
                'image' => $row['image'],
                'quantity' => 1
            );
        }
        
        // پیام موفقیت
        $_SESSION['message'] = "محصول با موفقیت به سبد خرید اضافه شد.";
    }
    
    $stmt->close();
    $conn->close();
}

// برگشت به صفحه اصلی
header('Location: cart.php');
exit();
?>