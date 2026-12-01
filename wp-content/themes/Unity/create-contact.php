<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");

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

require_once __DIR__ . '/otc-sales-db.php';

$input = json_decode(file_get_contents("php://input"), true);

$logFile = __DIR__ . '/submission-log.txt';
$logTime = date('Y-m-d H:i:s');
file_put_contents($logFile, "\n[$logTime] === New submission ===\n", FILE_APPEND);
$logInput = $input;
if (isset($logInput['signature']) && $logInput['signature'] !== '') {
    $logInput['signature'] = '[signature image: ' . strlen($logInput['signature']) . ' bytes]';
}
file_put_contents($logFile, "[$logTime] Input: " . json_encode($logInput) . "\n", FILE_APPEND);

$email = $input['email'] ?? '';

// Validate UK mobile number
$phone = $input['phone'] ?? '';
$phoneClean = preg_replace('/\s+/', '', $phone);
if (!preg_match('/^07\d{9}$/', $phoneClean)) {
    file_put_contents($logFile, "[$logTime] REJECTED - invalid phone number: $phone\n", FILE_APPEND);
    http_response_code(400);
    echo json_encode(["error" => "Invalid phone number. Please enter a valid UK mobile number."]);
    exit;
}
$input['phone'] = $phoneClean;

// Validate date of birth — must be 16 or older
$dob = $input['dob'] ?? '';
if ($dob) {
    $dobTs = strtotime($dob);
    if ($dobTs !== false) {
        $minDob = strtotime('-16 years');
        if ($dobTs > $minDob) {
            file_put_contents($logFile, "[$logTime] REJECTED - user under 16, dob: $dob\n", FILE_APPEND);
            http_response_code(400);
            echo json_encode(["error" => "You must be 16 or older to purchase a day pass."]);
            exit;
        }
    }
}

$apiBase = defined('GU_CRM_API_BASE') ? GU_CRM_API_BASE : "https://gruz8.ashbourne-crm.com/api/3";
$apiToken = defined('GU_CRM_API_TOKEN') ? GU_CRM_API_TOKEN : "";

