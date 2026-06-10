<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ข้อมูลนักเรียน</title>
</head>
<body>

    <h2>ข้อมูลประวัตินักเรียน</h2>

    <?php
        // กำหนดข้อมูลในตัวแปร PHP
        $name = "นายภคินธ์ ไชยเดช";
        $level = "มัธยมศึกษาปีที่ 6";
        $room = "ทับ 8 (6/8)";
        $number = "31";
        $address = "17/177 ถนนประชาอุทิศ แขวงทุ่งครุ เขตบางมด กรุงเทพฯ 10140";
        
        // แสดงผลข้อมูลและขึ้นบรรทัดใหม่ด้วย PHP (ใช้ <br> หรือ \n ร่วมกับแท็ก HTML)
        echo "ชื่อ-สกุล: " . $name . "<br>";
        echo "เรียนอยู่ระดับชั้น: " . $level . "<br>";
        echo "ห้องเรียน: " . $room . "<br>";
        echo "เลขที่: " . $number . "<br>";
        echo "ที่อยู่: " . $address . "<br>";
        echo "ประวัติการศึกษา: " . $education . "<br>";
    ?>

</body>
</html>
