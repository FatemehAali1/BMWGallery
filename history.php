<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تاریخچه BMW - داستان یک برند افسانه‌ای</title>
    <link rel="stylesheet" href="./css/history.css">
    <link rel="icon" href="./images/Logo/favicon.webp" type="image/x-icon">
</head>
<body>
    <div class="hero">
        <div class="hero-content">
            <h1>تاریخچه BMW</h1>
            <p>بیش از 100 سال نوآوری، کیفیت و عملکرد برتر</p>
        </div>
    </div>

    <div class="container">
        <div class="timeline">
            <div class="timeline-item">
                <div class="timeline-content">
                    <div class="timeline-year">۱۹۱۶</div>
                    <h3 class="timeline-title">تأسیس شرکت</h3>
                    <p class="timeline-text">شرکت BMW (Bayerische Motoren Werke) در مونیخ آلمان تأسیس شد. در ابتدا این شرکت به تولید موتورهای هواپیما می‌پرداخت.</p>
                    <img src="./images/10-1.jpg" alt="تاسیس BMW" class="timeline-image">
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-content">
                    <div class="timeline-year">۱۹۲۳</div>
                    <h3 class="timeline-title">اولین موتورسیکلت</h3>
                    <p class="timeline-text">BMW اولین موتورسیکلت خود، R32، را تولید کرد که با موتور باکسر دو سیلندر خود انقلابی در صنعت موتورسیکلت ایجاد کرد.</p>
                    <img src="./images/1923-BMW-R32-2.jpg" alt="اولین موتورسیکلت BMW" class="timeline-image">
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-content">
                    <div class="timeline-year">۱۹۲۸</div>
                    <h3 class="timeline-title">ورود به صنعت خودرو</h3>
                    <p class="timeline-text">BMW با خرید کارخانه Eisenach، تولید اولین خودروی خود، Dixi، را آغاز کرد که نقطه عطفی در تاریخ این شرکت محسوب می‌شود.</p>
                    <img src="./images/1928-BMW-Dixi-Roadster-Laid-Template-for-Race-Inspired-Affordable-BMW-Two-Seat-Cabrios-at-Zentrum-Museum-in-Spartanburg-4.jpg" alt="اولین خودروی BMW" class="timeline-image">
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-content">
                    <div class="timeline-year">۱۹۵۲</div>
                    <h3 class="timeline-title">دوران طلایی</h3>
                    <p class="timeline-text">پس از جنگ جهانی دوم، BMW با معرفی سری 501 و 502 دوباره به صنعت خودرو بازگشت و دوران جدیدی از موفقیت را آغاز کرد.</p>
                    <img src="./images/28066066588_d0a84ec595_b.jpg" alt="BMW سری 501" class="timeline-image">
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-content">
                    <div class="timeline-year">۱۹۷۲</div>
                    <h3 class="timeline-title">تولد بخش موتوراسپرت</h3>
                    <p class="timeline-text">بخش M (Motorsport) BMW تأسیس شد و اولین خودروی M، BMW M1، در سال 1978 معرفی شد.</p>
                    <img src="./images/th.jpg" alt="BMW M1" class="timeline-image">
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-content">
                    <div class="timeline-year">۲۰۲۴</div>
                    <h3 class="timeline-title">آینده الکتریکی</h3>
                    <p class="timeline-text">BMW با تمرکز بر خودروهای الکتریکی و هیبریدی، پیشتاز در نوآوری و تکنولوژی‌های پایدار است.</p>
                    <img src="./images/bmw_neue-klasse_vision_range_3to2.webp" alt="BMW i4" class="timeline-image">
                </div>
            </div>
        </div>
    </div>

    <script>
        // انیمیشن برای نمایش آیتم‌های تایم‌لاین
        function checkTimeline() {
            const items = document.querySelectorAll('.timeline-item');
            items.forEach(item => {
                const position = item.getBoundingClientRect();
                if(position.top < window.innerHeight - 100) {
                    item.classList.add('visible');
                }
            });
        }

        window.addEventListener('scroll', checkTimeline);
        window.addEventListener('load', checkTimeline);
    </script>
</body>
</html>