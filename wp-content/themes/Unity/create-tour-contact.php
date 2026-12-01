<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Load credentials from wp-config.php (constants only, no plugins/theme) so secrets stay out of the theme
if (!defined('GU_CRM_API_TOKEN')) {
    if (!defined('SHORTINIT')) define('SHORTINIT', true);
    $wpLoad = dirname(__DIR__, 3) . '/wp-load.php';
    if (file_exists($wpLoad)) require_once $wpLoad;
}

// Support a lightweight GET endpoint to list booked times for a date+location
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'bookedSlots') {
    $date     = $_GET['date'] ?? '';
    $location = $_GET['location'] ?? '';

    // Expect date in YYYY-MM-DD (as used on the client)
    $displayDate = '';
    if ($date) {
        $ts = strtotime($date);
        if ($ts !== false) $displayDate = date('d/m/Y', $ts);
    }

    $bookingsFile = __DIR__ . '/bookings.json';
    $bookedTimes = [];

    if (file_exists($bookingsFile)) {
        $fh = fopen($bookingsFile, 'r');
        if ($fh) {
            if (flock($fh, LOCK_SH)) {
                $json = stream_get_contents($fh);
                flock($fh, LOCK_UN);
                if ($json) {
                    $data = json_decode($json, true);
                    $key = $location . '|' . $displayDate;
                    if (!empty($data[$key]) && is_array($data[$key])) {
                        $bookedTimes = array_keys($data[$key]);
                    }
                }
            }
            fclose($fh);
        }
    }

    header('Content-Type: application/json');
    echo json_encode(['date' => $displayDate, 'location' => $location, 'booked' => $bookedTimes]);
    exit;
}

$input = json_decode(file_get_contents("php://input"), true);

$logFile = __DIR__ . '/submission-log.txt';
$logTime = date('Y-m-d H:i:s');
file_put_contents($logFile, "\n[$logTime] === New TOUR submission ===\n", FILE_APPEND);
file_put_contents($logFile, "[$logTime] Input: " . json_encode($input) . "\n", FILE_APPEND);

// Validate required fields
$email     = $input['email'] ?? '';
$firstName = $input['firstName'] ?? '';
$phone     = $input['phone'] ?? '';
$location  = $input['location'] ?? '';
$tourDate  = $input['tourDate'] ?? '';
$tourTime  = $input['tourTime'] ?? '';
$consent   = isset($input['consent']) ? filter_var($input['consent'], FILTER_VALIDATE_BOOLEAN) : false;

if (!$firstName || !$email || !$phone || !$location || !$tourDate || !$tourTime || !$consent) {
    file_put_contents($logFile, "[$logTime] REJECTED - missing required fields or consent not given\n", FILE_APPEND);
    http_response_code(400);
    echo json_encode(["error" => "All fields are required and consent must be given"]);
    exit;
}

file_put_contents($logFile, "[$logTime] Consent: " . ($consent ? '1' : '0') . "\n", FILE_APPEND);

// Prepare display/formatted dates
$displayDate = '';
if ($tourDate) {
    $ts = strtotime($tourDate);
    if ($ts !== false) {
        $displayDate = date('d/m/Y', $ts); // user-requested d/m/y
    }
}

// Validate email format and domain
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    file_put_contents($logFile, "[$logTime] REJECTED - invalid email format: $email\n", FILE_APPEND);
    http_response_code(400);
    echo json_encode(["error" => "Invalid email format"]);
    exit;
}
$domain = substr(strrchr($email, '@'), 1);
if (!checkdnsrr($domain, 'MX') && !checkdnsrr($domain, 'A')) {
    file_put_contents($logFile, "[$logTime] REJECTED - domain does not exist: $domain\n", FILE_APPEND);
    http_response_code(400);
    echo json_encode(["error" => "Email domain does not exist"]);
    exit;
}

$apiBase  = defined('GU_CRM_API_BASE') ? GU_CRM_API_BASE : "https://gruz8w.ashbourne-crm.com/api/3";
$apiToken = defined('GU_CRM_API_TOKEN') ? GU_CRM_API_TOKEN : "";

// Before creating: check local bookings store to avoid double-booking
$bookingsFile = __DIR__ . '/bookings.json';
$bookingKey = $location . '|' . $displayDate;
if ($displayDate && $location && $tourTime) {
    // Acquire exclusive lock and read current bookings
    if (!file_exists($bookingsFile)) {
        // create empty file
        file_put_contents($bookingsFile, json_encode(new stdClass()));
    }
    $bf = fopen($bookingsFile, 'c+');
    if ($bf) {
        if (flock($bf, LOCK_EX)) {
            $contents = stream_get_contents($bf);
            $data = $contents ? json_decode($contents, true) : [];
            if (!is_array($data)) $data = [];
            if (!empty($data[$bookingKey]) && isset($data[$bookingKey][$tourTime])) {
                // Slot already taken
                flock($bf, LOCK_UN);
                fclose($bf);
                file_put_contents($logFile, "[$logTime] REJECTED - slot already booked: $bookingKey @ $tourTime\n", FILE_APPEND);
                http_response_code(409);
                echo json_encode(["error" => "Slot already booked"]);
                exit;
            }
            // keep file handle open; we'll add the booking after success
            // rewind for later writes
            rewind($bf);
        } else {
            fclose($bf);
        }
    }
} else {
    $bf = null;
}

// Step 1: Create / sync the contact
$contactData = json_encode([
    "contact" => [
        "email"     => $email,
        "firstName" => $firstName,
        "phone"     => $phone
    ]
]);

$ch = curl_init("$apiBase/contact/sync");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $contactData);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Api-Token: $apiToken"
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 15);