// Step 1: Create the contact
$contactData = json_encode([
    "contact" => [
        "email"     => $input["email"],
        "firstName" => $input["firstName"],
        "phone"     => $input["phone"]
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

$response = curl_exec($ch);
$curlError = curl_error($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

file_put_contents($logFile, "[$logTime] Contact sync response (HTTP $httpCode): $response\n", FILE_APPEND);
if ($curlError) file_put_contents($logFile, "[$logTime] Curl error: $curlError\n", FILE_APPEND);

$result = json_decode($response, true);

// If contact creation failed, return error
if ($httpCode >= 400 || !isset($result['contact']['id'])) {
    file_put_contents($logFile, "[$logTime] FAILED - returning 500\n", FILE_APPEND);
    http_response_code(500);
    echo $response;
    exit;
}

$contactId = $result['contact']['id'];

// Step 2: Add contact to "Day Pass Leads" list
$listId = 6;
$listPayload = json_encode([
    "contactList" => [
        "list"    => $listId,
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
curl_exec($ch);
curl_close($ch);

// Step 3: Attach custom field values
// Field IDs for the gruz8.ashbourne-crm.com account
$fieldIds = [
    'visitDate'       => 33,
    'hearAbout'       => 34,
    'site'            => 35,
    'marketing'       => 36,
    'dob'             => 2,
    'parq'            => 37,
    'signature'       => 38
];

// The "Minor consent" field (tag %MINOR_CONSENT%) is resolved by its tag at
// runtime so we never depend on a hardcoded numeric ID. Only looked up when a
// 16-17 year old has actually ticked the box.
$guardianConsentValue = $input['guardianConsent'] ?? '';
if ($guardianConsentValue !== '') {
    $ch = curl_init("$apiBase/fields?limit=100");
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json",
        "Api-Token: $apiToken"
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $fieldsResp = curl_exec($ch);
    curl_close($ch);
    $fieldsData = json_decode($fieldsResp, true);
    if (isset($fieldsData['fields']) && is_array($fieldsData['fields'])) {
        foreach ($fieldsData['fields'] as $f) {
            if (isset($f['perstag']) && $f['perstag'] === 'MINOR_CONSENT') {
                $fieldIds['guardianConsent'] = $f['id'];
                break;
            }
        }
    }
    if (!isset($fieldIds['guardianConsent'])) {
        file_put_contents($logFile, "[$logTime] WARNING - MINOR_CONSENT field not found in CRM\n", FILE_APPEND);
    }
}

// Convert date from YYYY-MM-DD to MM/DD/YYYY for CRM
$visitDate = $input['visitDate'] ?? '';
if ($visitDate && strpos($visitDate, '-') !== false) {
    $parts = explode('-', $visitDate);
    $visitDate = $parts[1] . '/' . $parts[2] . '/' . $parts[0];
}

// Convert date of birth to MM/DD/YYYY for CRM
$dob = $input['dob'] ?? '';
if ($dob && strpos($dob, '-') !== false) {
    $parts = explode('-', $dob);
    $dob = $parts[1] . '/' . $parts[2] . '/' . $parts[0];
}

// Save the drawn signature (base64 PNG) to a file and store its URL in the CRM.
// The whole block is best-effort: if anything here fails, the submission still
// completes normally — the signature is simply left blank.
$signatureUrl = '';
try {
    $sig = $input['signature'] ?? '';
    if ($sig && strpos($sig, 'data:image') === 0) {
        $commaPos = strpos($sig, ',');
        if ($commaPos !== false) {
            $bin = base64_decode(substr($sig, $commaPos + 1));
            if ($bin !== false && strlen($bin) > 0) {
                $sigDir = __DIR__ . '/uploads/signatures';
                if (!is_dir($sigDir)) @mkdir($sigDir, 0755, true);
                $sigName = 'sig_' . $contactId . '_' . time() . '.png';
                if (@file_put_contents($sigDir . '/' . $sigName, $bin) !== false) {
                    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
                    $host = $_SERVER['HTTP_HOST'] ?? '';
                    $dirPath = rtrim(dirname(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH)), '/');
                    $signatureUrl = $scheme . '://' . $host . $dirPath . '/uploads/signatures/' . $sigName;
                    file_put_contents($logFile, "[$logTime] Signature saved: $signatureUrl\n", FILE_APPEND);
                } else {
                    file_put_contents($logFile, "[$logTime] Signature save FAILED (dir not writable?)\n", FILE_APPEND);
                }
            }
        }
    }
} catch (\Throwable $e) {
    $signatureUrl = '';
    file_put_contents($logFile, "[$logTime] Signature save ERROR: " . $e->getMessage() . "\n", FILE_APPEND);
}

$customFields = [
    ['field' => $fieldIds['visitDate'],       'value' => $visitDate],
    ['field' => $fieldIds['dob'],             'value' => $dob],
    ['field' => $fieldIds['hearAbout'],       'value' => $input['hearAbout'] ?? ''],
    ['field' => $fieldIds['site'],            'value' => $input['site'] ?? ''],
    ['field' => $fieldIds['marketing'],       'value' => $input['marketing'] ?? 'No'],
    ['field' => $fieldIds['parq'],            'value' => $input['parq'] ?? ''],
    ['field' => $fieldIds['signature'],       'value' => $signatureUrl]
];

// Only send guardian consent when the field was resolved in the CRM
if (isset($fieldIds['guardianConsent'])) {
    $customFields[] = ['field' => $fieldIds['guardianConsent'], 'value' => $guardianConsentValue];
}

// Send all custom field values in parallel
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
    $handles[] = ['ch' => $ch, 'field' => $fieldValue['field']];
}

do {
    $status = curl_multi_exec($mh, $running);
    curl_multi_select($mh);
} while ($running > 0);

foreach ($handles as $h) {
    $ch = $h['ch'];
    $fcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($fcode >= 400) {
        $fbody = curl_multi_getcontent($ch);
        file_put_contents($logFile, "[$logTime] Field {$h['field']} REJECTED (HTTP $fcode): $fbody\n", FILE_APPEND);
    }
    curl_multi_remove_handle($mh, $ch);
    curl_close($ch);
}
curl_multi_close($mh);

// Record OTC drink sale if selected
if (!empty($input['drink'])) {
    unity_record_otc_sale([
        'site'          => $input['site'] ?? '',
        'drink'         => $input['drink'] ?? '',
        'customer_name' => $input['firstName'] ?? '',
        'email'         => $input['email'] ?? '',
        'phone'         => $input['phone'] ?? '',
        'visit_date'    => $input['visitDate'] ?? '',
    ]);
    file_put_contents($logFile, "[$logTime] OTC Sale recorded: {$input['drink']} for site {$input['site']}\n", FILE_APPEND);
}

// Return success with contact data
file_put_contents($logFile, "[$logTime] SUCCESS - contactId: $contactId\n", FILE_APPEND);
http_response_code(200);
echo json_encode(["success" => true, "contactId" => $contactId]);
