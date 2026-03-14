<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hcu_report";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// รับข้อมูลจากฟอร์ม
$location_id = $_POST['location_id'];
$accident_id = $_POST['accident_id'];

// สร้างคำสั่ง SQL เพื่อบันทึกออเดอร์
$sql = "INSERT INTO orders (location_id, accident_id, status) VALUES ($location_id, $accident_id, 'รอรับ')";

if ($conn->query($sql) === TRUE) {
    echo "กำลังดำเนินการ";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>