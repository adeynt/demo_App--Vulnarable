<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Portal</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 { font-size: 2.5em; }
        .warning {
            background: #ffbb33;
            color: black;
            padding: 15px;
            text-align: center;
        }
        .nav {
            display: flex;
            background: #333;
        }
        .nav a {
            flex: 1;
            padding: 15px;
            color: white;
            text-align: center;
            text-decoration: none;
        }
        .nav a:hover {
            background: #555;
        }
        .content { padding: 40px; }
        .box {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>User Portal</h1>
            <p>Simple Information Management System</p>
        </div>

        <div class="warning">
            Prototype System – Not for production use.
        </div>

        <div class="nav">
            <a href="index.php">Home</a>
            <a href="sqli.php">User Data</a>
            <a href="xss.php">Feedback</a>
            <a href="csrf.php">Account Settings</a>
        </div>

        <div class="content">
            <h2>Welcome</h2>
            <p>This portal allows you to view user data, submit feedback, and manage basic account settings.</p>

            <div class="box">
                <h3>Features</h3>
                <ul>
                    <li>View user information</li>
                    <li>Submit comments and read feedback</li>
                    <li>Update account preferences</li>
                </ul>
            </div>

            <div class="box">
                <h3>System Status</h3>
                <p><strong>Database:</strong> <?php echo $conn ? "Connected" : "Not Connected"; ?></p>
                <p><strong>PHP Version:</strong> <?php echo phpversion(); ?></p>
                <p><strong>Server:</strong> <?php echo $_SERVER['SERVER_SOFTWARE']; ?></p>
            </div>
        </div>

        <div class="footer">
            <p>User Portal © 2024</p>
        </div>
    </div>
</body>
</html>