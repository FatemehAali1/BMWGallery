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
    <title> نمای کلی از BMW M2 Coupe 2025</title>
   <link rel="stylesheet" href="./css/BMW-BLOG.css">
   <link rel="icon" href="./images/Logo/favicon.webp" type="image/x-icon">
</head>
<body>
 
    <div class="container">
        <h1> نمای کلی از BMW M2 Coupe 2025</h1>
        
      <P>شتاب 0 تا 60 مایل بر ساعت
      بی ام و M2 کوپه با گیربکس ۸ سرعته M اسپرت اتوماتیک، شتاب 0 تا 60 مایل بر ساعت را در ۳.۹ ثانیه طی می‌کند. با گیربکس ۶ سرعته دستی استاندارد، این زمان ۴.۱ ثانیه است. نوع موتور بی ام و M2
      بی ام و M2 دارای موتور ۳.۰ لیتری BMW M TwinPower Turbo شش سیلندر خطی است.</P>

       <h2>رنگ‌های موجود برای BMW M2 مدل 2025</h2>
        <div class="specs">
            <ul>
                <li>Sao Paulo Yellow</li>
                <li>Portimao Blue Metallic</li>
                <li>Skyscraper Grey Metallic</li>
                <li>Vegas Red Metallic</li>
                <li>BMW Individual Voodoo Blue</li>

            </ul>
        </div>

       <h2>گیربکس‌های موجود برای BMW M2 مدل 2025</h2>
       <p>
       M2 کوپه به‌صورت استاندارد دارای گیربکس ۶ سرعته دستی است و گزینه گیربکس ۸ سرعته M اسپرت اتوماتیک نیز در دسترس است.
       </p>
       <h2> ظرفیت بار بی ام و M2</h2>
        <p> بی ام و M2 کوپه ۲۰۲۵ دارای ظرفیت بار ۱۳.۸ فوت مکعب است. صندلی‌های عقب تا شونده امکان افزایش فضای بار را فراهم می‌کنند؛ برای آزاد کردن تکیه‌گاه صندلی عقب، کافی است اهرم موجود در قسمت بار را بکشید.</p>

        <h2>ویژگی‌های ایمنی BMW M2</h2>
        <p> بی ام و M2 کوپه مجهز به دستیار رانندگی فعال به‌صورت استاندارد است که شامل موارد زیر می‌شود:</p>
        <ul>
            <li>هشدار خروج از خط</li>       
            <li>تشخیص نقطه کور فعال</li>
            <li>دستیار حفظ مسیر فعال</li>
        </ul>
        <p>علاوه بر این، بسته Driving Assistance Professional اختیاری شامل سیستم‌های ایمنی بیشتری مانند دستیار تغییر خط با محافظت از برخورد جانبی، دستیار ترافیک گسترده و هشدار ترافیک متقاطع جلو است.</p>

        <h2>محل تولید</h2>
        <p>BMW M2 Competition در کارخانه Spartanburg در ایالت کارولینای جنوبی آمریکا مونتاژ می‌شود.</p>

        <h2>مشخصات فنی</h2>
        <table>
            <tr>
                <th>ویژگی</th>
                <th>مشخصات</th>
            </tr>
            <tr>
                <td>شتاب (0-60 مایل بر ساعت)</td>
                <td>3.9 ثانیه</td>
            </tr>
            <tr>
                <td>ویژگی‌های ایمنی استاندارد</td>
                <td>هشدار برخورد از جلو با کاهش برخورد شهری، هشدار خروج از خط</td>
            </tr>
            <tr>
                <td>قدرت موتور</td>
                <td>473 اسب بخار</td>
            </tr>
            <tr>
                <td>حداکثر سرعت</td>
                <td>249 کیلومتر بر ساعت</td>
            </tr>
            <tr>
                <td>مصرف سوخت (شهر/بزرگراه)</td>
                <td>16/23 مایل بر گالن</td>
            </tr>
        </table>

       <h2>ویژگی‌های هوشمند بی ام و M2</h2>
        <p> بی ام و M2 کوپه به یک سیستم عامل پیشرفته، فناوری ایمنی هوشمند و گزینه‌های اطلاعاتی و سرگرمی شخصی‌سازی‌شده مجهز است.
فناوری Comfort Access به شما این امکان را می‌دهد که بدون نیاز به بیرون آوردن کلید، قفل خودروی خود را باز و بسته کنید.
با اپلیکیشن My BMW می‌توانید از وضعیت خودرو (فشار باد تایر و میزان سوخت) مطلع شوید و نقاط موردعلاقه را پیدا کنید.
با استارت از راه دور، که در مدل دارای گیربکس ۸ سرعته M اسپرت اتوماتیک موجود است، می‌توانید خودرو را از طریق تلفن هوشمند روشن کنید و کابین را گرم یا خنک کنید.
اطلاعات پیشرفته ترافیک در لحظه، گزارش‌های ترافیکی به‌روز و هشدارهای تصادف را ارائه می‌دهد.
قابلیت Apple CarPlay® و Android Auto™ بی‌سیم به‌صورت استاندارد، تجربه‌ای مدرن از سرگرمی را در جاده فراهم می‌کند.</p>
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