<?php
// PHP Executor API
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

$secret = 'HOSTYOURWEB_SECRET_2024';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'POST only']);
    exit;
}

$key  = $_POST['secret'] ?? '';
$code = $_POST['code']   ?? '';

if ($key !== $secret) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

if (empty($code)) {
    echo json_encode(['error' => 'No code']);
    exit;
}

// Temp file banao
$tmpFile = tempnam(sys_get_temp_dir(), 'php_') . '.php';
file_put_contents($tmpFile, $code);

// Execute karo
$output = shell_exec('php ' . escapeshellarg($tmpFile) . ' 2>&1');
unlink($tmpFile);

echo json_encode(['output' => $output]);
?>
