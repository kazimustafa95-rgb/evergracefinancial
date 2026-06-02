<?php
session_start();
ob_start();
header('Content-Type: application/json');

register_shutdown_function(function () {
    $error = error_get_last();
    if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'error' => ['message' => 'Stripe server error: ' . $error['message']],
        ]);
    }
});

try {
    $rootConfig = __DIR__ . '/../../config.php';
    $dbConfig = __DIR__ . '/../../db/config.php';

    if (file_exists($rootConfig)) {
        require_once $rootConfig;
    }

    if (file_exists($dbConfig)) {
        require_once $dbConfig;
    }

    if (!file_exists($rootConfig) && !file_exists($dbConfig)) {
        throw new Exception('Database config file was not found.');
    }
} catch (Throwable $e) {
    echo json_encode(['success' => false, 'error' => ['message' => $e->getMessage()]]);
    exit;
}

$db_conn = null;
foreach (['conn', 'db', 'mysqli', 'connection'] as $connectionVar) {
    if (isset($$connectionVar) && $$connectionVar instanceof mysqli) {
        $db_conn = $$connectionVar;
        break;
    }
}

if (!$db_conn && defined('DB_HOST') && defined('DB_USERNAME') && defined('DB_PASSWORD') && defined('DB_NAME')) {
    $db_conn = mysqli_connect(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
}

if (!$db_conn) {
    echo json_encode(['success' => false, 'error' => ['message' => 'Database connection was not found.']]);
    exit;
}

if (mysqli_connect_errno()) {
    echo json_encode(['success' => false, 'error' => ['message' => 'Database connection failed: ' . mysqli_connect_error()]]);
    exit;
}

function json_fail($message, $statusCode = 400)
{
    http_response_code($statusCode);
    echo json_encode(['success' => false, 'error' => ['message' => $message]]);
    exit;
}

function first_existing_value($row, $keys)
{
    foreach ($keys as $key) {
        if (isset($row[$key]) && $row[$key] !== '') {
            return $row[$key];
        }
    }

    return '';
}

function add_if_column_exists(&$data, $columns, $columnNames, $value)
{
    foreach ($columnNames as $columnName) {
        if (in_array($columnName, $columns, true)) {
            $data[$columnName] = $value;
            return;
        }
    }
}

$payload = json_decode(file_get_contents('php://input'), true);
if (!is_array($payload)) {
    json_fail('Invalid Stripe payment request.');
}

$amount = isset($payload['amount']) ? (float) $payload['amount'] : 0;
$donationAmount = isset($payload['total_donation_price']) ? (float) $payload['total_donation_price'] : $amount;
$tipAmount = isset($payload['evergracetip_field']) ? (float) $payload['evergracetip_field'] : 0;
$paymentMethod = trim($payload['payment_method'] ?? '');
$nameForPayment = trim($payload['name_for_payment'] ?? '');
$dontDisplay = trim($payload['dont_display'] ?? 'Yes');
$fundraiserId = isset($payload['fundraiser_id']) ? (int) $payload['fundraiser_id'] : 0;

if ($fundraiserId <= 0) {
    json_fail('Fundraiser is missing.');
}

if ($amount <= 0) {
    json_fail('Donation amount is invalid.');
}

if ($paymentMethod === '') {
    json_fail('Stripe payment method is missing.');
}

$gatewayQuery = mysqli_query($db_conn, "SELECT * FROM payment_gateways WHERE gateway_name='stripe' LIMIT 1");
if (!$gatewayQuery || mysqli_num_rows($gatewayQuery) === 0) {
    json_fail('Stripe gateway settings were not found.');
}

$gateway = mysqli_fetch_assoc($gatewayQuery);
$mode = strtolower($gateway['mode'] ?? 'test');
$secretKey = $mode === 'test'
    ? first_existing_value($gateway, ['t_sk', 'test_sk', 'test_secret_key', 'secret_key'])
    : first_existing_value($gateway, ['sk', 'live_sk', 'live_secret_key', 'secret_key']);

if ($secretKey === '' || strpos($secretKey, 'sk_') !== 0) {
    json_fail('Stripe secret key is missing. Please check Stripe gateway settings.');
}

$currency = strtolower($GLOBALS['currency'] ?? 'usd');
$paymentIntentPayload = [
    'amount' => (int) round($amount * 100),
    'currency' => $currency,
    'payment_method' => $paymentMethod,
    'confirm' => 'true',
    'payment_method_types[]' => 'card',
    'metadata[fundraiser_id]' => (string) $fundraiserId,
    'metadata[donation_amount]' => (string) $donationAmount,
    'metadata[tip_amount]' => (string) $tipAmount,
];

if ($nameForPayment !== '') {
    $paymentIntentPayload['metadata[donor_name]'] = $nameForPayment;
}

$ch = curl_init('https://api.stripe.com/v1/payment_intents');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => http_build_query($paymentIntentPayload),
    CURLOPT_USERPWD => $secretKey . ':',
    CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
]);

