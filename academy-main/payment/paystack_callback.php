<?php

/**
 * Worldison Academy
 * Paystack Callback
 *
 * Browser return point after Paystack checkout.
 *
 * This file does NOT:
 * - directly update payments
 * - create enrollments
 * - send receipts
 *
 * All payment processing is handled by payment_service.php.
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../inc/env.php';
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/payment/payment_service.php';

session_start();


/*
|--------------------------------------------------------------------------
| Get Paystack reference
|--------------------------------------------------------------------------
|
| Paystack normally returns:
|
| ?trxref=REFERENCE&reference=REFERENCE
|
| We use "reference" first and fall back to "trxref".
|
*/

$reference = trim(
    $_GET['reference']
    ?? $_GET['trxref']
    ?? ''
);


if ($reference === '') {

    error_log(
        'Paystack callback received without reference.'
    );

    header(
        'Location: ../payment_failed.php?reason=missing_reference'
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| Process payment
|--------------------------------------------------------------------------
*/

try {

    $result = processPaystackPayment(
        $reference
    );


    /*
    |--------------------------------------------------------------------------
    | SUCCESS
    |--------------------------------------------------------------------------
    */

    if (!empty($result['success'])) {

        $payment = $result['payment'] ?? null;


        if (
            !$payment ||
            empty($payment['course_id'])
        ) {

            throw new RuntimeException(
                'Successful payment has no course information.'
            );
        }


        header(
            'Location: ../admin/course-details.php?id=' .
            (int) $payment['course_id']
        );

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | DEFINITIVE FAILURE
    |--------------------------------------------------------------------------
    */

    if (!empty($result['failed'])) {

        $failureReason =
            $result['failure_reason']
            ?? 'payment_failed';


        /*
        |--------------------------------------------------------------------------
        | Do not expose the complete internal gateway
        | response to the customer.
        |--------------------------------------------------------------------------
        */

        header(
            'Location: ../payment_failed.php?reason=' .
            urlencode($failureReason)
        );

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | PENDING
    |--------------------------------------------------------------------------
    */

    if (!empty($result['pending'])) {

        header(
            'Location: ../payment_pending.php?reference=' .
            urlencode($reference)
        );

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | Unexpected result
    |--------------------------------------------------------------------------
    */

    error_log(
        'Unexpected Paystack callback result. ' .
        'Reference: ' . $reference
    );


    header(
        'Location: ../payment_failed.php?reason=processing_failed'
    );

    exit;


} catch (Throwable $e) {

    /*
    |--------------------------------------------------------------------------
    | Log internal error
    |--------------------------------------------------------------------------
    */

    error_log(
        'Paystack callback processing failed. ' .
        'Reference: ' . $reference .
        ' Error: ' . $e->getMessage()
    );


    /*
    |--------------------------------------------------------------------------
    | Customer-facing redirect
    |--------------------------------------------------------------------------
    */

    header(
        'Location: ../payment_failed.php?reason=verification_failed'
    );

    exit;
}