<?php

/**
 * Worldison Academy
 * Paystack API Client
 *
 * Responsibilities:
 * - Initialize Paystack transactions
 * - Verify Paystack transactions
 *
 * This file ONLY communicates with Paystack.
 *
 * It does NOT:
 * - update the database
 * - create enrollments
 * - send emails
 * - process payments
 */

require_once __DIR__ . '/../paystack_config.php';


/*
|--------------------------------------------------------------------------
| Initialize Paystack Transaction
|--------------------------------------------------------------------------
|
| @param array $payload
| @return array
| @throws Exception
|
*/

function paystackInitializeTransaction(array $payload): array
{
    if (
        !defined('PAYSTACK_SECRET_KEY') ||
        !PAYSTACK_SECRET_KEY
    ) {
        throw new Exception(
            'Paystack secret key is not configured.'
        );
    }

    if (
        !defined('PAYSTACK_BASE_URL') ||
        !PAYSTACK_BASE_URL
    ) {
        throw new Exception(
            'Paystack base URL is not configured.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Validate required payload fields
    |--------------------------------------------------------------------------
    */

    if (empty($payload['email'])) {
        throw new Exception(
            'Customer email is required.'
        );
    }

    if (
        !isset($payload['amount']) ||
        (int) $payload['amount'] <= 0
    ) {
        throw new Exception(
            'Payment amount must be greater than zero.'
        );
    }

    if (empty($payload['reference'])) {
        throw new Exception(
            'Payment reference is required.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Paystack API Request
    |--------------------------------------------------------------------------
    */

    $url =
        PAYSTACK_BASE_URL .
        '/transaction/initialize';


    $jsonPayload = json_encode(
        $payload,
        JSON_UNESCAPED_SLASHES
    );

    if ($jsonPayload === false) {

        throw new Exception(
            'Unable to encode Paystack request.'
        );
    }


    $curl = curl_init();

    curl_setopt_array($curl, [

        CURLOPT_URL => $url,

        CURLOPT_RETURNTRANSFER => true,

        CURLOPT_POST => true,

        CURLOPT_POSTFIELDS => $jsonPayload,

        CURLOPT_TIMEOUT => 30,

        CURLOPT_CONNECTTIMEOUT => 10,

        CURLOPT_HTTPHEADER => [

            'Authorization: Bearer ' .
                PAYSTACK_SECRET_KEY,

            'Content-Type: application/json',

            'Cache-Control: no-cache',
        ],
    ]);


    $response = curl_exec($curl);


    /*
    |--------------------------------------------------------------------------
    | cURL Error
    |--------------------------------------------------------------------------
    */

    if ($response === false) {

        $error = curl_error($curl);

        curl_close($curl);

        error_log(
            'Paystack initialization cURL error: ' .
            $error
        );

        throw new Exception(
            'Unable to communicate with Paystack: ' .
            $error
        );
    }


    /*
    |--------------------------------------------------------------------------
    | HTTP Status
    |--------------------------------------------------------------------------
    */

    $httpCode = curl_getinfo(
        $curl,
        CURLINFO_HTTP_CODE
    );

    curl_close($curl);


    /*
    |--------------------------------------------------------------------------
    | Decode Response
    |--------------------------------------------------------------------------
    */

    $data = json_decode(
        $response,
        true
    );


    /*
    |--------------------------------------------------------------------------
    | Validate Response
    |--------------------------------------------------------------------------
    */

    if (
        $httpCode !== 200 ||
        !is_array($data) ||
        empty($data['status']) ||
        empty($data['data']['authorization_url'])
    ) {

        error_log(
            'Paystack initialization failed. ' .
            'HTTP: ' . $httpCode .
            ' Reference: ' .
            ($payload['reference'] ?? 'unknown') .
            ' Response: ' .
            $response
        );

        throw new Exception(
            'Unable to initialize payment with Paystack.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Return Paystack Data
    |--------------------------------------------------------------------------
    */

    return $data['data'];
}


/*
|--------------------------------------------------------------------------
| Verify Paystack Transaction
|--------------------------------------------------------------------------
|
| @param string $reference
| @return array
| @throws Exception
|
*/

function paystackVerifyTransaction(
    string $reference
): array {

    if ($reference === '') {

        throw new Exception(
            'Missing payment reference.'
        );
    }


    if (
        !defined('PAYSTACK_SECRET_KEY') ||
        !PAYSTACK_SECRET_KEY
    ) {

        throw new Exception(
            'Paystack secret key is not configured.'
        );
    }


    if (
        !defined('PAYSTACK_BASE_URL') ||
        !PAYSTACK_BASE_URL
    ) {

        throw new Exception(
            'Paystack base URL is not configured.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Build Verification URL
    |--------------------------------------------------------------------------
    */

    $url =
        PAYSTACK_BASE_URL .
        '/transaction/verify/' .
        rawurlencode($reference);


    /*
    |--------------------------------------------------------------------------
    | Paystack API Request
    |--------------------------------------------------------------------------
    */

    $curl = curl_init();

    curl_setopt_array($curl, [

        CURLOPT_URL => $url,

        CURLOPT_RETURNTRANSFER => true,

        CURLOPT_TIMEOUT => 30,

        CURLOPT_CONNECTTIMEOUT => 10,

        CURLOPT_HTTPHEADER => [

            'Authorization: Bearer ' .
                PAYSTACK_SECRET_KEY,

            'Cache-Control: no-cache',
        ],
    ]);


    $response = curl_exec($curl);


    /*
    |--------------------------------------------------------------------------
    | cURL Error
    |--------------------------------------------------------------------------
    */

    if ($response === false) {

        $error = curl_error($curl);

        curl_close($curl);

        error_log(
            'Paystack verification cURL error. ' .
            'Reference: ' .
            $reference .
            ' Error: ' .
            $error
        );

        throw new Exception(
            'Unable to communicate with Paystack: ' .
            $error
        );
    }


    /*
    |--------------------------------------------------------------------------
    | HTTP Status
    |--------------------------------------------------------------------------
    */

    $httpCode = curl_getinfo(
        $curl,
        CURLINFO_HTTP_CODE
    );

    curl_close($curl);


    /*
    |--------------------------------------------------------------------------
    | Decode Response
    |--------------------------------------------------------------------------
    */

    $data = json_decode(
        $response,
        true
    );


    /*
    |--------------------------------------------------------------------------
    | Validate Response
    |--------------------------------------------------------------------------
    */

    if (
        $httpCode !== 200 ||
        !is_array($data) ||
        empty($data['status']) ||
        empty($data['data'])
    ) {

        error_log(
            'Paystack verification failed. ' .
            'Reference: ' .
            $reference .
            ' HTTP: ' .
            $httpCode .
            ' Response: ' .
            $response
        );

        throw new Exception(
            'Unable to verify transaction with Paystack.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Return Transaction
    |--------------------------------------------------------------------------
    */

    return $data['data'];
}