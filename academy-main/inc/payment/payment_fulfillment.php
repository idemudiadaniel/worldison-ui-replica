<?php

/**
 * Worldison Academy
 * Payment Fulfillment Service
 *
 * Responsibilities:
 *
 * - Lock the local payment record
 * - Confirm the payment is still pending
 * - Mark the payment as successful
 * - Store Paystack transaction information
 * - Create/reactivate the course enrollment
 * - Maintain database consistency
 *
 * This file does NOT:
 *
 * - communicate with Paystack
 * - verify transactions
 * - initialize payments
 * - determine whether a transaction failed
 * - send emails
 * - redirect users
 *
 * Paystack verification is handled by:
 *
 *     payment_verifier.php
 *
 * Payment orchestration is handled by:
 *
 *     payment_service.php
 */


require_once __DIR__ . '/../db.php';


/**
 * Fulfill a verified successful Paystack payment.
 *
 * IMPORTANT:
 *
 * This function must only be called after
 * payment_verifier.php has confirmed that the
 * Paystack transaction is valid and successful.
 *
 * Payment and enrollment are committed inside
 * one database transaction.
 *
 * @param array $payment
 * @param array $transaction
 *
 * @return array
 *
 * @throws Throwable
 */
function fulfillPayment(
    array $payment,
    array $transaction
): array {

    global $pdo;


    /*
    |--------------------------------------------------------------------------
    | Validate payment record
    |--------------------------------------------------------------------------
    */

    if (
        empty($payment['id']) ||
        !is_numeric($payment['id'])
    ) {

        throw new RuntimeException(
            'Invalid payment record.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Validate user
    |--------------------------------------------------------------------------
    */

    if (
        empty($payment['user_id']) ||
        !is_numeric($payment['user_id'])
    ) {

        throw new RuntimeException(
            'Payment is missing a valid user.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Validate course
    |--------------------------------------------------------------------------
    */

    if (
        empty($payment['course_id']) ||
        !is_numeric($payment['course_id'])
    ) {

        throw new RuntimeException(
            'Payment is missing a valid course.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Validate payment method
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
    | Validate transaction
    |--------------------------------------------------------------------------
    */

    if (empty($transaction)) {

        throw new RuntimeException(
            'Paystack transaction data is missing.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Extract Paystack transaction ID
    |--------------------------------------------------------------------------
    |
    | Paystack provides a numeric transaction ID.
    |
    | Database:
    |
    |     transaction_id BIGINT UNSIGNED
    |
    */

    $transactionId = null;

    if (
        isset($transaction['id']) &&
        is_numeric($transaction['id']) &&
        (int) $transaction['id'] > 0
    ) {

        $transactionId =
            (int) $transaction['id'];
    }


    /*
    |--------------------------------------------------------------------------
    | Transaction ID is required
    |--------------------------------------------------------------------------
    |
    | payment_verifier.php should already have checked this.
    | We check again here because this is the final fulfillment layer.
    |
    */

    if ($transactionId === null) {

        throw new RuntimeException(
            'Paystack transaction ID is missing.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Extract gateway response
    |--------------------------------------------------------------------------
    |
    | Example:
    |
    |     Successful
    |
    | Your database column is VARCHAR(255), so make sure
    | the value does not exceed that limit.
    |
    */

    $gatewayResponse = trim(
        (string) (
            $transaction['gateway_response']
            ?? ''
        )
    );


    if ($gatewayResponse !== '') {

        $gatewayResponse =
            substr(
                $gatewayResponse,
                0,
                255
            );

    } else {

        $gatewayResponse = null;
    }


    /*
    |--------------------------------------------------------------------------
    | Begin database transaction
    |--------------------------------------------------------------------------
    |
    | Payment and enrollment must succeed together.
    |
    */

    $pdo->beginTransaction();


    try {


        /*
        |--------------------------------------------------------------------------
        | Lock payment row
        |--------------------------------------------------------------------------
        |
        | This is critical because both the Paystack webhook
        | and browser callback may process the same transaction.
        |
        | Example:
        |
        | Webhook  → payment #25
        | Callback → payment #25
        |
        | FOR UPDATE ensures only one request can modify the
        | payment at a time.
        |
        */

        $lockStmt = $pdo->prepare("
            SELECT *
            FROM payments
            WHERE id = ?
            LIMIT 1
            FOR UPDATE
        ");

        $lockStmt->execute([
            (int) $payment['id']
        ]);

        $lockedPayment =
            $lockStmt->fetch(PDO::FETCH_ASSOC);


        if (!$lockedPayment) {

            throw new RuntimeException(
                'Payment could not be found.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Verify payment method again
        |--------------------------------------------------------------------------
        */

        if (
            strtolower(
                (string) (
                    $lockedPayment['method']
                    ?? ''
                )
            ) !== 'paystack'
        ) {

            throw new RuntimeException(
                'Locked payment is not a Paystack transaction.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Already successfully processed
        |--------------------------------------------------------------------------
        |
        | This is normal when:
        |
        | 1. Webhook processes payment first.
        | 2. Callback arrives afterwards.
        |
        | Do NOT create another enrollment.
        | Do NOT update the payment again.
        |
        */

        if (
            ($lockedPayment['status'] ?? '')
            === 'success'
        ) {

            $pdo->commit();

            return [
                'success' =>
                    true,

                'failed' =>
                    false,

                'already_processed' =>
                    true,

                'payment' =>
                    $lockedPayment
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | Only pending payments may be fulfilled
        |--------------------------------------------------------------------------
        |
        | We do not want to unexpectedly convert a manually
        | failed record into a successful payment.
        |
        */

        if (
            ($lockedPayment['status'] ?? '')
            !== 'pending'
        ) {

            throw new RuntimeException(
                'Payment cannot be fulfilled because its current status is ' .
                $lockedPayment['status']
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Confirm local payment reference
        |--------------------------------------------------------------------------
        */

        $localReference = trim(
            (string) (
                $lockedPayment['reference']
                ?? ''
            )
        );


        $transactionReference = trim(
            (string) (
                $transaction['reference']
                ?? ''
            )
        );


        if (
            $localReference === '' ||
            $transactionReference === ''
        ) {

            throw new RuntimeException(
                'Payment reference is missing.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Reference must match
        |--------------------------------------------------------------------------
        */

        if (
            !hash_equals(
                $localReference,
                $transactionReference
            )
        ) {

            throw new RuntimeException(
                'Payment reference mismatch.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Mark payment successful
        |--------------------------------------------------------------------------
        */

        $updatePayment = $pdo->prepare("
            UPDATE payments
            SET
                status = 'success',
                transaction_id = ?,
                gateway_response = ?,
                paid_at = NOW()
            WHERE id = ?
              AND status = 'pending'
        ");

        $updatePayment->execute([
            $transactionId,
            $gatewayResponse,
            (int) $lockedPayment['id']
        ]);


        /*
        |--------------------------------------------------------------------------
        | Verify payment update
        |--------------------------------------------------------------------------
        */

        if ($updatePayment->rowCount() !== 1) {

            /*
             * Because the payment row is locked, reaching this
             * point normally means something unexpected occurred.
             */

            throw new RuntimeException(
                'Payment could not be marked as successful.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Lock existing enrollment
        |--------------------------------------------------------------------------
        */

        $enrollmentStmt = $pdo->prepare("
            SELECT
                id,
                status
            FROM enrollments
            WHERE user_id = ?
              AND course_id = ?
            LIMIT 1
            FOR UPDATE
        ");

        $enrollmentStmt->execute([
            (int) $lockedPayment['user_id'],
            (int) $lockedPayment['course_id']
        ]);

        $enrollment =
            $enrollmentStmt->fetch(PDO::FETCH_ASSOC);


        /*
        |--------------------------------------------------------------------------
        | Existing enrollment
        |--------------------------------------------------------------------------
        */

        if ($enrollment) {


            /*
            |--------------------------------------------------------------------------
            | Reactivate inactive enrollment
            |--------------------------------------------------------------------------
            */

            if (
                ($enrollment['status'] ?? '')
                !== 'active'
            ) {

                $updateEnrollment = $pdo->prepare("
                    UPDATE enrollments
                    SET
                        status = 'active'
                    WHERE id = ?
                ");

                $updateEnrollment->execute([
                    (int) $enrollment['id']
                ]);
            }


        /*
        |--------------------------------------------------------------------------
        | New enrollment
        |--------------------------------------------------------------------------
        */

        } else {

            /*
            |--------------------------------------------------------------------------
            | Create enrollment
            |--------------------------------------------------------------------------
            |
            | Ideally your database should have:
            |
            | UNIQUE(user_id, course_id)
            |
            | This gives us an additional database-level
            | protection against duplicate enrollments.
            |
            */

            $insertEnrollment = $pdo->prepare("
                INSERT INTO enrollments
                (
                    user_id,
                    course_id,
                    status
                )
                VALUES
                (
                    ?,
                    ?,
                    'active'
                )
            ");

            $insertEnrollment->execute([
                (int) $lockedPayment['user_id'],
                (int) $lockedPayment['course_id']
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | Commit
        |--------------------------------------------------------------------------
        |
        | At this point:
        |
        | payments.status = success
        |
        | AND
        |
        | enrollment.status = active
        |
        | are committed together.
        |
        */

        $pdo->commit();


        /*
        |--------------------------------------------------------------------------
        | Update returned payment object
        |--------------------------------------------------------------------------
        |
        | The original $lockedPayment array still contains
        | the old pending status, so update it before returning.
        |
        */

        $lockedPayment['status'] =
            'success';

        $lockedPayment['transaction_id'] =
            $transactionId;

        $lockedPayment['gateway_response'] =
            $gatewayResponse;

        /*
         * paid_at is generated by MySQL.
         *
         * We don't need the exact timestamp here, but
         * indicate that it has now been populated.
         */

        $lockedPayment['paid_at'] =
            date('Y-m-d H:i:s');


        /*
        |--------------------------------------------------------------------------
        | Return successful result
        |--------------------------------------------------------------------------
        */

        return [
            'success' =>
                true,

            'failed' =>
                false,

            'already_processed' =>
                false,

            'payment' =>
                $lockedPayment,

            'transaction' =>
                $transaction
        ];


    } catch (Throwable $e) {


        /*
        |--------------------------------------------------------------------------
        | Roll back everything
        |--------------------------------------------------------------------------
        */

        if ($pdo->inTransaction()) {

            $pdo->rollBack();
        }


        /*
        |--------------------------------------------------------------------------
        | Re-throw
        |--------------------------------------------------------------------------
        |
        | payment_service.php is responsible for deciding
        | how this error should be handled.
        |
        */

        throw $e;
    }
}