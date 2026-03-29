<?php
function getRateData($ip, $type = 'login') {
    $file = RATE_FILE;
    $data = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
    return $data[$ip][$type] ?? ['count' => 0, 'last_reset' => time()];
}

function saveRateData($ip, $type, $data) {
    $file = RATE_FILE;
    $allData = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
    $allData[$ip][$type] = $data;
    // Cleanup old entries
    $allData = array_filter($allData, function($userData) {
        foreach ($userData as $tData) {
            if (time() - $tData['last_reset'] > BLOCK_SECONDS * 2) return false;
        }
        return true;
    }, ARRAY_FILTER_USE_BOTH);
    file_put_contents($file, json_encode($allData));
}

function checkRateLimit($ip, $type = 'login') {
    if (VULNERABLE_MODE) return true;
    $data = getRateData($ip, $type);
    if (time() - $data['last_reset'] > BLOCK_SECONDS) {
        $data = ['count' => 0, 'last_reset' => time()];
        saveRateData($ip, $type, $data);
    }
    return $data['count'] < MAX_LOGIN_ATTEMPTS;
}

function incrementAttempts($ip, $type = 'login') {
    $data = getRateData($ip, $type);
    $data['count']++;
    saveRateData($ip, $type, $data);
}
?>