const video = document.getElementById('myVideo'); // گرفتن عنصر ویدیو
const playPauseBtn = document.getElementById('playPauseBtn'); // گرفتن دکمه پخش/توقف
const centerPlayBtn = document.getElementById('centerPlayBtn'); // گرفتن دکمه پخش در وسط ویدیو
const muteBtn = document.getElementById('muteBtn'); // گرفتن دکمه بی‌صدا
const fullscreenBtn = document.getElementById('fullscreenBtn'); // گرفتن دکمه تمام صفحه
const volumeSlider = document.getElementById('volumeSlider'); // گرفتن اسلایدر حجم صدا
const progressBar = document.getElementById('progressBar'); // گرفتن نوار پیشرفت
const progress = document.getElementById('progress'); // گرفتن بخش نوار پیشرفت که برای نمایش درصد استفاده می‌شود
const currentTimeSpan = document.getElementById('currentTime'); // گرفتن بخش نمایش زمان جاری
const durationSpan = document.getElementById('duration'); // گرفتن بخش نمایش مدت زمان کل ویدیو

// تابع برای پخش/توقف ویدیو
function togglePlay() {
    if (video.paused) {
        video.play().catch(e => console.error("Error playing video:", e)); // پخش ویدیو
        playPauseBtn.textContent = '⏸'; // تغییر متن دکمه به توقف
        centerPlayBtn.style.display = 'none'; // مخفی کردن دکمه پخش در وسط ویدیو
    } else {
        video.pause(); // توقف ویدیو
        playPauseBtn.textContent = '▶'; // تغییر متن دکمه به پخش
        centerPlayBtn.style.display = 'flex'; // نمایش دکمه پخش در وسط ویدیو
    }
}

// تابع برای فرمت کردن زمان
function formatTime(seconds) {
    const minutes = Math.floor(seconds / 60); // تبدیل ثانیه به دقیقه
    seconds = Math.floor(seconds % 60); // گرفتن باقی‌مانده ثانیه
    return `${minutes}:${seconds.toString().padStart(2, '0')}`; // فرمت کردن زمان به شکل دقیقه:ثانیه
}

// تابع برای بروزرسانی نوار پیشرفت
function updateProgress() {
    const percentage = (video.currentTime / video.duration) * 100; // محاسبه درصد پیشرفت ویدیو
    progress.style.width = percentage + '%'; // تنظیم عرض نوار پیشرفت
    currentTimeSpan.textContent = formatTime(video.currentTime); // نمایش زمان جاری ویدیو
}

// نمایش مدت زمان ویدیو
video.addEventListener('loadedmetadata', () => {
    durationSpan.textContent = formatTime(video.duration); // نمایش مدت زمان کل ویدیو
});

// کلیک روی نوار پیشرفت
progressBar.addEventListener('click', (e) => {
    const pos = (e.pageX - progressBar.offsetLeft) / progressBar.offsetWidth; // محاسبه درصد از محل کلیک شده
    video.currentTime = pos * video.duration; // تنظیم زمان جاری ویدیو
});

// کنترل صدا
volumeSlider.addEventListener('input', (e) => {
    video.volume = e.target.value; // تنظیم حجم صدا
    muteBtn.textContent = e.target.value === '0' ? '🔇' : '🔊'; // تغییر آیکن دکمه بی‌صدا
});

// تغییر وضعیت بی‌صدا
muteBtn.addEventListener('click', () => {
    video.muted = !video.muted; // تغییر وضعیت بی‌صدا
    muteBtn.textContent = video.muted ? '🔇' : '🔊'; // تغییر آیکن دکمه بی‌صدا
    volumeSlider.value = video.muted ? 0 : video.volume; // تنظیم اسلایدر حجم صدا
});

// تمام صفحه
fullscreenBtn.addEventListener('click', () => {
    if (!document.fullscreenElement) {
        video.requestFullscreen().catch(e => console.error("Error attempting to enable full-screen mode:", e)); // درخواست تمام صفحه
    } else {
        document.exitFullscreen(); // خروج از تمام صفحه
    }
});

// مخفی کردن دکمه پخش در وسط وقتی ویدیو شروع به پخش می‌کند
video.addEventListener('play', () => {
    centerPlayBtn.style.display = 'none'; // مخفی کردن دکمه پخش در وسط
    playPauseBtn.textContent = '⏸'; // تغییر متن دکمه به توقف
});

video.addEventListener('pause', () => {
    centerPlayBtn.style.display = 'flex'; // نمایش دکمه پخش در وسط وقتی ویدیو متوقف می‌شود
    playPauseBtn.textContent = '▶'; // تغییر متن دکمه به پخش
});

// رویدادهای کلیک روی دکمه‌های پخش
playPauseBtn.addEventListener('click', togglePlay); // کلیک دکمه پخش/توقف
centerPlayBtn.addEventListener('click', togglePlay); // کلیک دکمه پخش وسط
video.addEventListener('click', togglePlay); // کلیک روی ویدیو برای پخش/توقف
video.addEventListener('timeupdate', updateProgress); // بروزرسانی نوار پیشرفت

// مدیریت خطا در ویدیو
video.addEventListener('error', (e) => {
    console.error("Video error:", e); // نمایش خطا در کنسول
    alert("خطا در بارگذاری ویدیو. لطفاً صفحه را رفرش کنید یا بعداً دوباره امتحان کنید."); // نمایش پیام خطا برای کاربر
});
