<?php
include 'config.php';

if (isset($_POST['daftar'])) {

    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password'];

    if (empty($user) || empty($pass)) {
        $error = "Username dan Password tidak boleh kosong!";
    } else {

        $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$user'");

        if (mysqli_num_rows($cek) > 0) {
            $error = "Username sudah digunakan!";
        } else {
            $passHash = password_hash($pass, PASSWORD_DEFAULT);

            mysqli_query($conn, "INSERT INTO users (username, password) VALUES ('$user','$passHash')");

            header("Location: login.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Tiket Kereta</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            height: 100vh;
            overflow: hidden;
        }

        /* BACKGROUND BLUR */
        .bg {
            position: fixed;
            width: 100%;
            height: 100%;
            background: url('https://images.unsplash.com/photo-1474487548417-781cb71495f3') no-repeat center;
            background-size: cover;
            filter: blur(8px);
            transform: scale(1.1);
        }

        /* OVERLAY */
        .overlay {
            position: fixed;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.4);
        }

        /* CONTAINER */
        .container {
            position: relative;
            z-index: 2;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .box {
            background: rgba(255,255,255,0.95);
            padding: 40px;
            width: 320px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 10px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #2c5aa0;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #1d3d73;
        }

        .error {
            color: red;
            margin-top: 10px;
        }

        .link {
            margin-top: 15px;
            display: block;
        }
    </style>
</head>
<body>

<div class="bg"></div>
<div class="overlay"></div>

<div class="container">
    <div class="box">
        <h2>🚆 Register</h2>

        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button name="daftar">Daftar</button>
        </form>

        <?php
        if (isset($error)) {
            echo "<div class='error'>$error</div>";
        }
        ?>

        <a class="link" href="login.php">Sudah punya akun? Login</a>
    </div>
</div>

</body>
</html>