<?php
require_once 'koneksi.php';
require_once 'helpers.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $mysqli->prepare("SELECT id, password FROM user WHERE username = ?");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['fullname'] ?? $username;
            header('Location: index.php');
            exit;
        }
    }
    $error = "Username atau password salah.";
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Login - Inventaris</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #8196f0ff 0%, #69b3f3ff 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            padding: 40px;
            border-radius: 25px;
            box-shadow: 0 15px 40px rgba(166, 203, 255, 0.35);
            width: 100%;
            max-width: 450px;
            text-align: center;
            border: 3px solid #4494fcff;
            position: relative;
            overflow: hidden;
        }

        .container::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(197, 226, 255, 0.2) 0%, rgba(255, 204, 229, 0.1) 100%);
            z-index: 0;
        }

        .container > * {
            position: relative;
            z-index: 1;
        }

        h2 {
            color: #22648aff;
            margin-bottom: 30px;
            font-size: 2.5em;
            font-weight: 700;
            text-shadow: 1px 1px 3px rgba(77, 232, 243, 0.2);
        }

        .error {
            background: #0c4688ff;
            color: #1e6eafff;
            padding: 15px;
            border-radius: 15px;
            margin-bottom: 25px;
            border: 2px solid #5f73e7ff;
            font-size: 1.05em;
            font-weight: 500;
            box-shadow: 0 3px 10px rgba(79, 135, 219, 0.18);
        }

        label {
            display: block;
            text-align: left;
            margin-bottom: 10px;
            font-weight: 600;
            color: #6cb6ff;
            font-size: 1.1em;
            margin-top: 15px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 16px 20px;
            margin-bottom: 25px;
            border: 3px solid #708eadff;
            border-radius: 18px;
            font-size: 1.1em;
            transition: all 0.4s ease;
            background: #f8faff;
            font-weight: 500;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #7dbdff;
            box-shadow: 0 0 0 4px rgba(125, 189, 255, 0.25);
            background: white;
            transform: scale(1.01);
        }

        button {
            background: linear-gradient(135deg, #3283b9ff 0%, #6595d8ff 100%);
            color: white;
            border: none;
            padding: 18px 0;
            font-size: 1.2em;
            font-weight: 700;
            border-radius: 20px;
            cursor: pointer;
            width: 100%;
            transition: all 0.4s ease;
            margin-top: 10px;
            letter-spacing: 1px;
            box-shadow: 0 6px 20px rgba(173, 207, 255, 0.5);
            position: relative;
            overflow: hidden;
        }

        button:hover {
            transform: translateY(-3px);
            background: linear-gradient(135deg, #4a7277ff 0%, #8fc2ff 100%);
            box-shadow: 0 8px 25px rgba(173, 207, 255, 0.7);
        }

        button:active {
            transform: translateY(1px);
        }

        .register-link {
            margin-top: 30px;
            color: #6cb6ff;
            font-size: 0.95em;
        }

        .register-link a {
            color: #ff7bbf;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }

        .register-link a:hover {
            color: #2683a0ff;
            text-decoration: underline;
        }

        .logo {
            margin-bottom: 20px;
            color: #205591ff;
            font-size: 1.8em;
            font-weight: 800;
        }

        .logo span {
            color: #255c94ff;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="logo">INVENTARIS<span></span></div>
        <h2>Hai Silahkan Login</h2>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required 
                value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">MASUK</button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.querySelector('.container');
            container.style.opacity = '0';
            container.style.transform = 'translateY(20px)';

            setTimeout(() => {
                container.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                container.style.opacity = '1';
                container.style.transform = 'translateY(0)';
            }, 100);
        });
    </script>

</body>
</html>