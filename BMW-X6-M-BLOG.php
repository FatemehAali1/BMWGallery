<?php
// اتصال به پایگاه داده
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bmw_blog";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// افزودن نظر جدید
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $comment = $conn->real_escape_string($_POST['comment']);
    
    $sql = "INSERT INTO comments (name, comment) VALUES ('$name', '$comment')";
    if ($conn->query($sql) === TRUE) {
        // نمایش پیام با جاوا اسکریپت
        echo '<script>alert("نظر شما ثبت شد");</script>';
        // هدایت کاربر به همان صفحه با جاوا اسکریپت
        echo '<script>window.location.href = "' . $_SERVER['PHP_SELF'] . '";</script>';
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// دریافت نظرات
$sql = "SELECT * FROM comments ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بررسی BMW X6 M Competition 2025</title>
   <link rel="stylesheet" href="./css/BMW-BLOG.css">
   <link rel="icon" href="./images/Logo/favicon.webp" type="image/x-icon">
</head>
<body>
 
    <div class="container">
        <h1>بررسی جامع BMW X6 M Competition 2025</h1>
        
        <p>BMW X6 M Competition 2025 یکی از برجسته‌ترین خودروهای اسپرت لوکس در بازار است. این خودرو با ترکیبی از قدرت خیره‌کننده، طراحی چشم‌نواز و تکنولوژی پیشرفته، تجربه‌ای منحصر به فرد را برای رانندگان فراهم می‌کند.</p>

        <h2>مشخصات کلیدی</h2>
        <div class="specs">
            <p>موتور X6 M Competition یک شاهکار مهندسی است. این خودرو مجهز به موتور V8 توربوشارژ دوقلو 4.4 لیتری BMW M TwinPower با فناوری هیبرید خفیف 48 ولت است که قدرتی معادل 617 اسب بخار تولید می‌کند. این قدرت خیره‌کننده باعث می‌شود X6 M Competition بتواند در عرض تنها 3.7 ثانیه از 0 به 60 مایل بر ساعت (حدود 96 کیلومتر بر ساعت) برسد و حداکثر سرعت آن به 155 مایل بر ساعت (حدود 249 کیلومتر بر ساعت) محدود شده است.</p>
        </div>

        <h2>تفاوت با مدل استاندارد X6</h2>
        <p>مدل M Competition نسبت به X6 استاندارد، تفاوت‌های قابل توجهی دارد. این تفاوت‌ها شامل طراحی خاص صندلی‌ها، سیستم اگزوز، سیستم تعلیق، فرمان، چرخ‌ها و آیرودینامیک است که همگی با هدف بهبود عملکرد طراحی شده‌اند. قدرت موتور V8 توربوشارژ دوقلو 4.4 لیتری با فناوری هیبرید خفیف 48 ولت، نشان‌دهنده تمرکز ویژه بر روی عملکرد در این مدل است.</p>

        <h2>ویژگی‌های ایمنی</h2>
        <p>BMW X6 M Competition 2025 مجهز به مجموعه‌ای از ویژگی‌های ایمنی استاندارد است، از جمله:</p>
        <ul>
            <li>هشدار تصادف جلو با کاهش تصادف شهری</li>
            <li>هشدار خروج از خط</li>
            <li>تشخیص نقطه کور فعال</li>
            <li>اطلاعات محدودیت سرعت</li>
        </ul>
        <p>علاوه بر این، بسته Driving Assistance Professional اختیاری شامل سیستم‌های ایمنی بیشتری مانند دستیار تغییر خط با محافظت از برخورد جانبی، دستیار ترافیک گسترده و هشدار ترافیک متقاطع جلو است.</p>

        <h2>محل تولید</h2>
        <p>BMW X6 M Competition در کارخانه Spartanburg در ایالت کارولینای جنوبی آمریکا مونتاژ می‌شود.</p>

        <h2>مشخصات فنی</h2>
        <table>
            <tr>
                <th>ویژگی</th>
                <th>مشخصات</th>
            </tr>
            <tr>
                <td>موتور</td>
                <td>V8 توربوشارژ دوقلو 4.4 لیتری</td>
            </tr>
            <tr>
                <td>قدرت</td>
                <td>617 اسب بخار</td>
            </tr>
            <tr>
                <td>شتاب 0 تا 96 کیلومتر</td>
                <td>3.7 ثانیه</td>
            </tr>
            <tr>
                <td>حداکثر سرعت</td>
                <td>249 کیلومتر بر ساعت</td>
            </tr>
            <tr>
                <td>مصرف سوخت (شهر/بزرگراه)</td>
                <td>13/18 مایل بر گالن</td>
            </tr>
        </table>

        <h2>نتیجه‌گیری</h2>
        <p>BMW X6 M Competition 2025 ترکیبی خیره‌کننده از لوکس بودن و عملکرد بالا را ارائه می‌دهد. این خودرو با قدرت فوق‌العاده، طراحی چشم‌نواز و تکنولوژی پیشرفته، انتخابی عالی برای افرادی است که به دنبال یک SUV اسپرت و لوکس هستند. اگرچه مصرف سوخت آن ممکن است برای برخی نگران‌کننده باشد، اما برای کسانی که به دنبال تجربه رانندگی هیجان‌انگیز و منحصر به فرد هستند، X6 M Competition یک گزینه بی‌نظیر است.</p>
    </div>
    <h2 style="margin: 20px;">نظرات</h2>
        <div class="comment-form">
            <form method="post" action="">
                <input type="text" name="name" placeholder="نام شما" required>
                <textarea name="comment" placeholder="نظر شما" required></textarea>
                <button type="submit">ارسال نظر</button>
            </form>
        </div>

        <div class="comments">
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<div class='comment'>";
                    echo "<strong>" . htmlspecialchars($row['name']) . "</strong> گفت:";
                    echo "<p>" . htmlspecialchars($row['comment']) . "</p>";
                    echo "<small>" . $row['created_at'] . "</small>";
                    echo "</div>";
                }
            } else {
                echo "هنوز نظری ثبت نشده است.";
            }

            ?>

            
        </div>
    </div>
</body>
</html>

<?php
$conn->close();
?>