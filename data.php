<?php
//صفحة تقديم الشكوى
//تخزين البيانات 
if (isset($_POST['form1'])) {
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $area    = $_POST['area'];
    $name    = $_POST['name'];
    $nid     = $_POST['nid'];
    $phone   = $_POST['phone'];
    $message = $_POST['message'];
//تخزين الصورة 

    $uploaded_img = null;
    if (!empty($_FILES['upload']['name'])) {
    $file_name = $_FILES['upload']['name'];
    $destination = "image/" . $file_name;
    move_uploaded_file($_FILES['upload']['tmp_name'], $destination);
    $uploaded_file = $destination;}
}
}

//صفحة خدمات البنية التحتية 
if (isset($_POST['form2'])) {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $loc    = $_POST['loc'];
    $name    = $_POST['name'];
    $nid     = $_POST['nid'];
    $phone   = $_POST['phone'];
    $Service=$_POST['Service'];
    $urgent=$_POST['urgent'];
    

    $uploaded_img = null;
    if (!empty($_FILES['upload']['name'])) {
    $file_name = $_FILES['upload']['name'];
    $destination = "image/" . $file_name;
    move_uploaded_file($_FILES['upload']['tmp_name'], $destination);
    $uploaded_file = $destination;
     }
}
}
$orders = [
    "402111234" => "قيد المراجعة",
    "402113876" => "تمت الموافقة",
    "408991234" => "تم رفض الطلب",
];

if (isset($_POST['kk'])) {  
    $track_nid = $_POST['iid'];

    if (isset($orders[$track_nid])) {
        echo "<div class='card'>
                <h2>حالة الطلب للهوية: $track_nid</h2>
                <p>" . $orders[$track_nid] . "</p>
              </div>";
    } else {
        echo "<div class='card'>
                <h2>لا يوجد طلب مسجل على هذا الرقم</h2>
              </div>";
    }
}

if (isset($_POST['form3'])) {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name   = $_POST['name'];
    $nid     = $_POST['nid'];
    $type   = $_POST['type'];
    $TotalAmount=$_POST['amont'];
}
}
if (isset($_POST['form4'])) {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name   = $_POST['name'];
    $nid     = $_POST['nid'];
    $type   = $_POST['type'];
    $loc=$_POST['loc'];
    $phone=$_POST['phone'];
    $de=$_POST['de'];
}
}

$orders = [
    "402111234" => "قيد المراجعة",
    "402113876" => "تمت الموافقة",
    "408991234" => "تم رفض الطلب",
];

if (isset($_POST['ttt'])) {  
    $track_nid = $_POST['id'];

    if (isset($orders[$track_nid])) {
        echo "<div class='card'>
                <h2>حالة الطلب للهوية: $track_nid</h2>
                <p>" . $orders[$track_nid] . "</p>
              </div>";
    } else {
        echo "<div class='card'>
                <h2>لا يوجد طلب مسجل على هذا الرقم</h2>
              </div>";
    }
}
if (isset($_POST['form5'])) {
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = $_POST['name'];
    $phone   = $_POST['phone'];
    $message = $_POST['message'];  
}
}
?>

 
    <!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>استلام الشكوى</title>
    <style>
        body {
            font-family: "Cairo", sans-serif;
            background: #f2f2f2;
            margin: 0;
            padding: 20px;
        }
        .card {
            background: white;
            padding: 20px;
            margin: auto;
            width: 420px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .title {
            font-size: 22px;
            font-weight: bold;
            color: #2c7;
            margin-bottom: 15px;
            text-align: center;
        }
        .item {
            margin-bottom: 10px;
            font-size: 17px;
        }
        .label {
            font-weight: bold;
            color: #555;
        }
        img {
            width: 100%;
            border-radius: 10px;
            margin-top: 15px;
        }
    </style>
</head>
<body>

<?php if (isset($_POST['form1'])): ?>
<div class="card">
    <div class="title">تم استلام الشكوى بنجاح ✔</div>

    <div class="item"><span class="label">المنطقة:</span> <?= $area ?></div>
    <div class="item"><span class="label">الاسم:</span> <?= $name ?></div>
    <div class="item"><span class="label">رقم الهوية:</span> <?= $nid ?></div>
    <div class="item"><span class="label">رقم الجوال:</span> <?= $phone ?></div>
    <div class="item"><span class="label">الرسالة:</span> <?= $message ?></div>

    <?php if (!empty($image_path)): ?>
        <img src="<?= $image_path ?>" alt="الصورة المرفوعة">
    <?php endif; ?>
</div>
<?php endif; ?>


<?php if (isset($_POST['form2'])): ?>
<div class="card">
    <div class="title">تم تقديم الطلب بنجاح ✔</div>

    <div class="item"><span class="label">الموقع:</span> <?= $loc ?></div>
    <div class="item"><span class="label">الاسم:</span> <?= $name ?></div>
    <div class="item"><span class="label">رقم الهوية:</span> <?= $nid ?></div>
    <div class="item"><span class="label">رقم الجوال:</span> <?= $phone ?></div>
    <div class="item"><span class="label">الخدمة:</span> <?= $Service ?></div>
    <div class="item"><span class="label">جدية الطلب:</span> <?= $urgent ?></div>

    <?php if (!empty($image_path)): ?>
        <img src="<?= $image_path ?>" alt="الصورة المرفوعة">
    <?php endif; ?>
</div>
<?php endif; ?>

<?php if (isset($_POST['form3'])): ?>
<div class="card">
    <div class="title">تم الدفع بنجاح ✔</div>

    <div class="item"><span class="label">اسم المشترك:</span> <?= $name ?></div>
    <div class="item"><span class="label">رقم المشترك:</span> <?= $nid ?></div>
    <div class="item"><span class="label">التصنيفات:</span> <?= $type ?></div>
    <div class="item"><span class="label">المبلغ المطلوب:</span> <?= $TotalAmount ?></div>    
</div>
<?php endif; ?>

<?php if (isset($_POST['form4'])): ?>
<div class="card">
    <div class="title">تم الطلب بنجاح ✔</div>

    <div class="item"><span class="label">الاسم:</span> <?= $name ?></div>
    <div class="item"><span class="label">رقم الهوية:</span> <?= $nid ?></div>
    <div class="item"><span class="label">نوع الترخيص:</span> <?= $type ?></div>
    <div class="item"><span class="label">رقم الهاتف:</span> <?= $phone ?></div>
    <div class="item"><span class="label">الموقع:</span> <?= $loc ?></div>
    <div class="item"><span class="label">التفاصيل:</span> <?= $de ?></div>
</div>
<?php endif; ?>

<?php if (isset($_POST['form5'])): ?>
<div class="card">
    <div class="title">تم ارسال الاقتراح بنجاح ✔</div>

    <div class="item"><span class="label">الاسم:</span> <?= $name ?></div>
    <div class="item"><span class="label">رقم الهاتف:</span> <?= $phone ?></div>
    <div class="item"><span class="label">الاقتراح:</span> <?= $message ?></div>
</div>

<?php endif; ?>
</body>
</html>




