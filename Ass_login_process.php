<?php
// ข้อมูลการเชื่อมต่อฐานข้อมูล
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "hcu_report";

// สร้างการเชื่อมต่อ
$conn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// รับรหัสบุคลากรจากฟอร์ม
$r_ID = $_POST['r_ID'];

// สร้างคำสั่ง SQL เพื่อตรวจสอบรหัส
$sql = "SELECT * FROM assistant WHERE ass_ID = $r_ID";
$result = $conn->query($sql);

// ตรวจสอบผลลัพธ์
if ($result->num_rows > 0) {
    // รหัสถูกต้อง อนุญาตให้ล็อกอิน
    // redirect ไปยังหน้า Assistant_only.php
    header("Location: Assistant_only.php");
    exit(); // หยุดการทำงานของสคริปต์หลังจาก redirect
} else {
    // รหัสไม่ถูกต้อง แสดงข้อความผิดพลาด
    echo "รหัสบุคลากรไม่ถูกต้อง";
}

// ปิดการเชื่อมต่อ
$conn->close();
?>