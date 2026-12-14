<?php
 date_default_timezone_set('Asia/bangkok');
 $shopName = 'ITM Coffee shop';
 $now = date('d/m/y h:i');

 $features = 'อเมริกาโน่';
 $price = 60;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <title>shop</title>
</head>
<body>
    <h1>
        <?=$shopName?>
    <h/1>
    <p>
        Time now... <?=$now?>
    </p>   
    <p>
        สินค้าแนะนำ <?=$features ?> ราคา <?=$price ?> บาท
</p>

</body>
<html>
<?php
// กำหนดแปรสินค้าแนะนำ (ปรับแก้ชื่อสินค้าและราคาตามจริง)
$features = "ชื่อสินค้าแนะนำ";
$price = 100;

// แสดงผลข้อความ
echo "<p>สินค้าแนะนำ: " . $features . " ราคา: " . $price . " บาท</p>";
?>