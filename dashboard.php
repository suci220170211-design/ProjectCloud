<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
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
            padding: 50px 40px;
            width: 400px;
            text-align: center;
            color: #fff;
            box-shadow: 0 0 40px rgba(0, 198, 255, 0.2);
            animation: fadeInUp 1s ease forwards;
            transform: translateY(30px);
            opacity: 0;
        }

        @keyframes fadeInUp {
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            font-weight: 600;
            margin-bottom: 20px;
            font-size: 26px;
            color: #00e6ff;
            letter-spacing: 1px;
            text-shadow: 0 0 15px rgba(0, 230, 255, 0.6);
        }

        p {
            font-size: 15px;
            margin-bottom: 25px;
            color: #d0f0ff;
        }

        a {
            display: inline-block;
            padding: 12px 25px;
            background: linear-gradient(135deg, #00c6ff, #0072ff);
            border-radius: 10px;
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        a:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 198, 255, 0.5);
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

        @media (max-width: 480px) {
            .container { width: 90%; padding: 40px 25px; }
        }
    </style>
</head>
<body>
    <div class="orb orb1"></div>
    <div class="orb orb2"></div>
    <div class="orb orb3"></div>

    <div class="container">
        <h2>Selamat Datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
        <p>Anda berhasil login ke sistem.</p>
        <a href="logout.php">Logout</a>
    </div>
</body>
</html>
