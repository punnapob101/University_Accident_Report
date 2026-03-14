<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HCU Report Accident</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            background: linear-gradient(to bottom, #ff2a4d86, #fcfc66);
        }
        .assistant-button {
            margin-top: 20px; /* เพิ่มระยะห่างจากฟอร์ม */
        }
        .assistant-button button {
            background-color:rgb(255, 0, 0); /* สีพื้นหลังปุ่ม */
            color: white; /* สีตัวอักษร */
            padding: 10px 20px; /* ระยะห่างภายในปุ่ม */
            border: none; /* ลบเส้นขอบ */
            border-radius: 5px; /* ขอบโค้ง */
            cursor: pointer; /* เปลี่ยนเคอร์เซอร์เป็นรูปมือ */
        }
    </style>
</head>
<body>
    <div class="container">
        <img src="image/logo.png" alt="HCU Logo" class="logo">
        <h1>HCU REPORT ACCIDENT</h1>
        <form action="index2.html" method="POST">
            <div class="input-group">
                <input type="text" name="r_ID" placeholder="รหัสบุคลากร" required>
            </div>
            <button type="submit">LOGIN</button>
        </form>
        <div class="assistant-button">
            <button onclick="location.href='Assistant_login.php'">เข้าสู่ระบบสำหรับผู้ช่วย</button>
        </div>
    </div>
</body>
</html>