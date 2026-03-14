<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HCU Assistant</title>
    <style>
        body {
            font-family: sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            background: linear-gradient(to bottom, #ff2a4d86, #fcfc66);
        }
        .container {
            background-color: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            width: 90%;
            max-width: 500px;
            text-align: center;
        }
        .logo {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 15px;
        }
        .logo img {
            width: 80px;
            height: 90px;
        }
        .header h2 {
            margin: 10px 0;
            font-size: 20px;
            color: #333;
        }
        .order-item {
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 10px;
            text-align: left;
        }
        .order-item button {
            background-color: #FF6347;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .order-item button:hover {
            background-color: #e04d3f;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <img src="image/logo.png" alt="HCU Logo">
        </div>
        <div class="header">
            <h2>รายงานอุบัติเหตุ</h2>
        </div>
    <div class="container">
        <?php
        
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "hcu_report";

        $conn = new mysqli($servername, $username, $password, $dbname);

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);

        }


        // ดึงข้อมูลออเดอร์โดยใช้ JOIN
        $sql = "SELECT
                    orders.order_id,
                    location.l_name AS location_name,
                    accident.acc_name AS accident_name,
                    orders.status
                FROM
                    orders
                    JOIN location ON orders.location_id = location.l_ID
                    JOIN accident ON orders.accident_id = accident.acc_ID
                WHERE
                    orders.status = 'รอรับ'";

        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='order-item'>";
                echo "<p>รหัสอุบัติเหตุ: " . $row['order_id'] . "</p>";
                echo "<p>สถานที่: " . $row['location_name'] . "</p>";
                echo "<p>ประเภทอุบัติเหตุ: " . $row['accident_name'] . "</p>";
                echo "<button onclick='acceptOrder(" . $row['order_id'] . ")'>รับเคสอุบัติเหตุ</button>";
                echo "</div>";
            }
        } else {
            echo "<p>ไม่มีการแจ้งอุบัติเหตุ</p>";
        }

        $conn->close();
        ?>
    </div>

    <script>
        function acceptOrder(orderId) {
            fetch('update_order.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: `order_id=${orderId}`
            })
            .then(response => response.text())
            .then(message => {
                alert(message);
                location.reload(); // โหลดหน้าใหม่เพื่ออัปเดตออเดอร์
                // เพิ่มการแจ้งเตือนไปยัง index2.html
                fetch('notify_index2.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: `order_id=${orderId}`
                });
            });
        }
    </script>
</body>
</html>