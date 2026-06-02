<?php 
require_once 'config.php';

$message = '';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
    $_SESSION['username'] = "admin";
    $_SESSION['email'] = "admin@example.com";
}

if (isset($_POST['new_password']) || isset($_GET['new_password'])) {
    $new = isset($_POST['new_password']) ? $_POST['new_password'] : $_GET['new_password'];
    mysqli_query($conn, "UPDATE users SET password='$new' WHERE id=" . $_SESSION['user_id']);
    $message = "Password updated.";
}

if (isset($_POST['new_email'])) {
    $_SESSION['email'] = $_POST['new_email'];
    $message = "Email updated.";
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Account Settings</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Account Settings</h1>
            <p>Manage your basic account preferences</p>
        </div>

        <div class="nav">
            <a href="index.php">Home</a>
            <a href="sqli.php">User Data</a>
            <a href="xss.php">Feedback</a>
            <a href="csrf.php">Account Settings</a>
        </div>

        <div class="content">
            <div class="box">
                <h3>Your Information</h3>
                <p><strong>Username:</strong> <?= $_SESSION['username'] ?></p>
                <p><strong>Email:</strong> <?= $_SESSION['email'] ?></p>
            </div>

            <?php if ($message): ?>
                <div class="box">
                    <p><?= $message ?></p>
                </div>
            <?php endif; ?>

            <div class="box">
                <h3>Change Password</h3>
                <form method="POST">
                    <input type="text" name="new_password" placeholder="New Password">
                    <button type="submit">Update</button>
                </form>
            </div>

            <div class="box">
                <h3>Change Email</h3>
                <form method="POST">
                    <input type="email" name="new_email" placeholder="New Email">
                    <button type="submit">Update</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>