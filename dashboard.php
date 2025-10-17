<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.html");
    exit();
}

// Session timeout (10 minutes = 600 seconds)
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 600)) {
    session_unset();
    session_destroy();
    header("Location: index.html?timeout=true");
    exit();
}
$_SESSION['last_activity'] = time();

// Cookie info
if (isset($_COOKIE['user_info'])) {
    $user_info = json_decode($_COOKIE['user_info'], true);
    if ($user_info['ip'] === '::1') $user_info['ip'] = '127.0.0.1';
} else {
    $user_info = null;
}

$browser_info = $_SERVER['HTTP_USER_AGENT'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>

<body>
    <h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
    <p>Your IP: <?php echo $user_info['ip'] ?? 'N/A'; ?></p>
    <p>Browser Info: <?php echo htmlspecialchars($browser_info); ?></p>
    <p><a href="profile.php">Profile</a> | <a href="change_password.php">Change Password</a> | <a href="logout.php">Logout</a></p>
</body>

</html>