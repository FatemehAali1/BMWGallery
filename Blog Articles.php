<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Articles</title>
    <link rel="stylesheet" href="./css/menu_style.css">
    <link rel="stylesheet" href="./css/Blog Articles.css">
    
    <link rel="icon" href="./images/Logo/favicon.webp" type="image/x-icon">
</head>
<body>

    <?php include './menu_header.php'; ?>

    <div class="container">
        <div class="articles-grid">
            <!-- Article 1 -->
          <a href="./BMW-X6-M-BLOG.php">  <article class="article-card">
                <img src="./images/bmw-m-series-x6-m-sp-desktop.jpg.asset.1675124100814.jpg" alt="BMW X6 M" class="article-image">
                <div class="article-content">
                    <span class="category">BMW X6 M</span>
                    <h2 class="article-title">بررسی  کلی BMW X6 M Competition 2025 </h2>
                    <div class="article-meta">
                        <span class="author">ادمین سایت</span>
                        <span class="date"> • February 20, 2025</span>
                    </div>
                </div>
            </article>
                    </a>
            <!-- Article 2 -->
            <a href="./BMW--M8-BLOG.php"><article class="article-card">
                <img src="./images/BMW-MY25-8Series-M8-GranCoupe-Overview-Hero-Desktop.webp" alt="BMW  M8" class="article-image">
                <div class="article-content">
                    <span class="category">BMW  M8</span>
                    <h2 class="article-title"> در یک نگاه BMW M8 Competition 2025</h2>
                    <div class="article-meta">
                        <span class="author">ادمین سایت</span>
                        <span class="date"> • February 18, 2025</span>
                    </div>
                </div>
            </article>
            </a>
            <!-- Article 3 -->
             <a href="./BMW-M2-BLOG .php">
            <article class="article-card">
                <img src="./images/BMW-MY25-M2-Overview-FMA-Desktop-v2.webp" alt="BMW M2 " class="article-image">
                <div class="article-content">
                    <span class="category">BMW M2 </span>
                    <h2 class="article-title">نمای کلی از BMW M2 Competition 2025 </h2>
                    <div class="article-meta">
                        <span class="author">ادمین سایت</span>
                        <span class="date"> • February 15, 2025</span>
                    </div>
                </div>
            </article>
            </a>
        </div>
    </div>

    <script>
        // Add hover effect animation
        document.querySelectorAll('.article-card').forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.style.transform = 'translateY(-5px)';
            });
            
            card.addEventListener('mouseleave', () => {
                card.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html>