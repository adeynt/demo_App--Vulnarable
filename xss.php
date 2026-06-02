<?php 
require_once 'config.php';

$message = '';
$comments = [];

if (isset($_POST['comment'])) {
    $name = $_POST['name'];
    $comment = $_POST['comment']; // unsanitized
    mysqli_query($conn, "INSERT INTO comments (name, comment) VALUES ('$name', '$comment')");
    $message = "Feedback submitted.";
}

$r = mysqli_query($conn, "SELECT * FROM comments ORDER BY id DESC LIMIT 10");
while ($row = mysqli_fetch_assoc($r)) { 
    $comments[] = $row; 
}

$ref = isset($_GET['input']) ? $_GET['input'] : '';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Feedback Center</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Feedback Center</h1>
            <p>Share your thoughts and comments</p>
        </div>

        <div class="nav">
            <a href="index.php">Home</a>
            <a href="sqli.php">User Data</a>
            <a href="xss.php">Feedback</a>
            <a href="csrf.php">Account Settings</a>
        </div>

        <div class="content">
            <div class="box">
                <h3>Submit Feedback</h3>
                <form method="POST">
                    <input type="text" name="name" placeholder="Your Name">
                    <textarea name="comment" rows="4" placeholder="Your Comment"></textarea>
                    <button type="submit">Submit</button>
                </form>
            </div>

            <div class="box">
                <h3>Quick Input Preview</h3>
                <form method="GET">
                    <input type="text" name="input" placeholder="Try typing something...">
                    <button type="submit">Preview</button>
                </form>

                <?php if ($ref): ?>
                    <p><strong>Preview:</strong> <?= $ref ?></p>
                <?php endif; ?>
            </div>

            <div class="box">
                <h3>Recent Feedback</h3>
                <?php foreach ($comments as $c): ?>
                    <div style="margin-bottom:10px; padding:10px; background:white; border-radius:5px;">
                        <strong><?= $c['name'] ?></strong>
                        <p><?= $c['comment'] ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</body>
</html>