$response  = curl_exec($ch);
$curlError = curl_error($ch);
$httpCode  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

file_put_contents($logFile, "[$logTime] Contact sync response (HTTP $httpCode): $response\n", FILE_APPEND);
if ($curlError) file_put_contents($logFile, "[$logTime] Curl error: $curlError\n", FILE_APPEND);

$result = json_decode($response, true);

if ($httpCode >= 400 || !isset($result['contact']['id'])) {
    file_put_contents($logFile, "[$logTime] FAILED - returning 500\n", FILE_APPEND);
    http_response_code(500);
    echo $response;
    exit;
}

$contactId = $result['contact']['id'];

// Step 2: Add contact to list 7 (Tour Requests)
$listPayload = json_encode([
    "contactList" => [
        "list"    => 7,
        "contact" => $contactId,
        "status"  => 1
    ]
]);

$ch = curl_init("$apiBase/contactLists");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $listPayload);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Api-Token: $apiToken"
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$listResponse = curl_exec($ch);
$listHttpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

file_put_contents($logFile, "[$logTime] List 7 add response (HTTP $listHttpCode): $listResponse\n", FILE_APPEND);

// Step 3: Attach custom field values (site + visit date + tour time)
$fieldIds = [
    'visitDate' => 25,
    'site'      => 27,
    'tourTime'  => 29
];

// If your CRM has a custom field for GDPR consent, set it here.
// Replace the value below (30) with the real field id for "consent" in your CRM.
$fieldIds['consent'] = 30;

// Convert date from YYYY-MM-DD to MM/DD/YYYY for CRM
$formattedDate = $tourDate;
if ($tourDate && strpos($tourDate, '-') !== false) {
    $parts = explode('-', $tourDate);
    $formattedDate = $parts[1] . '/' . $parts[2] . '/' . $parts[0];
}

$customFields = [
    ['field' => $fieldIds['visitDate'], 'value' => $formattedDate],
    ['field' => $fieldIds['site'],      'value' => $location],
    ['field' => $fieldIds['tourTime'],  'value' => $tourTime]
];

// Include consent (store as '1'/'0') if field id present
if (!empty($fieldIds['consent'])) {
    $customFields[] = ['field' => $fieldIds['consent'], 'value' => $consent ? '1' : '0'];
}

$mh = curl_multi_init();
$handles = [];

foreach ($customFields as $fieldValue) {
    if (empty($fieldValue['value'])) continue;

    $payload = json_encode([
        "fieldValue" => [
            "contact" => $contactId,
            "field"   => $fieldValue['field'],
            "value"   => $fieldValue['value']
        ]
    ]);

    $ch = curl_init("$apiBase/fieldValues");
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json",
        "Api-Token: $apiToken"
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_multi_add_handle($mh, $ch);
    $handles[] = $ch;
}

do {
    $status = curl_multi_exec($mh, $running);
    curl_multi_select($mh);
} while ($running > 0);

foreach ($handles as $ch) {
    curl_multi_remove_handle($mh, $ch);
    curl_close($ch);
}
curl_multi_close($mh);

file_put_contents($logFile, "[$logTime] SUCCESS - Tour contactId: $contactId\n", FILE_APPEND);

// Record the successful booking in bookings.json (thread-safe)
if (isset($bf) && is_resource($bf)) {
    // read current contents
    fseek($bf, 0);
    $cur = stream_get_contents($bf);
    $data = $cur ? json_decode($cur, true) : [];
    if (!is_array($data)) $data = [];
    if (empty($data[$bookingKey])) $data[$bookingKey] = [];
    $data[$bookingKey][$tourTime] = [
        'contactId' => $contactId,
        'created'   => $logTime
    ];
    // write back
    ftruncate($bf, 0);
    rewind($bf);
    fwrite($bf, json_encode($data));
    fflush($bf);
    flock($bf, LOCK_UN);
    fclose($bf);
    file_put_contents($logFile, "[$logTime] Booking recorded: $bookingKey @ $tourTime\n", FILE_APPEND);
}
// ── WhatsApp group notification via WHAPI (gate.whapi.cloud) ──
$whapiEndpoint = 'https://gate.whapi.cloud/messages/text';
// WHAPI credentials (loaded from wp-config.php constants)
$whapiToken   = defined('GU_WHAPI_TOKEN') ? GU_WHAPI_TOKEN : '';
$whapiGroupId = defined('GU_WHAPI_GROUP_ID') ? GU_WHAPI_GROUP_ID : '';

if ($whapiToken && $whapiGroupId) {
    $waMessage = "*Tour enquiry*\n" .
                 "Name: $firstName\n" .
                 "Email: $email\n" .
                 "Phone: $phone\n" .
                 "Location: $location\n" .
                 "Date: $displayDate\n" .
                 "Time: $tourTime";

    $ch = curl_init($whapiEndpoint);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . $whapiToken,
            'Content-Type: application/json',
        ],
        CURLOPT_POSTFIELDS => json_encode([
            'to'   => $whapiGroupId,
            'body' => $waMessage,
        ]),
    ]);

    $waResp = curl_exec($ch);
    $waErr  = curl_error($ch);
    $waHttp = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    file_put_contents($logFile, "[$logTime] WHAPI response (HTTP $waHttp): $waResp\n", FILE_APPEND);
    if ($waErr) file_put_contents($logFile, "[$logTime] WHAPI curl error: $waErr\n", FILE_APPEND);
} else {
    file_put_contents($logFile, "[$logTime] WHAPI not configured - skipping WhatsApp notification\n", FILE_APPEND);
}
http_response_code(200);
echo json_encode(["success" => true, "contactId" => $contactId]);
