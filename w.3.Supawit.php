<meta charset="UTF-8">
<?php
$name = "Supawit Tabjaroen";
$major = "DST";
$id = "6830202442";
$age = 20;
$day = "พุธ";

echo "ชื่อ $name <br>";
echo "สาขา $major <br>";
echo "รหัสนิสิต $id <br>";
echo "อายุ $age <br>";
echo "<hr>";

if ($age > 19) {
    echo "บรรลุนิติภาวะแล้ว <br>";
} else {
    echo "ยังไม่บรรลุนิติภาวะ <br>";
}

if ($age < 18) {
    echo "ยังเลือกตั้งไม่ได้ <br>";
    echo "ยังทำใบขับขี่รถยนต์ไม่ได้ <br>";
} else {
    echo "เลือกตั้งได้ <br>";
    echo "ทำใบขับขี่รถยนต์ได้ <br>";
}

if ($age >= 18) {
    echo "ทำใบขับขี่มอไซค์ได้ <br>";
} else if ($age >= 15) {
    echo "ทำใบขับขี่มอไซค์แบบชั่วคราวได้ <br>";
} else {
    echo "ยังทำใบขับขี่มอไซค์ไม่ได้ <br>";
}

if ($age == 20) {
    echo "อายุเท่ากับ 20 <br>";
}
if ($age != 20) {
    echo "อายุไม่เท่ากับ 20 <br>";
}
echo "<hr>";

switch ($day) {
    case "จันทร์":
        echo "ใส่เสื้อสีเหลือง";
        break;
    case "อังคาร":
        echo "ใส่เสื้อสีชมพู";
        break;
    case "พุธ":
        echo "ใส่เสื้อสีเขียว";
        break;
    case "พฤหัสบดี":
        echo "ใส่เสื้อสีส้ม";
        break;
    case "ศุกร์":
        echo "ใส่เสื้อสีฟ้า";
        break;
    case "เสาร์":
        echo "ใส่เสื้อสีม่วง";
        break;
    default:
        echo "ใส่เสื้อสีแดง";
}
?>