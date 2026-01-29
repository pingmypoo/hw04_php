<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>HW04 โปรแกรมคำนวณส่วนลด</title>
</head>
<body>

<h2>โปรแกรมคำนวณส่วนลดร้านค้า</h2>

<form method="post">
    ยอดซื้อ (บาท):
    <input type="number" name="amount" step="0.01" required>
    <br><br>

    สถานะสมาชิก:
    <input type="radio" name="member" value="yes" required> เป็นสมาชิก
    <input type="radio" name="member" value="no"> ไม่เป็นสมาชิก
    <br><br>

    <button type="submit">คำนวณ</button>
</form>

<hr>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $amount = $_POST["amount"];
    $member = $_POST["member"];

    // ตรวจสอบข้อมูล
    if (!is_numeric($amount) || $amount < 0) {
        echo "<p style='color:red;'>กรุณากรอกยอดซื้อให้ถูกต้อง</p>";
        exit;
    }

    $discountRate = 0;
    $level = "ไม่ได้รับส่วนลด";

    // คำนวณส่วนลดตามยอดซื้อ
    if ($amount >= 5000) {
        $discountRate = 20;
        $level = "Platinum";
    } elseif ($amount >= 3000) {
        $discountRate = 15;
        $level = "Gold";
    } elseif ($amount >= 1000) {
        $discountRate = 10;
        $level = "Silver";
    } elseif ($amount >= 500) {
        $discountRate = 5;
        $level = "Bronze";
    }

    // ส่วนลดสมาชิก
    if ($member == "yes" && $amount >= 500) {
        $discountRate += 5;
    }

    $discountMoney = $amount * ($discountRate / 100);
    $netPrice = $amount - $discountMoney;

    echo "<h3>ผลลัพธ์การคำนวณ</h3>";
    echo "ยอดซื้อ: " . number_format($amount, 2) . " บาท<br>";
    echo "ระดับส่วนลด: $level<br>";
    echo "อัตราส่วนลดรวม: $discountRate %<br>";
    echo "ส่วนลดที่ได้รับ: " . number_format($discountMoney, 2) . " บาท<br>";
    echo "<strong>ราคาที่ต้องจ่าย: " . number_format($netPrice, 2) . " บาท</strong><br>";

    // คำแนะนำ
    if ($amount < 500) {
        $need = 500 - $amount;
        echo "<br>แนะนำ: ซื้อเพิ่มอีก " . number_format($need, 2) . " บาท เพื่อรับส่วนลด";
    }
}
?>

</body>
</html>
