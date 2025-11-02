<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMWGallery</title>
     <link rel="stylesheet" href="./css/menu_style.css">
</head>
<body>
<!-- header  -->
<nav class="navbar">
        <div class="nav-container">
            <a href="./index.php">
                <img src="./images/Logo/logo-bmw-com-gray.svg" alt="BMW Logo" class="logo">
            </a>
            <div class="nav-links">
                <a href="./index.php">خانه</a>
                <div class="models-menu">
                    <a href="./bmw_models.php" >مدل ها</a>
                    
                </div>
                
                <a href="./Blog Articles.php">وبلاگ</a>
                <a href="./gallery.php">گالری</a>
                <a href="./contact.php">ارتباط با ما</a>
            </div>
    
    
            <div class="user-controls" >
                <div class="cart-icon">
                 <a href="./cart/cart.php"><img src="./images/Logo/cart-shopping-svgrepo-com.svg" alt="سبد خرید" onclick="showCart()"> </a>   
                </div>
                <div class="user-menu">
                    <img src="./images/Logo/user-alt-1-svgrepo-com.svg" alt="منوی کاربر" onclick="toggleUserMenu()">
                    <div class="user-dropdown">
                        <a href="#" onclick="showLogin()">ورود</a>
                        <a href="#" onclick="showRegister()">ثبت نام</a>
                    </div>
                </div>
            </div>

    </div>
    
    </nav>

<!-- Login  -->
<div class="model" id="loginModel">
    <div class="model-content">
        <button class="model-close" onclick="hideLogin()">&times;</button>
        <h2 class="model-title">ورود به حساب کاربری</h2>
        <form action="login.php" method="POST" class="model-form">
            <div class="form-group">
                <label for="username">نام کاربری</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">رمز عبور</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group remember-me">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">مرا به خاطر بسپار</label>
            </div>
            <button type="submit" class="btn btn-primary">ورود</button>
           
        </form>
    </div>
</div>

<!-- Register -->
<div class="model" id="registerModel">
    <div class="model-content">
        <button class="model-close" onclick="hideRegister()">&times;</button>
        <h2 class="model-title">ثبت نام</h2>
        <form action="register.php" method="POST" class="model-form">
            <div class="form-group">
                <label for="reg-username">نام کاربری</label>
                <input type="text" id="reg-username" name="username" required>
            </div>
            <div class="form-group">
                <label for="reg-email">ایمیل</label>
                <input type="email" id="reg-email" name="email" required>
            </div>
            <div class="form-group">
                <label for="reg-password">رمز عبور</label>
                <input type="password" id="reg-password" name="password" required>
            </div>
            <div class="form-group">
                <label for="reg-confirm-password">تکرار رمز عبور</label>
                <input type="password" id="reg-confirm-password" name="confirm_password" required>
            </div>
            <div class="form-group terms">
                <input type="checkbox" id="terms" name="terms" required>
                <label for="terms">با قوانین و شرایط موافقم</label>
            </div>
            <button type="submit" class="btn btn-primary">ثبت نام</button>
        </form>
    </div>
</div>
    <script src="./javascript/script.js"></script>
</body>
</html>