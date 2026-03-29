<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security Lab</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Web Security Lab</h1>
        <p>Simulate attacks: Brute force, SQLi. Toggle protections in config/db.php.</p>
        <ul>
            <li><a href="auth/register.php">Register</a></li>
            <li><a href="auth/login.php">Login (Try SQLi: ' OR 1=1 #)</a></li>
        </ul>
        <details>
            <summary>Demo Credentials</summary>
            <p>admin/admin or user/user</p>
        </details>
    </div>
</body>
</html>