<?php
session_start();
require '../config/db.php';
require '../security/logger.php';
require '../security/rate_limit.php';

$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    logEvent($ip, 'Login attempt');
    if (!checkRateLimit($ip, 'login')) {
        $error = 'IP blocked: too many failed logins.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        try {
            if (VULNERABLE_MODE) {
                // VULNERABLE: SQLi + no hash check
                $query = "SELECT * FROM users WHERE username='$username' AND password_hash='$password'";
                $stmt = $pdo->query($query);
                $user = $stmt->fetch();
            } else {
                // SECURE
                $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
                $stmt->execute([$username]);
                $user = $stmt->fetch();
                if (!$user || !password_verify($password, $user['password_hash'])) {
                    $user = false;
                }
            }
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                logEvent($ip, "Login success: {$user['username']}");
                header('Location: ../dashboard/' . ($user['role'] === 'admin' ? 'admin.php' : 'user.php'));
                exit;
            } else {
                incrementAttempts($ip, 'login');
                $error = 'Invalid credentials.';
                logEvent($ip, "Login fail: $username");
            }
        } catch (PDOException $e) {
            $error = 'Login error.';
            logEvent($ip, "Login SQL error: " . $e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Login</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
    <h2>Login (SQLi Demo if vulnerable)</h2>
    <form method="POST">
        <input name="username" placeholder="Username" required autofocus>
        <input type="password" name="password" placeholder="Password" required>
        <button>Login</button>
    </form>
    <?php if ($error) echo "<p class='error'>$error</p>"; ?>
    <p>Demo: admin/admin | SQLi: <code>' OR 1=1 #</code></p>
    <a href="register.php">Register</a> | <a href="../index.php">Home</a>
</body>
</html>