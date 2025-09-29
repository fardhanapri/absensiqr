<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login Admin</title>
    <style>
        * {
            margin: 0; padding: 0; box-sizing: border-box;
        }
       body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('./assets/img/background.webp') no-repeat center center fixed;
            background-size: cover;
            background-color: #f4f4f4;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        /* Untuk layar besar, atur ukuran background supaya tidak terlalu besar */
        @media (min-width: 992px) {
            body {
                background-size: 70% auto; /* lebarnya 70%, tinggi otomatis */
                background-position: center top;
                background-repeat: no-repeat;
            }
        }

         .login-container {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 40px 30px;
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
            /* agar form tetap responsive */
            min-width: 280px;
        }
        .login-container img.logo {
            width: 90px;
            margin-bottom: 10px;
        }
        .login-container .logo-text {
            font-weight: bold;
            font-size: 22px;
            margin-bottom: 25px;
            color: #2c3e50;
            letter-spacing: 1px;
        }
        h2 {
            color: #2f3542;
            margin-bottom: 25px;
            font-weight: 600;
            font-size: 24px;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 14px;
            margin: 10px 0 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            background-color: #f1f1f1;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }
        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #3498db;
            outline: none;
            background-color: #fff;
        }
        button {
            width: 100%;
            padding: 14px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 18px;
            transition: background 0.3s ease;
            font-weight: 600;
        }
        button:hover {
            background-color: #2980b9;
        }
        .signup-link {
            margin-top: 20px;
            font-size: 15px;
            color: #333;
        }
        .signup-link a {
            color: #2c3e50;
            text-decoration: none;
            font-weight: 600;
        }
        .signup-link a:hover {
            text-decoration: underline;
        }

        /* Media Query untuk layar kecil */
        @media (max-width: 576px) {
            .login-container {
                padding: 30px 20px;
                max-width: 90vw;
                min-width: unset;
            }
            .login-container img.logo {
                width: 70px;
                margin-bottom: 8px;
            }
            .login-container .logo-text {
                font-size: 20px;
                margin-bottom: 20px;
            }
            h2 {
                font-size: 22px;
                margin-bottom: 20px;
            }
            input[type="text"], input[type="password"] {
                padding: 12px;
                font-size: 15px;
            }
            button {
                padding: 12px;
                font-size: 16px;
            }
            .signup-link {
                font-size: 14px;
                margin-top: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <img src="./assets/img/logo.webp" alt="Logo PT Aplikasi Dagang Teknologi" class="logo" />
        <div class="logo-text">absensipkl</div>

        <h2>Login Admin</h2>
        <form method="post" action="./controller/login.php" novalidate>
            <input type="text" name="username" placeholder="Username" required autocomplete="username" />
            <input type="password" name="password" placeholder="Password" required autocomplete="current-password" />
            <button type="submit">Login</button>
        </form>
        <div class="signup-link">
            <p>Belum punya akun? <a href="../absensipkl/view/signup.php">Daftar di sini</a></p>
        </div>
    </div>
</body>
</html>
