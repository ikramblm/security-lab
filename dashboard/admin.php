<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: user.php');
    exit;
}
require '../config/db.php';
require '../security/logger.php';
require '../security/rate_limit.php';

$ip = $_SERVER['REMOTE_ADDR'];
logEvent($ip, 'Admin dashboard access', $_SESSION['username']);

// Unblock IP
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['unblock_ip'])) {
    $unblockIp = trim($_POST['unblock_ip']);
    $file = RATE_FILE;
    if (file_exists($file)) {
        $data = json_decode(file_get_contents($file), true);
        unset($data[$unblockIp]);
        file_put_contents($file, json_encode($data));
        echo "<p>IP $unblockIp unblocked.</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Admin Dashboard</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
    <h1>Admin Security Dashboard</h1>
    <p>Logged as: <?php echo htmlspecialchars($_SESSION['username']); ?></p>

    <h3>Recent Security Logs</h3>
    <?php
    $stmt = $pdo->query("SELECT * FROM security_logs ORDER BY timestamp DESC LIMIT 50");
    echo '<table><tr><th>IP</th><th>Username</th><th>Event</th><th>Time</th></tr>';
    foreach ($stmt->fetchAll() as $log) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($log['ip']) . '</td>';
        echo '<td>' . htmlspecialchars($log['username'] ?? '-') . '</td>';
        echo '<td>' . htmlspecialchars($log['event']) . '</td>';
        echo '<td>' . $log['timestamp'] . '</td>';
        echo '</tr>';
    }
    echo '</table>';
    ?>

    <h3>Blocked IPs (Rate Limit)</h3>
    <?php
    $blocked = [];
    if (file_exists(RATE_FILE)) {
        $data = json_decode(file_get_contents(RATE_FILE), true);
        foreach ($data as $ip => $types) {
            foreach ($types as $t => $info) {
                if ($info['count'] >= MAX_LOGIN_ATTEMPTS) $blocked[] = $ip;
            }
        }
    }
    if ($blocked) {
        echo '<ul>';
        foreach (array_unique($blocked) as $bip) echo "<li>$bip <form method='POST' style='display:inline;'><input name='unblock_ip' value='$bip' hidden><button>Unblock</button></form></li>";
        echo '</ul>';
    } else {
        echo '<p>No blocked IPs.</p>';
    }
    ?>

    <a href="user.php">User View</a> | <a href="../auth/logout.php">Logout</a>
</body>
</html>