<?php

/**
 * Worldison Academy
 * Paystack Payment Initialization
 *
 * Responsibilities:
 * - Authenticate user
 * - Validate local payment
 * - Build Paystack payload
 * - Initialize transaction through paystack_api.php
 * - Redirect customer to Paystack
 *
 * This file does NOT:
 * - verify successful payments
 * - mark payments successful
 * - create enrollments
 * - send receipts
 */

error_reporting(E_ALL);
ini_set('display_errors', '1');

session_start();


/*
|--------------------------------------------------------------------------
| Dependencies
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/../inc/env.php';
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/payment/paystack_api.php';


/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

if (empty($_SESSION['user_id'])) {

    header('Location: /login.php');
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

    exit('Invalid payment reference.');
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

$payment = $stmt->fetch(PDO::FETCH_ASSOC);


/*
|--------------------------------------------------------------------------
| Payment Not Found
|--------------------------------------------------------------------------
*/

if (!$payment) {

    http_response_code(404);

    exit('Payment record not found.');
}


/*
|--------------------------------------------------------------------------
| Verify Payment Ownership
|--------------------------------------------------------------------------
*/

if ((int) $payment['user_id'] !== $userId) {

    http_response_code(403);

    exit('Access denied.');
}


/*
|--------------------------------------------------------------------------
| Verify Payment Method
|--------------------------------------------------------------------------
*/

if ($payment['method'] !== 'paystack') {

    http_response_code(400);

    exit('This payment is not a Paystack transaction.');
}


/*
|--------------------------------------------------------------------------
| Already Successful
|--------------------------------------------------------------------------
|
| The webhook or callback may have processed the payment
| before the customer reaches this page again.
|
*/

if ($payment['status'] === 'success') {

    header(
        'Location: /admin/course-details.php?id=' .
        (int) $payment['course_id']
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| Validate Amount
|--------------------------------------------------------------------------
*/

$amount = (float) $payment['amount'];

if ($amount <= 0) {

    http_response_code(400);

    exit('Invalid payment amount.');
}


/*
|--------------------------------------------------------------------------
| Paystack Callback URL
|--------------------------------------------------------------------------
|
| IMPORTANT:
|
| This is the URL Paystack uses to return the customer's
| browser after the payment attempt.
|
| It must be an absolute URL.
|
*/

$callbackUrl =
    'https://academy.worldison.org/payment/paystack_callback.php';


/*
|--------------------------------------------------------------------------
| Build Paystack Transaction Payload
|--------------------------------------------------------------------------
*/

$payload = [

    /*
     * Customer email.
     */
    'email' => $payment['email'],


    /*
     * Paystack expects the amount in the smallest
     * currency unit.
     *
     * ₦15,000.00
     * becomes
     * 1,500,000 kobo.
     */
    'amount' => (int) round(
        $amount * 100
    ),


    /*
     * Use our existing local payment reference.
     *
     * Do NOT generate another reference here.
     */
    'reference' => $payment['reference'],


    /*
     * Browser return URL.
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
| Initialize Transaction
|--------------------------------------------------------------------------
|
| paystack_api.php handles the actual HTTP communication
| with Paystack.
|
*/

try {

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
        'Unable to initialize payment. Please try again.'
    );
}


/*
|--------------------------------------------------------------------------
| Get Authorization URL
|--------------------------------------------------------------------------
*/

$authorizationUrl =
    trim(
        (string) (
            $transaction['authorization_url'] ?? ''
        )
    );


/*
|--------------------------------------------------------------------------
| Validate Authorization URL
|--------------------------------------------------------------------------
*/

if ($authorizationUrl === '') {

    error_log(
        'Paystack returned no authorization URL. ' .
        'Reference: ' . $reference
    );

    http_response_code(502);

    exit(
        'Unable to start payment.'
    );
}


/*
|--------------------------------------------------------------------------
| Redirect Customer To Paystack
|--------------------------------------------------------------------------
*/

header(
    'Location: ' . $authorizationUrl,
    true,
    302
);

exit;