<?php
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

$sql = "SELECT acc_ID, acc_name FROM accident";
$result = $conn->query($sql);

$accidentTypes = array();
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $accidentTypes[] = $row;
    }
}

$conn->close();

echo json_encode($accidentTypes);
?>