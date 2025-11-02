document.addEventListener('DOMContentLoaded', function() {
    const navLinks = document.querySelectorAll('.nav-link1'); // گرفتن تمام لینک‌های ناوبری
    const contentSections = document.querySelectorAll('.content-section'); // گرفتن تمام بخش‌های محتوا

    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault(); // جلوگیری از عملکرد پیش‌فرض لینک (رفتن به آدرس جدید)
            
            // حذف کلاس active از همه لینک‌ها
            navLinks.forEach(l => l.classList.remove('active'));
            
            // اضافه کردن کلاس active به لینک کلیک شده
            this.classList.add('active');
            
            // مخفی کردن همه بخش‌ها
            contentSections.forEach(section => {
                section.classList.remove('active');
            });
            
            // نمایش بخش مورد نظر
            const targetSectionId = this.getAttribute('data-section');
            const targetSection = document.getElementById(targetSectionId);
            if (targetSection) {
                targetSection.classList.add('active');
            }

            // اسکرول به بالای صفحه
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    });
});

document.addEventListener('DOMContentLoaded', function() {
    // Smooth Scroll (اسکرول نرم)
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault(); // جلوگیری از رفتار پیش‌فرض
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth' // اسکرول به بخش مورد نظر با حرکت نرم
            });
        });
    });

    // Parallax Effect for Hero Section (افکت پارالاکس برای بخش هرو)
    window.addEventListener('scroll', function() {
        const hero = document.querySelector('.hero'); // گرفتن بخش hero
        const scrolled = window.pageYOffset; // مقدار اسکرول
        hero.style.backgroundPositionY = scrolled * 0.5 + 'px'; // تغییر موقعیت پس‌زمینه بخش hero به میزان اسکرول
    });

    // Image Gallery Modal (مدال گالری تصاویر)
    const galleryImages = document.querySelectorAll('.gallery-grid img'); // گرفتن تمام تصاویر گالری
    galleryImages.forEach(img => {
        img.addEventListener('click', function() {
            const modal = document.createElement('div'); // ایجاد عنصر مدال
            modal.classList.add('modal'); // اضافه کردن کلاس برای مدال
            modal.innerHTML = `
                <div class="modal-content">
                    <span class="close">&times;</span>
                    <img src="${this.src}" alt="${this.alt}">
                </div>
            `;
            document.body.appendChild(modal); // افزودن مدال به بدنه صفحه

            // بستن مدال با کلیک روی دکمه بستن
            modal.querySelector('.close').addEventListener('click', () => {
                modal.remove();
            });
        });
    });

    // Stats Counter Animation (انیمیشن شمارنده آمار)
    const stats = document.querySelectorAll('.stat-item h3'); // گرفتن تمام شمارنده‌ها
    const observerOptions = {
        threshold: 0.5 // فعال شدن انیمیشن زمانی که 50% عنصر در دید باشد
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const target = entry.target;
                const value = parseFloat(target.textContent); // مقدار نهایی شمارنده
                animateValue(target, 0, value, 2000); // اجرای انیمیشن
                observer.unobserve(target); // متوقف کردن مشاهده بعد از انیمیشن
            }
        });
    }, observerOptions);

    stats.forEach(stat => observer.observe(stat)); // مشاهده تمام شمارنده‌ها

    function animateValue(obj, start, end, duration) {
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            obj.innerHTML = Math.floor(progress * (end - start) + start); // بروزرسانی مقدار
            if (progress < 1) {
                window.requestAnimationFrame(step); // درخواست فریم بعدی برای انیمیشن
            }
        };
        window.requestAnimationFrame(step); // شروع انیمیشن
    }
});

// Intersection Observer for animations (مشاهده تقاطع برای انیمیشن‌ها)
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = 1; // تغییر شفافیت به 1 زمانی که عنصر در دید است
        }
    });
}, { threshold: 0.1 }); // فعال شدن زمانی که 10% از عنصر در دید باشد

document.querySelectorAll('.highlight-card, .performance-stat, .feature-content').forEach((el) => {
    observer.observe(el); // مشاهده تمام عناصری که باید انیمیشن بگیرند
});

document.addEventListener('DOMContentLoaded', function() {
    const galleryItems = document.querySelectorAll('.gallery-item'); // گرفتن تمام آیتم‌های گالری
    const lightbox = document.querySelector('.lightbox'); // گرفتن بخش لایت باکس
    const lightboxImg = lightbox.querySelector('img'); // گرفتن تصویر در لایت باکس
    const closeLightbox = document.querySelector('.close-lightbox'); // گرفتن دکمه بستن لایت باکس

    galleryItems.forEach(item => {
        item.addEventListener('click', function() {
            const imgSrc = this.querySelector('img').src; // گرفتن آدرس تصویر
            lightboxImg.src = imgSrc; // تغییر تصویر در لایت باکس
            lightbox.style.display = 'flex'; // نمایش لایت باکس
        });
    });

    // بستن لایت باکس با کلیک روی دکمه بستن
    closeLightbox.addEventListener('click', () => {
        lightbox.style.display = 'none'; // مخفی کردن لایت باکس
    });

    // بستن لایت باکس با کلیک خارج از تصویر
    lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox) {
            lightbox.style.display = 'none'; // مخفی کردن لایت باکس
        }
    });
});
