    <?php
    session_start();
    if (!isset($_SESSION['username'])) {
        header("Location: index.html");
        exit();
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $new_username = $_POST['username'];
        $email = $_POST['email'];
        $_SESSION['username'] = $new_username;
        echo "Profile updated successfully!";
    }
    ?>
    <!DOCTYPE html>
    <html>

    <head>
        <title>Profile</title>
    </head>

    <body>
        <h2>Update Profile</h2>
        <form method="POST">
            <label>Username:</label>
            <input type="text" name="username" value="<?php echo $_SESSION['username']; ?>" required><br>
            <label>Email:</label>
            <input type="email" name="email" required><br>
            <button type="submit">Update</button>
        </form>
        <a href="dashboard.php">Back</a>
    </body>

    </html>