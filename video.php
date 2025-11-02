<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پخش کننده ویدئو</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
<div class="video-container">
        <video id="myVideo" poster="./images/bmw-m8-coupe-onepager-sp-desktop.jpg.asset.1642518221018.jpg">
            <source src="./images/VID_20250220_220730_610.mp4" type="video/mp4">
            مرورگر شما از پخش ویدئو پشتیبانی نمی‌کند.
        </video>
        
        <button type="button" class="play-button" id="centerPlayBtn">
            <svg viewBox="0 0 24 24">
                <path d="M8 5v14l11-7z"/>
            </svg>
        </button>

        <div class="progress-bar" id="progressBar">
            <div class="progress" id="progress"></div>
        </div>

        <div class="custom-controls">
            <div class="left-controls">
                <button type="button" class="control-btn" id="fullscreenBtn">⛶</button>
                <div class="volume-container">
                    <button type="button" class="control-btn" id="muteBtn">🔊</button>
                    <input type="range" class="volume-slider" id="volumeSlider" min="0" max="1" step="0.1" value="1">
                </div>
            </div>

            <div class="right-controls">
                                <span class="time">
                    <span id="duration">0:00</span>   /         
                    <span id="currentTime">0:00</span>  
                    
                </span>
                <button type="button" class="control-btn" id="playPauseBtn">▶</button>

            </div>
        </div>
    </div>

    <script src="./javascript/video.js"></script>
</body>
</html>