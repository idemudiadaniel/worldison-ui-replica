<?php

/**
 * Worldison Academy
 * Payment Service
 *
 * Central orchestration service for Paystack payments.
 *
 * Responsibilities:
 * - Find local payment
 * - Obtain Paystack transaction
 * - Determine transaction status
 * - Validate successful transactions
 * - Fulfill successful payments
 * - Delegate failed payments
 * - Send payment receipts
 *
 * This file does NOT:
 * - initialize Paystack transactions
 * - handle HTTP requests
 * - render HTML
 * - redirect users
 * - directly modify payment failure records
 */

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../email.php';

require_once __DIR__ . '/paystack_api.php';
require_once __DIR__ . '/payment_verifier.php';
require_once __DIR__ . '/payment_fulfillment.php';
require_once __DIR__ . '/payment_failure.php';


/**
 * Process a Paystack payment.
 *
 * Used by:
 * - Paystack callback
 * - Paystack webhook
 *
 * @param string      $reference
 * @param array|null  $paystackTransaction
 *
 * @return array
 *
 * @throws Throwable
 */
function processPaystackPayment(
    string $reference,
    ?array $paystackTransaction = null
): array {

    global $pdo;

    /*
    |--------------------------------------------------------------------------
    | Validate reference
    |--------------------------------------------------------------------------
    */

    $reference = trim($reference);

    if ($reference === '') {
        throw new InvalidArgumentException(
            'Payment reference is required.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Find local payment
    |--------------------------------------------------------------------------
    */

    $stmt = $pdo->prepare("
        SELECT *
        FROM payments
        WHERE reference = ?
        LIMIT 1
    ");

    $stmt->execute([
        $reference
    ]);

    $payment = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$payment) {
        throw new RuntimeException(
            'Payment record not found.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Verify payment method
    |--------------------------------------------------------------------------
    */

    if (
        strtolower(
            (string) ($payment['method'] ?? '')
        ) !== 'paystack'
    ) {
        throw new RuntimeException(
            'This payment is not a Paystack transaction.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Already successful
    |--------------------------------------------------------------------------
    */

    if (
        ($payment['status'] ?? '') === 'success'
    ) {
        return [
            'success' => true,
            'failed' => false,
            'pending' => false,
            'already_processed' => true,
            'payment' => $payment
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | Get Paystack transaction
    |--------------------------------------------------------------------------
    |
    | Webhook:
    | transaction data is already supplied.
    |
    | Callback:
    | only the reference is supplied, so Paystack
    | must be queried.
    |
    */

    if ($paystackTransaction === null) {

        $paystackTransaction =
            paystackVerifyTransaction($reference);
    }


    /*
    |--------------------------------------------------------------------------
    | Validate response
    |--------------------------------------------------------------------------
    */

    if (!is_array($paystackTransaction)) {

        throw new RuntimeException(
            'Invalid Paystack transaction response.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Determine transaction status
    |--------------------------------------------------------------------------
    */

    $transactionStatus = strtolower(
        trim(
            (string) (
                $paystackTransaction['status'] ?? ''
            )
        )
    );


    error_log(
        'Paystack payment status | ' .
        'Reference=' . $reference .
        ' | Status=' .
        ($transactionStatus ?: 'UNKNOWN')
    );


    /*
    |--------------------------------------------------------------------------
    | SUCCESS
    |--------------------------------------------------------------------------
    */

    if ($transactionStatus === 'success') {

        return processSuccessfulPaystackTransaction(
            $payment,
            $reference,
            $paystackTransaction
        );
    }


    /*
    |--------------------------------------------------------------------------
    | DEFINITIVE FAILURE
    |--------------------------------------------------------------------------
    */

    if (
        in_array(
            $transactionStatus,
            [
                'failed',
                'abandoned',
                'reversed'
            ],
            true
        )
    ) {

        return processFailedPaystackTransaction(
            $payment,
            $paystackTransaction,
            $transactionStatus
        );
    }


    /*
    |--------------------------------------------------------------------------
    | PENDING / PROCESSING / UNKNOWN
    |--------------------------------------------------------------------------
    |
    | Never mark an unresolved transaction as failed.
    |--------------------------------------------------------------------------
    */

    error_log(
        'Paystack payment unresolved | ' .
        'Reference=' . $reference .
        ' | Status=' .
        ($transactionStatus ?: 'UNKNOWN')
    );


    return [
        'success' => false,
        'failed' => false,
        'pending' => true,
        'already_processed' => false,
        'payment' => $payment,
        'transaction' => $paystackTransaction
    ];
}


/**
 * Process a successful Paystack transaction.
 *
 * @param array  $payment
 * @param string $reference
 * @param array  $transaction
 *
 * @return array
 *
 * @throws Throwable
 */
function processSuccessfulPaystackTransaction(
    array $payment,
    string $reference,
    array $transaction
): array {

    /*
    |--------------------------------------------------------------------------
    | Validate transaction
    |--------------------------------------------------------------------------
    */

    validatePaystackTransaction(
        $payment,
        $transaction
    );


    /*
    |--------------------------------------------------------------------------
    | Fulfill payment
    |--------------------------------------------------------------------------
    */

    $result = fulfillPayment(
        $payment,
        $transaction
    );


    /*
    |--------------------------------------------------------------------------
    | Send receipt
    |--------------------------------------------------------------------------
    */

    if (
        !empty($result['success']) &&
        empty($result['already_processed'])
    ) {

        try {

            sendPaymentReceipt(
                $payment['user_id'],
                $payment['course_id'],
                (float) $payment['amount'],
                $reference
            );

        } catch (Throwable $emailError) {

            /*
             * Email failure must never undo payment.
             */

            error_log(
                'Payment receipt email failed | ' .
                'Reference=' . $reference .
                ' | Error=' .
                $emailError->getMessage()
            );
        }
    }


    return $result;
}


/**
 * Process a definitive Paystack failure.
 *
 * @param array  $payment
 * @param array  $transaction
 * @param string $status
 *
 * @return array
 *
 * @throws Throwable
 */
function processFailedPaystackTransaction(
    array $payment,
    array $transaction,
    string $status
): array {

    /*
    |--------------------------------------------------------------------------
    | Build administrator failure reason
    |--------------------------------------------------------------------------
    */

    $gatewayResponse = trim(
        (string) (
            $transaction['gateway_response']
            ?? ''
        )
    );


    $failureReason =
        'Paystack transaction status: ' .
        $status;


    if ($gatewayResponse !== '') {

        $failureReason .=
            '. Gateway response: ' .
            $gatewayResponse;
    }


    /*
    |--------------------------------------------------------------------------
    | Delegate failure handling
    |--------------------------------------------------------------------------
    */

    return markPaymentAsFailed(
        $payment,
        $transaction,
        $failureReason
    );
}


/**
 * Backward-compatible function.
 *
 * Existing callback/webhook files can continue using:
 *
 *     processSuccessfulPayment()
 *
 * @param string      $reference
 * @param array|null  $paystackTransaction
 *
 * @return array
 *
 * @throws Throwable
 */
function processSuccessfulPayment(
    string $reference,
    ?array $paystackTransaction = null
): array {

    return processPaystackPayment(
        $reference,
        $paystackTransaction
    );
}