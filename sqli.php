<?php 
require_once 'config.php';

$result = '';
$users = [];

if (isset($_GET['id'])) {
    $id = $_GET['id']; // intentionally unsanitized
    $query = "SELECT * FROM users WHERE id = $id";
    $exec = mysqli_query($conn, $query);
    if ($exec) {
        while ($row = mysqli_fetch_assoc($exec)) {
            $users[] = $row;
        }
        $result = "Search completed.";
    }
}

if (isset($_GET['search'])) {
    $s = $_GET['search'];
    $query = "SELECT * FROM users WHERE username LIKE '%$s%'";
    $exec = mysqli_query($conn, $query);
    if ($exec) {
        while ($row = mysqli_fetch_assoc($exec)) {
            $users[] = $row;
        }
        $result = "Search completed.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>User Data</h1>
            <p>Search and view user information</p>
        </div>

        <div class="nav">
            <a href="index.php">Home</a>
            <a href="sqli.php">User Data</a>
            <a href="xss.php">Feedback</a>
            <a href="csrf.php">Account Settings</a>
        </div>

        <div class="content">
            <div class="box">
                <h3>Search by ID</h3>
                <form method="GET">
                    <input type="text" name="id" placeholder="Enter ID">
                    <button type="submit">Search</button>
                </form>
            </div>

            <div class="box">
                <h3>Search by Username</h3>
                <form method="GET">
                    <input type="text" name="search" placeholder="Enter Username">
                    <button type="submit">Search</button>
                </form>
            </div>

            <?php if ($result): ?>
                <div class="box">
                    <h4>Result</h4>
                    <?php if (!empty($users)): ?>
                        <table>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Role</th>
                            </tr>
                            <?php foreach ($users as $u): ?>
                                <tr>
                                    <td><?= $u['id'] ?></td>
                                    <td><?= $u['username'] ?></td>
                                    <td><?= $u['email'] ?></td>
                                    <td><?= $u['role'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </table>
                    <?php else: ?>
                        <p>No matching records.</p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>