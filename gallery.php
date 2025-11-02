<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>گالری 20 مدل BMW - سایزهای متنوع</title>
    <!-- لینک به فایل CSS مربوط به استایل گالری -->
    <link rel="stylesheet" href="./css/gallery.css">
    <!-- آیکون سایت -->
    <link rel="icon" href="./images/Logo/favicon.webp" type="image/x-icon">
</head>
<body>
    <!-- بخش هدر سایت -->
    <header class="header">
        <h1>گالری  BMW</h1>
        <p>مجموعه‌ای از 20 مدل برتر BMW در سایزهای متنوع</p>
    </header>

    <!-- بخش گالری تصاویر -->
    <div class="gallery-container">
        <div class="gallery-grid">
            <?php
            // آرایه مدل‌های BMW شامل نام، سال، قدرت، شتاب و تصویر
            $bmwModels = [
                ['name' => 'BMW X1 ', 'year' => '2024', 'power' => '600 اسب بخار', 'acceleration' => '3.3 ثانیه', 'image' => './images/image1.webp'],
                ['name' => 'BMW X7', 'year' => '2023', 'power' => '523 اسب بخار', 'acceleration' => '4.5 ثانیه', 'image' => './images/image2.webp'],
                ['name' => 'BMW i4', 'year' => '2024', 'power' => '536 اسب بخار', 'acceleration' => '3.7 ثانیه', 'image' => './images/image3.webp'],
                ['name' => 'BMW 3 ', 'year' => '2023', 'power' => '255 اسب بخار', 'acceleration' => '5.6 ثانیه', 'image' => './images/image4.webp'],
                ['name' => 'BMW X5', 'year' => '2024', 'power' => '523 اسب بخار', 'acceleration' => '4.1 ثانیه', 'image' => './images/image5.webp'],
                ['name' => 'BMW X3', 'year' => '2024', 'power' => '523 اسب بخار', 'acceleration' => '4.1 ثانیه', 'image' => './images/image6.webp'],
                ['name' => 'BMW M2', 'year' => '2024', 'power' => '523 اسب بخار', 'acceleration' => '4.1 ثانیه', 'image' => './images/image7.webp'],
                ['name' => 'BMW X4', 'year' => '2024', 'power' => '523 اسب بخار', 'acceleration' => '4.1 ثانیه', 'image' => './images/image8.webp'],
                ['name' => 'BMW IX', 'year' => '2024', 'power' => '523 اسب بخار', 'acceleration' => '4.1 ثانیه', 'image' => './images/image9.webp'],
                ['name' => 'BMW X6', 'year' => '2024', 'power' => '523 اسب بخار', 'acceleration' => '4.1 ثانیه', 'image' => './images/image10.webp'],
                ['name' => 'BMW M2', 'year' => '2024', 'power' => '523 اسب بخار', 'acceleration' => '4.1 ثانیه', 'image' => './images/image11.webp'],
                ['name' => 'BMW Z4', 'year' => '2024', 'power' => '523 اسب بخار', 'acceleration' => '4.1 ثانیه', 'image' => './images/image12.webp'],
                ['name' => 'BMW 2', 'year' => '2024', 'power' => '523 اسب بخار', 'acceleration' => '4.1 ثانیه', 'image' => './images/image13.webp'],
                ['name' => 'BMW 4', 'year' => '2024', 'power' => '523 اسب بخار', 'acceleration' => '4.1 ثانیه', 'image' => './images/image14.webp'],
                ['name' => 'BMW 7', 'year' => '2024', 'power' => '523 اسب بخار', 'acceleration' => '4.1 ثانیه', 'image' => './images/image15.webp'],
                ['name' => 'BMW M4', 'year' => '2024', 'power' => '523 اسب بخار', 'acceleration' => '4.1 ثانیه', 'image' => './images/image16.webp'],
                ['name' => 'BMW X7', 'year' => '2024', 'power' => '523 اسب بخار', 'acceleration' => '4.1 ثانیه', 'image' => './images/image17.webp'],
                ['name' => 'BMW X3', 'year' => '2024', 'power' => '523 اسب بخار', 'acceleration' => '4.1 ثانیه', 'image' => './images/image18.webp'],
                ['name' => 'BMW M3', 'year' => '2024', 'power' => '523 اسب بخار', 'acceleration' => '4.1 ثانیه', 'image' => './images/image19.webp'],
                ['name' => 'BMW M3', 'year' => '2024', 'power' => '523 اسب بخار', 'acceleration' => '4.1 ثانیه', 'image' => './images/image20.webp']
            ];

            // آرایه‌ای از سایزهای مختلف برای تصاویر گالری
            $sizes = [
                'size-square', 'size-square', 'size-square', 'size-square',
                'size-small-rectangle', 'size-small-rectangle', 'size-small-rectangle', 'size-small-rectangle',
                'size-large-rectangle', 'size-large-rectangle',
                '', '', '', '', '', '', '', '', '', ''
            ];

            // تغییر ترتیب سایزها به صورت تصادفی
            shuffle($sizes);

            // حلقه برای نمایش 20 مدل BMW به همراه اطلاعات و تصاویر
            for ($i = 0; $i < 20; $i++) {
                $model = $bmwModels[$i % count($bmwModels)];
                $sizeClass = $sizes[$i];
                
                // نمایش آیتم‌های گالری
                echo '<div class="gallery-item ' . $sizeClass . '">
                        <img src="' . $model['image'] . '" alt="' . $model['name'] . '">
                        <div class="gallery-item-content">
                            <h3 class="gallery-item-title">' . $model['name'] . '</h3>
                            <div class="gallery-item-specs">
                                <span>🏃 ' . $model['acceleration'] . '</span>
                                <span>⚡ ' . $model['power'] . '</span>
                            </div>
                        </div>
                    </div>';
            }
            ?>
        </div>
    </div>

    <!-- بخش لایت‌باکس (نمایش بزرگتر تصویر) -->
    <div class="lightbox">
        <div class="lightbox-content">
            <img src="/placeholder.svg" alt="BMW Model">
        </div>
        <span class="close-lightbox">×</span>
    </div>

    <!-- اسکریپت مربوط به عملکرد گالری و لایت‌باکس -->
    <script src="./javascript/script_page.js"></script>
</body>
</html>
