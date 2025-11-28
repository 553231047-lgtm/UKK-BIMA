<?php
session_start();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['confirm'] === 'yes') {
        session_unset();
        session_destroy();
        header("Location: login.php");
        exit;
    } else {
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Konfirmasi Logout</title>
    <style>
        body {
            font-family: 'Comic Sans MS', cursive, sans-serif;
            background: linear-gradient(135deg, #ffb3ba 0%, #ffe1f0 50%, #ffd6ff 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .box {
            background: rgba(255, 255, 255, 0.9);
            padding: 35px;
            width: 350px;
            border-radius: 25px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(255, 105, 180, 0.2);
            border: 2px solid #ffb3d9;
            animation: fadeIn 0.5s ease;
        }

        h2 {
            color: #ff69b4;
            font-size: 1.8rem;
            margin-bottom: 20px;
        }

        button {
            padding: 12px 25px;
            margin: 10px;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            font-weight: bold;
            font-size: 15px;
            transition: 0.3s;
        }

        .ya {
            background: linear-gradient(45deg, #ff69b4, #ffb3d9);
            color: white;
        }
        .ya:hover {
            background: linear-gradient(45deg, #ff85c2, #ffc1e0);
            transform: translateY(-2px);
        }

        .tidak {
            background: linear-gradient(45deg, #ffc1e0, #ffedf7);
            color: #ff4da6;
        }
        .tidak:hover {
            background: linear-gradient(45deg, #ffd6ec, #fff3fa);
            transform: translateY(-2px);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Yakin ingin keluar?</h2>

    <form method="POST">
        <button class="ya" name="confirm" value="yes">Ya, Keluar</button>
        <button class="tidak" name="confirm" value="no">Tidak</button>
    </form>
</div>

</body>
</html>
