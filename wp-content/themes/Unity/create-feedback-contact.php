<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: POST, OPTIONS');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if (!function_exists('sanitize_text_field')) {
    $wpLoad = dirname(__DIR__, 3) . '/wp-load.php';
    if (file_exists($wpLoad)) {
        require_once $wpLoad;
    }
}

$input = json_decode(file_get_contents('php://input'), true);
$logFile = __DIR__ . '/submission-log.txt';
$logTime = date('Y-m-d H:i:s');

file_put_contents($logFile, "\n[$logTime] === New FEEDBACK submission ===\n", FILE_APPEND);
file_put_contents($logFile, "[$logTime] Input: " . json_encode($input) . "\n", FILE_APPEND);

$site = sanitize_text_field($input['site'] ?? '');
$message = sanitize_textarea_field($input['message'] ?? '');

if (!$site || !$message) {
    file_put_contents($logFile, "[$logTime] REJECTED - missing required fields\n", FILE_APPEND);
    http_response_code(400);
    echo json_encode(['error' => 'Please choose a site and enter your feedback.']);
    exit;
}

$whapiEndpoint = 'https://gate.whapi.cloud/messages/text';
$whapiToken = defined('GU_WHAPI_TOKEN') ? GU_WHAPI_TOKEN : '';
$whapiGroupId = defined('GU_FEEDBACK_WHAPI_GROUP_ID')
    ? GU_FEEDBACK_WHAPI_GROUP_ID
    : '120363413956282197@g.us';

if ($whapiToken && $whapiGroupId) {
    $waMessage = "*Feedback submission*\n" .
        "Site: $site\n" .
        "Message: $message";

    $ch = curl_init($whapiEndpoint);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . $whapiToken,
            'Content-Type: application/json',
        ],
        CURLOPT_POSTFIELDS => json_encode([
            'to' => $whapiGroupId,
            'body' => $waMessage,
        ]),
    ]);

    $waResp = curl_exec($ch);
    $waErr = curl_error($ch);
    $waHttp = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    file_put_contents($logFile, "[$logTime] WHAPI response (HTTP $waHttp): $waResp\n", FILE_APPEND);
    if ($waErr) {
        file_put_contents($logFile, "[$logTime] WHAPI curl error: $waErr\n", FILE_APPEND);
    }
} else {
    file_put_contents($logFile, "[$logTime] WHAPI not configured - skipping WhatsApp notification\n", FILE_APPEND);
}

http_response_code(200);
echo json_encode(['success' => true]);
