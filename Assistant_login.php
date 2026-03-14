<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HCU Assistant</title>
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
    </style>
</head>
<body>
    <div class="container">
        <img src="image/logo.png" alt="HCU Logo" class="logo">
        <h1>HCU Assistant</h1>
        <form action="Ass_login_process.php" method="POST">
            <div class="input-group">
                <input type="text" name="r_ID" placeholder="รหัสผู้ช่วย" required>
            </div>
            <button type="submit">LOGIN</button>
        </form>
    </div>
</body>
</html>