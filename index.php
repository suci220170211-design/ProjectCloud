<?php
session_start();
include "koneksi.php";
include "mail_config.php";

$error_message = "";
$is_blocked = false;
$remaining_seconds = 0;

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $captcha  = $_POST['g-recaptcha-response']; // ✅ ambil response captcha
    $ip       = $_SERVER['REMOTE_ADDR'];

    // Pastikan user mencentang captcha
if (!$captcha) {
    echo "<script>
        alert('⚠️ Silakan centang reCAPTCHA terlebih dahulu!');
        window.location.href = 'index.php';
    </script>";
    exit();
}
    // Verifikasi ke server Google
    $secretKey = "6LdM2PorAAAAAAg31V76cwFevG2EurNkKjjgWeHV"; // ganti dengan secret key milikmu
    $verify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$secretKey}&response={$captcha}");
    $response = json_decode($verify);

    // Jika gagal verifikasi
if (!$response->success) {
    echo "<script>alert('❌ Verifikasi reCAPTCHA gagal!');</script>";
    exit();
}

$result = $conn->query("SELECT * FROM users WHERE username='$username'");
if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $current_time = new DateTime();
    $blocked_until = isset($user['blocked_until']) && $user['blocked_until'] ? new DateTime($user['blocked_until']) : null;

    if ($blocked_until && $current_time < $blocked_until) {
        $remaining = $blocked_until->getTimestamp() - $current_time->getTimestamp();
        $remaining_seconds = $remaining;
        $minutes = floor($remaining / 60);
        $seconds = $remaining % 60;
        $error_message = "⚠️ Akun dibekukan sementara. Coba lagi dalam {$minutes} menit {$seconds} detik.";
        $is_blocked = true;
    } else {
        // Reset blokir jika sudah lewat
        $conn->query("UPDATE users SET blocked_until = NULL, login_attempts = 0 WHERE username='$username'");

        if (password_verify($password, $user['password'])) {
            $_SESSION['username'] = $username;
            header("Location: dashboard.php");
            exit;
        } else {
            $login_attempts = $user['login_attempts'] + 1;
            $blocked_time = null;

            if ($login_attempts >= 3) {
                $blocked_time = date('Y-m-d H:i:s', strtotime('+2 minutes'));
                sendAlertEmail($user['email'], $username, $ip);
                $error_message = "⚠️ Terjadi 3 kali gagal login. Email peringatan dikirim! Akun dibekukan 2 menit.";
                $login_attempts = 0;
                $is_blocked = true;
                $remaining_seconds = 120;
            } else {
                $error_message = "Password salah!";
            }

            $conn->query("
                UPDATE users 
                SET login_attempts = $login_attempts, 
                    last_attempt = NOW(), 
                    blocked_until = " . ($blocked_time ? "'$blocked_time'" : "NULL") . " 
                WHERE username='$username'
            ");
        }
    }
} else {
    $error_message = "Username tidak ditemukan!";
}
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Aman</title>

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

/* Floating animated particles */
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

/* Card container */
.container {
    position: relative;
    z-index: 2;
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    padding: 40px 35px;
    width: 360px;
    display: flex;
    flex-direction: column;
    justify-content: center; /* 🔹 Form jadi di tengah vertikal */
    align-items: center;
    text-align: center;
    color: #fff;
    box-shadow: 0 0 40px rgba(0, 198, 255, 0.2);
    animation: fadeInUp 1s ease forwards;
    transform: translateY(30px);
    opacity: 0;
    min-height: 420px; /* 🔹 Tinggi konsisten agar layout stabil */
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

/* Title */
h2 {
    font-weight: 600;
    margin-bottom: 25px;
    font-size: 26px;
    color: #00e6ff;
    letter-spacing: 1px;
    text-shadow: 0 0 15px rgba(0, 230, 255, 0.6);
}

/* Input fields */
input[type="text"], input[type="password"] {
    width: 90%;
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

/* Button style */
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

button:disabled {
    background: #666;
    cursor: not-allowed;
    box-shadow: none;
}

/* Error message */
.error-message {
    background: rgba(255, 70, 70, 0.25);
    border: 1px solid rgba(255, 120, 120, 0.4);
    padding: 10px;
    border-radius: 10px;
    font-size: 13px;
    margin-bottom: 18px;
    animation: glowError 1.5s infinite alternate;
}

@keyframes glowError {
    from { box-shadow: 0 0 8px rgba(255, 0, 0, 0.3); }
    to { box-shadow: 0 0 16px rgba(255, 100, 100, 0.6); }
}

/* Success after countdown */
.success {
    background: rgba(0, 255, 100, 0.25);
    border: 1px solid rgba(0, 255, 150, 0.4);
    color: #00ffcc;
}

/* Link & text */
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

/* Floating glowing orbs */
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
<div class="container">
    <h2>✨ Login Sistem Aman</h2>
    <?php if (!empty($error_message)) : ?>
        <div class="error-message" id="error-message"><?= htmlspecialchars($error_message) ?></div>
    <?php endif; ?>
    <form method="POST" id="login-form">
        <input type="text" name="username" placeholder="Masukkan Username" required <?= $is_blocked ? "disabled" : "" ?>>
        <input type="password" name="password" placeholder="Masukkan Password" required <?= $is_blocked ? "disabled" : "" ?>>
        <div class="g-recaptcha" 
         data-sitekey="6LdM2PorAAAAAJPfil2fmYYgJiYHnjEhuwLjOVMK" 
         style="margin: 10px 0;">
    </div>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
        <button type="submit" name="login" <?= $is_blocked ? "disabled" : "" ?>>Masuk</button>
        <p>Belum punya akun? <a href="register.php">Daftar sekarang</a></p>
    </form>
</div>
<?php if ($is_blocked && $remaining_seconds > 0): ?>
<script>
let remaining = <?= $remaining_seconds ?>;
const form = document.getElementById('login-form');
const errorDiv = document.getElementById('error-message');
const countdown = setInterval(() => {
    if (remaining <= 0) {
        clearInterval(countdown);
        errorDiv.classList.add("success");
        errorDiv.innerText = "✅ Waktu blokir habis. Silakan login kembali.";
        form.querySelectorAll('input, button').forEach(el => el.disabled = false);
    } else {
        let minutes = Math.floor(remaining / 60);
        let seconds = remaining % 60;
        errorDiv.innerText = `⏳ Akun dibekukan sementara. Coba lagi dalam ${minutes} menit ${seconds} detik.`;
        remaining--;
    }
}, 1000);
</script>
<?php endif; ?>
</body>
</html>
