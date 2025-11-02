<!DOCTYPE html>
<html dir="rtl" lang="fa">
<head> 
    <meta charset="UTF-8">
    <title>مدل های BMW</title>
 
    <link rel="stylesheet" href="./css/style_page.css">
    <link rel="stylesheet" href="./css/menu_style.css">
    <link rel="icon" href="./images/Logo/favicon.webp" type="image/x-icon">
</head>
<body>

  <?php include './menu_header.php'; ?>

    <header class="header">
        <div class="container">
            <div class="nav-wrapper">
                <h1 class="title">تمام مدل های BMW</h1>
                <nav>
                    <ul class="nav-menu">
                        <li><a href="#all" class="nav-link1 active" data-section="all">همه</a></li>
                        <li><a href="#suv" class="nav-link1" data-section="suv">شاسی بلند</a></li>
                        <li><a href="#sedan" class="nav-link1" data-section="sedan">سدان</a></li>
                        <li><a href="#coupe" class="nav-link1" data-section="coupe">کوپه</a></li>
                        <li><a href="#convertible" class="nav-link1" data-section="convertible">کروک</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <div id="all" class="content-section active">
        <main>
            <div class="container">
                <h2 class="main-title">تمام مدل های خودرو</h2>
            </div>
            <section class="section-header">
                <div class="container">
                    <div class="section-subtitle">خودروی مناسب هر ماجراجویی</div>
                    <h2 class="section-title">شاسی بلند</h2>
                    <p class="section-description">
                        خودروهای چند منظوره مناسب برای جاده‌های باز و مسیرهای کشف نشده.
                    </p>
                </div>
            </section>

        </main>

        <section class="product-section">
            <div class="product-container">
                <div class="product-image">
                    <div class="product-model">X6 M</div>
                    <img src="./images/X6 M SUV.png" alt="X6 M SUV">
                </div>
                <div class="product-info">
                    <h3 class="product-title">X6 M SUV</h3>
                    <p class="product-description">شاسی‌بلند قدرتمندی که با عملکردی درخشان و الهام‌گرفته از M به اوج رسیده است.</p>
                    <div class="product-price">
                         قیمت: 20 میلیارد تومان
                    </div>
                   <a href="./BMW X6 M Competition 2025.php"><button class="buy-button" onclick="handlePurchase()">بازدید خودرو </button></a> 
                </div>
            </div>
        </section>
        <hr>
        <main>
            <section class="section-header">
                <div class="container">
                    <div class="section-subtitle">معیارهای برتر خط تولید BMW</div>
                    <h2 class="section-title">سدان</h2>
                    <p class="section-description">
                    طراحی بی‌نظیر و عملکردی استثنایی برای خانواده‌ها و علاقه‌مندان به رانندگی.
                    </p>
                </div>
            </section>
        </main>

        <section class="product-section">
            <div class="product-container">
                <div class="product-image">
                    <div class="product-model">M8 </div>
                    <img src="./images/M8 Sedan.png" alt="M8 Sedan">
                </div>
                <div class="product-info">
                    <h3 class="product-title">M8 Sedan</h3>
                    <p class="product-description">برترین سدانM، یک شاهکار بی‌نظیر در جاده و پیست.</p>
                    <div class="product-price">
                    قیمت: 15 میلیارد تومان
                    </div>
                    
                    <a href="./BMW M8 Gran Sedan.php"><button class="buy-button" onclick="handlePurchase()">بازدید خودرو</button></a>
                </div>
            </div>
        </section>
        <hr>
        <main>
            <section class="section-header">
                <div class="container">
                    <div class="section-subtitle">جمع‌وجورتر، آزادتر</div>
                    <h2 class="section-title">کوپه</h2>
                    <p class="section-description">
                    ترکیب کمال و تعادل: کوپه‌های BMW، ساخته‌شده برای شیفتگان واقعی رانندگی.
                    </p>
                </div>
            </section>
        </main>

        <section class="product-section">
            <!-- محتوای مربوط به کوپه -->
            <div class="product-container">
                <div class="product-image">
                    <div class="product-model">M2 </div>
                    <img src="./images/M2 Coupe.png" alt="M2 Coupe">
                </div>
                <div class="product-info">
                    <h3 class="product-title">M2 Coupe</h3>
                    <p class="product-description">تجلی  قدرت در قالب یک کوپه اسپرت.</p>
                    <div class="product-price">
                    قیمت: 17 میلیارد تومان
                    </div>
                    <a href="./BMW M2 Coupe.php"><button class="buy-button" onclick="handlePurchase()">بازدید خودرو</button></a> 

                </div>
            </div>
        </section>
        <hr>
        <main>
            <section class="section-header">
                <div class="container">
                    <div class="section-subtitle">آزادی‌ای که می‌توان آن را احساس کرد</div>
                    <h2 class="section-title">کروک</h2>
                    <p class="section-description">
                    کلاس خودروهایی پویا و شیک که شما را به افق دعوت می‌کنند.
                    </p>
                </div>
            </section>
        </main>

        <section class="product-section">
        <div class="product-container">
                <div class="product-image">
                    <div class="product-model">M4  </div>
                    <img src="./images/M4 Convertible.png" alt="M4 Competition Convertible">
                </div>
                <div class="product-info">
                    <h3 class="product-title">M4 Convertible</h3>
                    <p class="product-description">M4 قدرتمند با سقف جمع‌شونده سفارشی و موتوری با عملکرد بالا.</p>
                    <div class="product-price">
                    قیمت: 18 میلیارد تومان
                    </div>
                    <a href="./BMW M4 Competition Convertible.php"><button class="buy-button" onclick="handlePurchase()">بازدید خودرو </button></a>
                </div>
            </div>
            <!-- محتوای مربوط به کروک -->
        </section>

    </div>

    <div id="suv" class="content-section">
        <main>
            <section class="section-header">
                <div class="container">
                    <div class="section-subtitle">خودروی مناسب هر ماجراجویی</div>
                    <h2 class="section-title">شاسی بلند</h2>
                    <p class="section-description">
                        خودروهای چند منظوره مناسب برای جاده‌های باز و مسیرهای کشف نشده.
                    </p>
                </div>
            </section>
        </main>

        <section class="product-section">
            <!-- محتوای مربوط به شاسی بلند -->
            <div class="product-container">
                <div class="product-image">
                    <div class="product-model">X6 M</div>
                    <img src="./images/X6 M SUV.png" alt="X6 M SUV">
                </div>
                <div class="product-info">
                    <h3 class="product-title">X6 M SUV</h3>
                    <p class="product-description">شاسی‌بلند قدرتمندی که با عملکردی درخشان و الهام‌گرفته از M به اوج رسیده است.</p>
                    <div class="product-price">
                    قیمت: 20 میلیارد تومان
                    </div>
                    <a href="./BMW X6 M Competition 2025.php"><button class="buy-button" onclick="handlePurchase()">بازدید خودرو</button></a> 
                </div>
            </div>
        </section>
    </div>

    <div id="sedan" class="content-section">
        <main>
            <section class="section-header">
                <div class="container">
                    <div class="section-subtitle">معیارهای برتر خط تولید BMW</div>
                    <h2 class="section-title">سدان</h2>
                    <p class="section-description">
                    طراحی بی‌نظیر و عملکردی استثنایی برای خانواده‌ها و علاقه‌مندان به رانندگی.
                    </p>
                </div>
            </section>
        </main>

        <section class="product-section">
            <div class="product-container">
                <div class="product-image">
                    <div class="product-model">M8 </div>
                    <img src="./images/M8 Sedan.png" alt="M8 Sedan">
                </div>
                <div class="product-info">
                    <h3 class="product-title">M8 Sedan</h3>
                    <p class="product-description">برترین سدانM، یک شاهکار بی‌نظیر در جاده و پیست.</p>
                    <div class="product-price">
                    قیمت: 15 میلیارد تومان
                    </div>
                    <a href="./BMW M8 Gran Sedan.php"><button class="buy-button" onclick="handlePurchase()">بازدید خودرو </button></a>
                </div>
            </div>
        </section>
    </div>

    <div id="coupe" class="content-section">
        <main>
            <section class="section-header">
                <div class="container">
                    <div class="section-subtitle">جمع‌وجورتر، آزادتر</div>
                    <h2 class="section-title">کوپه</h2>
                    <p class="section-description">
                    ترکیب کمال و تعادل: کوپه‌های BMW، ساخته‌شده برای شیفتگان واقعی رانندگی.
                    </p>
                </div>
            </section>
        </main>

        <section class="product-section">
            <!-- محتوای مربوط به کوپه -->
            <div class="product-container">
                <div class="product-image">
                    <div class="product-model">M2 </div>
                    <img src="./images/M2 Coupe.png" alt="M2 Coupe">
                </div>
                <div class="product-info">
                    <h3 class="product-title">M2 Coupe</h3>
                    <p class="product-description">تجلی  قدرت در قالب یک کوپه اسپرت.</p>
                    <div class="product-price">
                    قیمت: 17 میلیارد تومان
                    </div>
                    <a href="./BMW M2 Coupe.php"><button class="buy-button" onclick="handlePurchase()">بازدید خودرو </button></a>
                </div>
            </div>
        </section>
    </div>

    <div id="convertible" class="content-section">
        <main>
            <section class="section-header">
                <div class="container">
                    <div class="section-subtitle">آزادی‌ای که می‌توان آن را احساس کرد</div>
                    <h2 class="section-title">کروک</h2>
                    <p class="section-description">
                    کلاس خودروهایی پویا و شیک که شما را به افق دعوت می‌کنند.
                    </p>
                </div>
            </section>
        </main>

        <section class="product-section">
        <div class="product-container">
                <div class="product-image">
                    <div class="product-model">M4  </div>
                    <img src="./images/M4 Convertible.png" alt="M4 Competition Convertible">
                </div>
                <div class="product-info">
                    <h3 class="product-title">M4 Convertible</h3>
                    <p class="product-description">M4 قدرتمند با سقف جمع‌شونده سفارشی و موتوری با عملکرد بالا.</p>
                    <div class="product-price">
                    قیمت: 18 میلیارد تومان
                    </div>
                    <a href="./BMW M4 Competition Convertible.php"><button class="buy-button" onclick="handlePurchase()">بازدید خودرو </button></a>
                </div>
            </div>
            <!-- محتوای مربوط به کروک -->
        </section>
    </div>

    <script src="./javascript/script_page.js"></script>
</body>
</html>