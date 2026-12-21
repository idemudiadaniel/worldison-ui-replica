<?php

/**
 * Worldison Academy
 * Paystack Payment Initialization
 *
 * Responsibilities:
 * - Authenticate user
 * - Validate local payment
 * - Build Paystack transaction payload
 * - Initialize transaction through Paystack API client
 * - Extract Paystack authorization URL
 * - Redirect customer to Paystack
 *
 * This file does NOT:
 * - Verify completed transactions
 * - Mark payments successful
 * - Create enrollments
 * - Create instructor earnings
 * - Send receipts
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();


/*
|--------------------------------------------------------------------------
| Dependencies
|--------------------------------------------------------------------------
*/

require_once "../inc/env.php";
require_once "../inc/db.php";
require_once "../inc/payment/paystack_api.php";


/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

if (empty($_SESSION['user_id'])) {

    header("Location: ../login.php");
    exit;
}

$userId = (int) $_SESSION['user_id'];


/*
|--------------------------------------------------------------------------
| Validate Payment Reference
|--------------------------------------------------------------------------
*/

$reference = trim(
    $_GET['ref'] ?? ''
);

if ($reference === '') {

    http_response_code(400);

    exit("Invalid payment reference.");
}


/*
|--------------------------------------------------------------------------
| Get Local Payment
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        p.*,
        u.email
    FROM payments p

    INNER JOIN users u
        ON u.id = p.user_id

    WHERE p.reference = ?

    LIMIT 1
");

$stmt->execute([
    $reference
]);

$payment = $stmt->fetch(
    PDO::FETCH_ASSOC
);


/*
|--------------------------------------------------------------------------
| Payment Not Found
|--------------------------------------------------------------------------
*/

if (!$payment) {

    http_response_code(404);

    exit("Payment record not found.");
}


/*
|--------------------------------------------------------------------------
| Verify Payment Ownership
|--------------------------------------------------------------------------
*/

if (
    (int) $payment['user_id'] !== $userId
) {

    http_response_code(403);

    exit("Access denied.");
}


/*
|--------------------------------------------------------------------------
| Verify Payment Method
|--------------------------------------------------------------------------
*/

if (
    $payment['method'] !== 'paystack'
) {

    http_response_code(400);

    exit(
        "This payment is not a Paystack transaction."
    );
}


/*
|--------------------------------------------------------------------------
| Already Successful
|--------------------------------------------------------------------------
*/

if (
    $payment['status'] === 'success'
) {

    header(
        "Location: ../admin/course-details.php?id=" .
        (int) $payment['course_id']
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| Validate Payment Status
|--------------------------------------------------------------------------
*/

if (
    $payment['status'] !== 'pending'
) {

    http_response_code(400);

    exit(
        "This payment cannot be initialized."
    );
}


/*
|--------------------------------------------------------------------------
| Validate Amount
|--------------------------------------------------------------------------
*/

$amount = (float) $payment['amount'];

if ($amount <= 0) {

    http_response_code(400);

    exit("Invalid payment amount.");
}


/*
|--------------------------------------------------------------------------
| Callback URL
|--------------------------------------------------------------------------
*/

$callbackUrl = getenv(
    'PAYSTACK_CALLBACK'
);

if (!$callbackUrl) {

    $callbackUrl =
        'https://academy.worldison.org/payment/paystack_callback.php';
}


/*
|--------------------------------------------------------------------------
| Build Paystack Payload
|--------------------------------------------------------------------------
*/

$payload = [

    /*
     * Customer email.
     */
    'email' => $payment['email'],

    /*
     * Paystack expects the amount in kobo.
     *
     * ₦100.00
     * becomes
     * 10000
     */
    'amount' => (int) round(
        $amount * 100
    ),

    /*
     * Our local payment reference.
     */
    'reference' => $payment['reference'],

    /*
     * URL Paystack redirects the customer to
     * after payment.
     */
    'callback_url' => $callbackUrl,

    /*
     * Local transaction metadata.
     */
    'metadata' => [

        'payment_id' =>
            (int) $payment['id'],

        'user_id' =>
            (int) $payment['user_id'],

        'course_id' =>
            (int) $payment['course_id'],
    ],
];


/*
|--------------------------------------------------------------------------
| Initialize Transaction With Paystack
|--------------------------------------------------------------------------
*/

try {

    /*
     * IMPORTANT:
     *
     * paystackInitializeTransaction()
     * returns the Paystack transaction DATA array.
     *
     * Example:
     *
     * [
     *     'authorization_url' => 'https://checkout.paystack.com/...',
     *     'access_code'       => '...',
     *     'reference'         => '...'
     * ]
     */
    $transaction =
        paystackInitializeTransaction(
            $payload
        );

} catch (Throwable $e) {

    error_log(
        'Paystack initialization failed. ' .
        'Reference: ' . $reference .
        ' Error: ' . $e->getMessage()
    );

    http_response_code(502);

    exit(
        "Unable to initialize payment. " .
        "Please try again."
    );
}


/*
|--------------------------------------------------------------------------
| Extract Authorization URL
|--------------------------------------------------------------------------
*/

$authorizationUrl =
    $transaction['authorization_url'] ?? '';


/*
|--------------------------------------------------------------------------
| Validate Authorization URL
|--------------------------------------------------------------------------
*/

if (
    !is_string($authorizationUrl) ||
    $authorizationUrl === ''
) {

    error_log(
        'Paystack returned no authorization URL. ' .
        'Reference: ' . $reference .
        ' Transaction: ' .
        print_r($transaction, true)
    );

    http_response_code(502);

    exit(
        "Unable to start payment. " .
        "Please try again."
    );
}


/*
|--------------------------------------------------------------------------
| Redirect Customer To Paystack
|--------------------------------------------------------------------------
*/

header(
    "Location: " .
    $authorizationUrl
);

exit;