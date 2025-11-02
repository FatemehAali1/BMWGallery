document.addEventListener('DOMContentLoaded', function() {
    const slides = document.querySelectorAll('.slide'); // گرفتن تمام اسلایدها
    const dots = document.querySelectorAll('.dot'); // گرفتن تمام دات‌ها (نقطه‌ها)
    const prevBtn = document.querySelector('.prev-btn'); // گرفتن دکمه قبلی
    const nextBtn = document.querySelector('.next-btn'); // گرفتن دکمه بعدی
    let currentSlide = 0; // شماره اسلاید فعلی

    // تابعی برای نمایش اسلاید مشخص
    function showSlide(n) {
        slides.forEach(slide => slide.classList.remove('active')); // حذف کلاس active از تمام اسلایدها
        dots.forEach(dot => dot.classList.remove('active')); // حذف کلاس active از تمام دات‌ها
        
        currentSlide = (n + slides.length) % slides.length; // محاسبه شماره اسلاید بعدی با در نظر گرفتن چرخش
        slides[currentSlide].classList.add('active'); // اضافه کردن کلاس active به اسلاید فعلی
        dots[currentSlide].classList.add('active'); // اضافه کردن کلاس active به دات فعلی
    }

    // تابعی برای رفتن به اسلاید بعدی
    function nextSlide() {
        showSlide(currentSlide + 1); // نمایش اسلاید بعدی
    }

    // تابعی برای رفتن به اسلاید قبلی
    function prevSlide() {
        showSlide(currentSlide - 1); // نمایش اسلاید قبلی
    }

    // رویداد کلیک برای دکمه قبلی
    prevBtn.addEventListener('click', prevSlide);
    // رویداد کلیک برای دکمه بعدی
    nextBtn.addEventListener('click', nextSlide);

    // رویداد کلیک برای دات‌ها
    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => showSlide(index)); // نمایش اسلاید مرتبط با دات
    });

    // تغییر خودکار اسلایدها هر ۵ ثانیه
    setInterval(nextSlide, 5000);
});

// توابع برای نمایش و مخفی کردن مدل‌ها
function showLogin() {
    document.getElementById('loginModel').style.display = 'flex'; // نمایش مدل لاگین
}

function hideLogin() {
    document.getElementById('loginModel').style.display = 'none'; // مخفی کردن مدل لاگین
}

function showRegister() {
    document.getElementById('registerModel').style.display = 'flex'; // نمایش مدل ثبت‌نام
}

function hideRegister() {
    document.getElementById('registerModel').style.display = 'none'; // مخفی کردن مدل ثبت‌نام
}

// بستن مدل با کلیک خارج از آن
window.onclick = function(event) {
    if (event.target.classList.contains('model')) {
        event.target.style.display = 'none'; // مخفی کردن مدل در صورت کلیک خارج از آن
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // انیمیشن ورود کارت‌ها
    const cards = document.querySelectorAll('.service-card'); // گرفتن تمام کارت‌ها
    
    cards.forEach((card, index) => {
        card.style.opacity = '0'; // تنظیم شفافیت کارت به صفر
        card.style.transform = 'translateY(20px)'; // انتقال کارت به پایین
        setTimeout(() => {
            card.style.transition = 'opacity 0.5s ease, transform 0.5s ease'; // انیمیشن برای شفافیت و حرکت کارت
            card.style.opacity = '1'; // شفافیت کارت را به ۱ می‌رسد
            card.style.transform = 'translateY(0)'; // کارت به حالت اولیه برگشت
        }, 100 * index); // هر کارت با تاخیر خاص خود وارد می‌شود
    });

    // انیمیشن hover برای کارت‌ها
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)'; // حرکت کارت به بالا زمانی که موس روی آن است
        });

        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)'; // بازگشت کارت به موقعیت اولیه زمانی که موس از روی آن برود
        });
    });
});
