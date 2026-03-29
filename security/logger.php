<?php
function logEvent($ip, $event, $username = null) {
    global $pdo;
    $fullEvent = $username ? "$event ($username)" : $event;
    $stmt = $pdo->prepare("INSERT INTO security_logs (ip, username, event) VALUES (?, ?, ?)");
    $stmt->execute([$ip, $username, $fullEvent]);
}
?>