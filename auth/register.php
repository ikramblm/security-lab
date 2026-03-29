<?php
session_start();
require '../config/db.php';
require '../security/logger.php';
require '../security/rate_limit.php';

$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!checkRateLimit($ip, 'register')) {
        $error = 'Too many register attempts. Try later.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (strlen($username) < 3 || strlen($password) < 6) {
            $error = 'Username >=3 chars, password >=6.';
        } else {
            logEvent($ip, "Register attempt: $username");
            $hash = password_hash($password, PASSWORD_BCRYPT);
            try {
                if (VULNERABLE_MODE) {
                    // VULNERABLE SQLi
                    $pdo->exec("INSERT INTO users (username, password_hash) VALUES ('$username', '$hash')");
                } else {
                    $stmt = $pdo->prepare("INSERT INTO users (username, password_hash) VALUES (?, ?)");
                    $stmt->execute([$username, $hash]);
                }
                $success = "Registered! <a href='login.php'>Login</a>";
                incrementAttempts($ip, 'register');
            } catch (PDOException $e) {
                $error = 'Username exists or DB error.';
                logEvent($ip, "Register failed: $username - " . $e->getMessage());
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Register</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
    <form method="POST">
        <input name="username" placeholder="Username" value="<?php echo htmlspecialchars($username ?? ''); ?>" required>
        <input type="password" name="password" placeholder="Password" required>
        <button>Register</button>
        <?php
        if ($error) echo "<p class='error'>$error</p>";
        if ($success) echo "<p class='success'>$success</p>";
        ?>
    </form>
    <a href="login.php">Login</a> | <a href="../index.php">Home</a>
</body>
</html>