<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.html");
    exit();
}

// Use a static hashed password for demo
$stored_hash = password_hash("password123", PASSWORD_DEFAULT);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];

    if (password_verify($current, $stored_hash)) {
        $new_hashed = password_hash($new, PASSWORD_DEFAULT);
        echo "Password changed successfully!";
        // In real use, save $new_hashed to DB
    } else {
        echo "Current password incorrect!";
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Change Password</title>
</head>

<body>
    <h2>Change Password</h2>
    <form method="POST">
        <label>Current Password:</label>
        <input type="password" name="current_password" required><br>
        <label>New Password:</label>
        <input type="password" name="new_password" required><br>
        <button type="submit">Change</button>
    </form>
    <a href="dashboard.php">Back</a>
</body>

</html>