$stripeResponse = curl_exec($ch);
$stripeError = curl_error($ch);
$stripeStatus = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($stripeResponse === false) {
    json_fail($stripeError ?: 'Unable to connect to Stripe.', 502);
}

$paymentIntent = json_decode($stripeResponse, true);
if ($stripeStatus >= 400 || isset($paymentIntent['error'])) {
    json_fail($paymentIntent['error']['message'] ?? 'Stripe payment failed.', 402);
}

$paidStatuses = ['succeeded', 'requires_capture'];
if (!in_array($paymentIntent['status'] ?? '', $paidStatuses, true)) {
    json_fail('Stripe payment was not completed. Status: ' . ($paymentIntent['status'] ?? 'unknown'), 402);
}

$columnsResult = mysqli_query($db_conn, "SHOW COLUMNS FROM donations");
if (!$columnsResult) {
    json_fail('Donations table was not found.');
}

$columns = [];
while ($column = mysqli_fetch_assoc($columnsResult)) {
    $columns[] = $column['Field'];
}

$insertData = [];
add_if_column_exists($insertData, $columns, ['fundraiser_id'], $fundraiserId);
add_if_column_exists($insertData, $columns, ['donated_amount', 'donation_amount'], $donationAmount);
add_if_column_exists($insertData, $columns, ['tip_amount', 'evergrace_tip', 'evergracetip'], $tipAmount);
add_if_column_exists($insertData, $columns, ['total_amount', 'amount'], $amount);
add_if_column_exists($insertData, $columns, ['donor_name', 'name_for_payment', 'name'], $nameForPayment);
add_if_column_exists($insertData, $columns, ['dont_display', 'is_anonymous', 'anonymous'], $dontDisplay);
add_if_column_exists($insertData, $columns, ['payment_method', 'payment_gateway', 'gateway'], 'stripe');
add_if_column_exists($insertData, $columns, ['transaction_id', 'payment_id', 'stripe_payment_id', 'order_id'], $paymentIntent['id']);
add_if_column_exists($insertData, $columns, ['payment_status', 'status'], 'completed');
add_if_column_exists($insertData, $columns, ['currency'], strtoupper($currency));

if (isset($_SESSION['user']['id'])) {
    add_if_column_exists($insertData, $columns, ['user_id', 'donor_id'], (int) $_SESSION['user']['id']);
}

if (in_array('created_at', $columns, true)) {
    $insertData['created_at'] = date('Y-m-d H:i:s');
}

if (empty($insertData['fundraiser_id']) || (!isset($insertData['donated_amount']) && !isset($insertData['donation_amount']))) {
    json_fail('Donation table columns do not match the Stripe donation data.');
}

$fieldNames = array_keys($insertData);
$placeholders = implode(',', array_fill(0, count($fieldNames), '?'));
$sql = 'INSERT INTO donations (`' . implode('`,`', $fieldNames) . '`) VALUES (' . $placeholders . ')';
$stmt = mysqli_prepare($db_conn, $sql);
if (!$stmt) {
    json_fail('Unable to prepare donation record.');
}

$types = '';
$values = [];
foreach ($insertData as $value) {
    if (is_int($value)) {
        $types .= 'i';
    } elseif (is_float($value)) {
        $types .= 'd';
    } else {
        $types .= 's';
    }
    $values[] = $value;
}

$bindParams = [$types];
foreach ($values as $key => $value) {
    $bindParams[] = &$values[$key];
}

call_user_func_array([$stmt, 'bind_param'], $bindParams);
if (!mysqli_stmt_execute($stmt)) {
    json_fail('Stripe payment was successful, but donation record could not be saved.');
}

$payId = mysqli_insert_id($db_conn);
echo json_encode([
    'success' => true,
    'pay_id' => $payId,
    'paymen_details' => $paymentIntent,
]);

ob_end_flush();
