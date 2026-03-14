<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hcu_report";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// รับ order_id จาก POST
$orderId = $_POST['order_id'];

// อัปเดตสถานะออเดอร์เป็น "กำลังดำเนินการ"
$sql = "UPDATE orders SET status = 'กำลังดำเนินการ' WHERE order_id = $orderId";

if ($conn->query($sql) === TRUE) {
    echo "กำลังมาช่วย";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>