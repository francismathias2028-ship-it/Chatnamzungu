<?php
// callback.php - PayHero Webhook

// Log incoming data (for debugging)
file_put_contents('payhero_logs.txt', date('Y-m-d H:i:s') . " - " . json_encode($_POST) . "\n", FILE_APPEND);

// Get data from PayHero
$transaction_id = $_POST['transaction_id'] ?? '';
$status         = $_POST['status'] ?? '';           // "success" or "failed"
$amount         = $_POST['amount'] ?? '';
$phone          = $_POST['phone_number'] ?? '';
$reference      = $_POST['external_reference'] ?? '';

// Validate
if ($status === 'success' && $amount == 99) {
    // TODO: Activate premium for this user in your database
    // Example: Update user record, give premium badge, etc.
    
    http_response_code(200);
    echo "Payment successful - Premium activated";
} else {
    http_response_code(200); // Always return 200 to PayHero
    echo "Payment failed or invalid";
}
?>