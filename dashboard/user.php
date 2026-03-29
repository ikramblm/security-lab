<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}
require '../config/db.php';
require '../security/logger.php';
$ip = $_SERVER['REMOTE_ADDR'];
logEvent($ip, 'User dashboard access', $_SESSION['username']);
?>
<!DOCTYPE html>
<html>
<head><title>User Dashboard</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
    <h1>User Dashboard</h1>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
    <h3>Your Recent Logs</h3>
    <?php
    $stmt = $pdo->prepare("SELECT * FROM security_logs WHERE username = ? ORDER BY timestamp DESC LIMIT 10");
    $stmt->execute([$_SESSION['username']]);
    if ($logs = $stmt->fetchAll()) {
        echo '<ul>';
        foreach ($logs as $log) {
            echo '<li>' . htmlspecialchars($log['timestamp'] . ' - ' . $log['event']) . '</li>';
        }
        echo '</ul>';
    } else {
        echo '<p>No logs yet.</p>';
    }
    ?>
    <a href="../auth/logout.php">Logout</a>
</body>
</html>