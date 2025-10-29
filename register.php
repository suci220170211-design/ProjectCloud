<?php
include "koneksi.php";

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $cek = $conn->query("SELECT * FROM users WHERE username='$username'");
    if ($cek->num_rows > 0) {
        echo "<script>alert('Username sudah digunakan!');</script>";
    } else {
        $conn->query("INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')");
        echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='index.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            background: radial-gradient(circle at bottom right, #1a1a2e, #16213e, #0f3460);
            position: relative;
        }

        body::before {
            content: '';
            position: absolute;
            width: 300%;
            height: 300%;
            background: radial-gradient(circle, rgba(0, 198, 255, 0.15) 1px, transparent 1px);
            background-size: 80px 80px;
            animation: moveParticles 25s linear infinite;
            opacity: 0.3;
            z-index: 0;
        }

        @keyframes moveParticles {
            0% { transform: translate(0, 0); }
            100% { transform: translate(-200px, -200px); }
        }

.container {
    position: relative;
    z-index: 2;
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    padding: 40px 35px;
    width: 360px;
    min-height: 440px; /* 🔹 biar proporsional */
    display: flex;
    flex-direction: column;
    justify-content: center; /* 🔹 isi form di tengah vertikal */
    align-items: center;
    text-align: center;
    color: #fff;
    box-shadow: 0 0 40px rgba(0, 198, 255, 0.2);
    animation: fadeInUp 1s ease forwards;
    transform: translateY(30px);
    opacity: 0;
}

form {
    width: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
}


        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h2 {
            font-weight: 600;
            margin-bottom: 25px;
            font-size: 26px;
            color: #00e6ff;
            letter-spacing: 1px;
            text-shadow: 0 0 15px rgba(0, 230, 255, 0.6);
        }

input[type="text"], input[type="email"], input[type="password"] {
    width: 90%; /* biar nggak nempel ke sisi kanan kiri */
    padding: 14px 18px;
    margin: 10px 0;
    border: none;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.12);
    color: #fff;
    font-size: 14px;
    transition: all 0.4s ease;
    outline: none;
}


        input::placeholder {
            color: rgba(255,255,255,0.75);
        }

        input:focus {
            background: rgba(255, 255, 255, 0.25);
            box-shadow: 0 0 12px rgba(0, 198, 255, 0.4);
            transform: scale(1.02);
        }

        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #00c6ff, #0072ff);
            border: none;
            border-radius: 10px;
            color: #fff;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        button::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(120deg, transparent, rgba(255,255,255,0.2), transparent);
            transform: rotate(45deg);
            transition: 0.5s;
            opacity: 0;
        }

        button:hover::before {
            opacity: 1;
            left: 100%;
        }

        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 198, 255, 0.5);
        }

        a {
            color: #00e6ff;
            text-decoration: none;
            font-weight: 500;
        }

        a:hover {
            text-decoration: underline;
        }

        p {
            font-size: 13px;
            margin-top: 15px;
        }

        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.6;
            animation: float 10s infinite ease-in-out;
        }
        .orb1 { width: 180px; height: 180px; background: #0072ff; top: 10%; left: 10%; animation-delay: 0s; }
        .orb2 { width: 220px; height: 220px; background: #00c6ff; bottom: 15%; right: 10%; animation-delay: 3s; }
        .orb3 { width: 150px; height: 150px; background: #6a11cb; top: 60%; left: 40%; animation-delay: 5s; }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-40px); }
        }
    </style>
</head>
<body>
    <div class="orb orb1"></div>
    <div class="orb orb2"></div>
    <div class="orb orb3"></div>

    <div class="container">
        <h2>Daftar Akun Baru</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="register">Daftar</button>
            <p>Sudah punya akun? <a href="index.php">Login</a></p>
        </form>
    </div>
</body>
</html>
