<?php

/**
 * Worldison Academy
 * Paystack Webhook
 *
 * Receives Paystack server-to-server events.
 *
 * Responsibilities:
 * - Read raw request
 * - Verify Paystack signature
 * - Decode event
 * - Pass payment events to payment_service.php
 *
 * This file does NOT contain payment business logic.
 */

error_reporting(E_ALL);
ini_set('display_errors', 0);


/*
|--------------------------------------------------------------------------
| Dependencies
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/../inc/env.php';
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/paystack_config.php';
require_once __DIR__ . '/../inc/payment/payment_service.php';


/*
|--------------------------------------------------------------------------
| Read raw request
|--------------------------------------------------------------------------
*/

$input = file_get_contents('php://input');


if ($input === false || $input === '') {

    http_response_code(400);

    error_log(
        'Paystack webhook received empty request.'
    );

    exit('Invalid request.');
}


/*
|--------------------------------------------------------------------------
| Get signature
|--------------------------------------------------------------------------
*/

$signature =
    $_SERVER['HTTP_X_PAYSTACK_SIGNATURE']
    ?? '';


if ($signature === '') {

    http_response_code(401);

    error_log(
        'Paystack webhook missing signature.'
    );

    exit('Missing signature.');
}


/*
|--------------------------------------------------------------------------
| Verify Paystack secret
|--------------------------------------------------------------------------
*/

if (
    !defined('PAYSTACK_SECRET_KEY') ||
    !PAYSTACK_SECRET_KEY
) {

    http_response_code(500);

    error_log(
        'Paystack secret key is not configured.'
    );

    exit('Server configuration error.');
}


/*
|--------------------------------------------------------------------------
| Calculate expected signature
|--------------------------------------------------------------------------
*/

$expectedSignature = hash_hmac(
    'sha512',
    $input,
    PAYSTACK_SECRET_KEY
);


/*
|--------------------------------------------------------------------------
| Compare signatures
|--------------------------------------------------------------------------
*/

if (
    !hash_equals(
        $expectedSignature,
        $signature
    )
) {

    http_response_code(401);

    error_log(
        'Paystack webhook signature mismatch.'
    );

    exit('Invalid signature.');
}


/*
|--------------------------------------------------------------------------
| Decode JSON
|--------------------------------------------------------------------------
*/

$event = json_decode(
    $input,
    true
);


if (
    !is_array($event) ||
    empty($event['event'])
) {

    http_response_code(400);

    error_log(
        'Invalid Paystack webhook payload.'
    );

    exit('Invalid payload.');
}


/*
|--------------------------------------------------------------------------
| Event name
|--------------------------------------------------------------------------
*/

$eventName =
    trim(
        (string) $event['event']
    );


error_log(
    'Paystack webhook received: ' .
    $eventName
);


/*
|--------------------------------------------------------------------------
| Get transaction
|--------------------------------------------------------------------------
*/

$transaction =
    $event['data'] ?? null;


if (
    !is_array($transaction)
) {

    /*
     * Some Paystack events may not contain
     * transaction data relevant to our payment flow.
     */

    http_response_code(200);

    echo 'Event received.';

    exit;
}


/*
|--------------------------------------------------------------------------
| Get reference
|--------------------------------------------------------------------------
*/

$reference = trim(
    (string) (
        $transaction['reference']
        ?? ''
    )
);


/*
|--------------------------------------------------------------------------
| Events requiring payment processing
|--------------------------------------------------------------------------
*/

$paymentEvents = [

    'charge.success',

    /*
     * Paystack may send failure events.
     */
    'charge.failed',

    'charge.abandoned',
    'charge.reversed'
];


if (
    in_array(
        $eventName,
        $paymentEvents,
        true
    )
) {

    if ($reference === '') {

        http_response_code(400);

        error_log(
            'Paystack payment event missing reference. ' .
            'Event=' . $eventName
        );

        exit('Missing transaction reference.');
    }


    /*
    |--------------------------------------------------------------------------
    | Process transaction
    |--------------------------------------------------------------------------
    */

    try {

        $result =
            processPaystackPayment(
                $reference,
                $transaction
            );


        /*
        |--------------------------------------------------------------------------
        | Log result
        |--------------------------------------------------------------------------
        */

        if (!empty($result['success'])) {

            error_log(
                'Paystack payment successful. ' .
                'Reference=' . $reference
            );

        } elseif (!empty($result['failed'])) {

            error_log(
                'Paystack payment failed. ' .
                'Reference=' . $reference .
                ' Reason=' .
                (
                    $result['failure_reason']
                    ?? 'Unknown'
                )
            );

        } elseif (!empty($result['pending'])) {

            error_log(
                'Paystack payment pending. ' .
                'Reference=' . $reference
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Acknowledge webhook
        |--------------------------------------------------------------------------
        */

        http_response_code(200);

        echo 'OK';

        exit;


    } catch (Throwable $e) {

        error_log(
            'Paystack webhook processing failed. ' .
            'Event=' . $eventName .
            ' Reference=' . $reference .
            ' Error=' . $e->getMessage()
        );


        /*
        |--------------------------------------------------------------------------
        | Return 500
        |--------------------------------------------------------------------------
        |
        | This allows Paystack to retry the webhook.
        |
        */

        http_response_code(500);

        echo 'Payment processing failed.';

        exit;
    }
}


/*
|--------------------------------------------------------------------------
| Other Paystack events
|--------------------------------------------------------------------------
|
| We don't currently need these events.
|--------------------------------------------------------------------------
*/

http_response_code(200);

echo 'Event received.';

exit;