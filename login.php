<?php
session_start();
ob_start();

// Hardcoded credentials (in real life, use a database)
$valid_username = "student";
$hashed_password = password_hash("password123", PASSWORD_DEFAULT);

// Track login attempts
if (!isset($_SESSION['attempts'])) {
    $_SESSION['attempts'] = 0;
}
if (!isset($_SESSION['last_attempt_time'])) {
    $_SESSION['last_attempt_time'] = 0;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $remember_me = isset($_POST['remember_me']);
    $captcha_answer = $_POST['captcha_answer'];
    $correct_answer = $_SESSION['captcha_answer'];

    // Check 5-minute lock
    if ($_SESSION['attempts'] >= 3 && time() - $_SESSION['last_attempt_time'] < 300) {
        die("Too many failed attempts. Try again after 5 minutes.");
    }

    // Verify CAPTCHA
    if ($captcha_answer != $correct_answer) {
        die("CAPTCHA incorrect!");
    }

    // Verify login
    if ($username === $valid_username && password_verify($password, $hashed_password)) {
        $_SESSION['username'] = $username;
        $_SESSION['last_activity'] = time(); // for session timeout

        $ip_address = $_SERVER['REMOTE_ADDR'];
        $browser = $_SERVER['HTTP_USER_AGENT'];

        // Cookie with IP and username
        setcookie('user_info', json_encode([
            'username' => $username,
            'ip' => $ip_address
        ]), time() + 3600, '/');

        // Remember me cookie (stores username)
        if ($remember_me) {
            setcookie('remembered_user', $username, time() + (86400 * 30), '/');
        } else {
            setcookie('remembered_user', '', time() - 3600, '/');
        }

        // Reset attempts
        $_SESSION['attempts'] = 0;

        header("Location: dashboard.php");
        exit();
    } else {
        $_SESSION['attempts']++;
        $_SESSION['last_attempt_time'] = time();
        echo "Invalid credentials. Please try again.";
    }
}
ob_end_flush();
