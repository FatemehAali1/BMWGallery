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
    <title>بررسی BMW  M8 Competition 2025</title>
   <link rel="stylesheet" href="./css/BMW-BLOG.css">
   <link rel="icon" href="./images/Logo/favicon.webp" type="image/x-icon">
</head>
<body>
 
    <div class="container">
        <h1> BMW M8 کامپتیشن گرن کوپه در یک نگاه</h1>
        
        <p>سیستم اگزوز M اسپرت چه صدایی دارد؟
        اگزوز استاندارد M اسپرت، صدایی قدرتمند و غرش‌آمیز تولید می‌کند که برای رانندگی با عملکرد بالا یا در پیست مناسب است. تن صدای آن به‌صورت پویا بسته به حالت رانندگی بین Efficient، Sport، و Sport+ تغییر می‌کند. در صورتی که به صدایی ملایم‌تر نیاز داشته باشید – مثلاً هنگام رانندگی در یک خیابان آرام – می‌توانید حالت Silent Mode را انتخاب کنید. </p>

        <h2>چه گزینه‌های ترمزی برای M8 کامپتیشن گرن کوپه در دسترس هستند؟</h2>
        <div class="specs">
            <p>بی ام و M8 کامپتیشن گرن کوپه مدل 2025 به‌صورت استاندارد با ترمزهای M اسپرت عرضه می‌شود که شامل کالیپر ثابت 6 پیستونه در جلو و کالیپر شناور تک پیستونه در عقب است. این ترمزها دارای قابلیت خنک‌کاری بهبودیافته و ساختار سبک‌وزن هستند. علاوه بر این، ترمزهای کربن سرامیکی سفارشی نیز در دسترس‌اند که مقاومت در برابر محو شدن، دوام بیشتر و کاهش وزن بیشتری را ارائه می‌دهند.</p>
        </div>

        <h2>آیا پکیج کامپتیشن موجود است؟ </h2>
        <p>تمام مدل‌های بی ام و M8 به‌صورت استاندارد شامل ویژگی‌های پکیج کامپتیشن هستند، که شامل سیستم اگزوز M اسپرت، رینگ‌های 20 اینچی اختصاصی M، تریم مشکی براق (Extended Shadowline Trim)، کمربندهای ایمنی M، و موتور 617 اسب بخاری می‌شود – بدون هیچ هزینه اضافی.</p>

        <h2>ویژگی‌های ایمنی</h2>
        <p>BMW  M8 Competition 2025 مجهز به مجموعه‌ای از ویژگی‌های ایمنی استاندارد است، از جمله:</p>
        <ul>
            <li>هشدار تصادف جلو با کاهش تصادف شهری</li>
            <li>هشدار خروج از خط</li>
            <li>تشخیص نقطه کور فعال</li>
            <li>اطلاعات محدودیت سرعت</li>
        </ul>
        <p>علاوه بر این، بسته Driving Assistance Professional اختیاری شامل سیستم‌های ایمنی بیشتری مانند دستیار تغییر خط با محافظت از برخورد جانبی، دستیار ترافیک گسترده و هشدار ترافیک متقاطع جلو است.</p>

        <h2>محل تولید</h2>
        <p>BMW M8 Competition در کارخانه Spartanburg در ایالت کارولینای جنوبی آمریکا مونتاژ می‌شود.</p>

        <h2>مشخصات فنی</h2>
        <table>
            <tr>
                <th>ویژگی</th>
                <th>مشخصات</th>
            </tr>
            <tr>
                <td>شتاب (0-60 مایل بر ساعت)</td>
                <td>3.0 ثانیه</td>
            </tr>
            <tr>
                <td>ویژگی‌های ایمنی استاندارد</td>
                <td>هشدار برخورد از جلو با کاهش برخورد شهری، هشدار خروج از خط</td>
            </tr>
            <tr>
                <td>قدرت موتور</td>
                <td>617 اسب بخار</td>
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
        <p>بی ام و M8 کامپتیشن گرن کوپه به‌صورت استاندارد با مجموعه‌ای از ویژگی‌های ایمنی مانند هشدار برخورد از جلو با کاهش برخورد شهری و هشدار خروج از خط عرضه می‌شود. علاوه بر این، پکیج حرفه‌ای کمک‌راننده (Driving Assistance Professional Package) نیز موجود است که ویژگی‌های بیشتری را اضافه می‌کند، از جمله کروز کنترل فعال با قابلیت توقف و حرکت (Stop & Go)، دستیار حفظ مسیر فعال با جلوگیری از برخورد جانبی، دستیار رانندگی در ترافیک برای بزرگراه‌های محدود، و هشدار برخورد از جلو با تشخیص ترافیک متقاطع.</p>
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