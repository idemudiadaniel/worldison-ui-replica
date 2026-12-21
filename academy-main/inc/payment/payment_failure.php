<?php

/**
 * Worldison Academy
 * Payment Failure Service
 *
 * Responsible for recording definitive Paystack failures.
 *
 * This file does NOT:
 * - communicate with Paystack
 * - create enrollments
 * - send receipts
 * - redirect users
 */

require_once __DIR__ . '/../db.php';


/**
 * Mark a payment as failed.
 *
 * Stores:
 * - failed status
 * - Paystack transaction ID
 * - gateway response
 * - administrator failure reason
 *
 * A successful payment can never be overwritten as failed.
 *
 * @param array  $payment
 * @param array  $transaction
 * @param string $failureReason
 *
 * @return array
 *
 * @throws Throwable
 */
function markPaymentAsFailed(
    array $payment,
    array $transaction,
    string $failureReason
): array {

    global $pdo;


    /*
    |--------------------------------------------------------------------------
    | Validate payment
    |--------------------------------------------------------------------------
    */

    if (empty($payment['id'])) {

        throw new RuntimeException(
            'Invalid payment record.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Clean failure reason
    |--------------------------------------------------------------------------
    */

    $failureReason = trim($failureReason);

    if ($failureReason === '') {

        $failureReason =
            'Payment failed without a specific failure reason.';
    }


    /*
    |--------------------------------------------------------------------------
    | Database column is VARCHAR(500)
    |--------------------------------------------------------------------------
    */

    $failureReason =
        substr($failureReason, 0, 500);


    /*
    |--------------------------------------------------------------------------
    | Get transaction ID
    |--------------------------------------------------------------------------
    */

    $transactionId = null;

    if (
        isset($transaction['id']) &&
        is_numeric($transaction['id'])
    ) {

        $transactionId =
            (int) $transaction['id'];
    }


    /*
    |--------------------------------------------------------------------------
    | Get gateway response
    |--------------------------------------------------------------------------
    */

    $gatewayResponse = trim(
        (string) (
            $transaction['gateway_response']
            ?? ''
        )
    );


    /*
    |--------------------------------------------------------------------------
    | Database column is VARCHAR(255)
    |--------------------------------------------------------------------------
    */

    if (
        strlen($gatewayResponse) > 255
    ) {

        $gatewayResponse =
            substr($gatewayResponse, 0, 255);
    }


    /*
    |--------------------------------------------------------------------------
    | Begin transaction
    |--------------------------------------------------------------------------
    */

    $pdo->beginTransaction();

    try {

        /*
        |--------------------------------------------------------------------------
        | Lock payment
        |--------------------------------------------------------------------------
        */

        $stmt = $pdo->prepare("
            SELECT *
            FROM payments
            WHERE id = ?
            FOR UPDATE
        ");

        $stmt->execute([
            (int) $payment['id']
        ]);

        $lockedPayment =
            $stmt->fetch(PDO::FETCH_ASSOC);


        if (!$lockedPayment) {

            throw new RuntimeException(
                'Payment could not be locked.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Never overwrite successful payment
        |--------------------------------------------------------------------------
        */

        if (
            ($lockedPayment['status'] ?? '') === 'success'
        ) {

            $pdo->commit();

            return [
                'success' => true,
                'failed' => false,
                'pending' => false,
                'already_processed' => true,
                'payment' => $lockedPayment
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | Already failed
        |--------------------------------------------------------------------------
        */

        if (
            ($lockedPayment['status'] ?? '') === 'failed'
        ) {

            $pdo->commit();

            return [
                'success' => false,
                'failed' => true,
                'pending' => false,
                'already_processed' => true,
                'payment' => $lockedPayment,
                'failure_reason' =>
                    $lockedPayment['failure_reason'] ?? null
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | Update payment
        |--------------------------------------------------------------------------
        */

        $stmt = $pdo->prepare("
            UPDATE payments
            SET
                status = 'failed',
                transaction_id = ?,
                gateway_response = ?,
                failure_reason = ?,
                paid_at = NULL
            WHERE id = ?
        ");

        $stmt->execute([

            $transactionId,

            $gatewayResponse !== ''
                ? $gatewayResponse
                : null,

            $failureReason,

            (int) $lockedPayment['id']
        ]);


        /*
        |--------------------------------------------------------------------------
        | Commit
        |--------------------------------------------------------------------------
        */

        $pdo->commit();


        /*
        |--------------------------------------------------------------------------
        | Update returned payment
        |--------------------------------------------------------------------------
        */

        $lockedPayment['status'] =
            'failed';

        $lockedPayment['transaction_id'] =
            $transactionId;

        $lockedPayment['gateway_response'] =
            $gatewayResponse !== ''
                ? $gatewayResponse
                : null;

        $lockedPayment['failure_reason'] =
            $failureReason;

        $lockedPayment['paid_at'] =
            null;


        /*
        |--------------------------------------------------------------------------
        | Return
        |--------------------------------------------------------------------------
        */

        return [
            'success' => false,
            'failed' => true,
            'pending' => false,
            'already_processed' => false,
            'payment' => $lockedPayment,
            'transaction' => $transaction,
            'failure_reason' => $failureReason
        ];


    } catch (Throwable $e) {

        if ($pdo->inTransaction()) {

            $pdo->rollBack();
        }

        throw $e;
    }
}