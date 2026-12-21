<?php

/**
 * Worldison Academy
 * Paystack Payment Verification
 *
 * Responsibility:
 * - Validate a successful Paystack transaction against
 *   the corresponding local payment record.
 *
 * This file does NOT:
 * - initialize transactions
 * - update payments
 * - create enrollments
 * - send emails
 * - redirect users
 * - mark payments as failed
 *
 * The payment service decides what to do after validation.
 *
 * IMPORTANT:
 *
 * This application is configured so that the customer pays
 * Paystack transaction fees.
 *
 * Therefore:
 *
 * Local payment amount:
 *
 *     ₦100.00
 *
 * Paystack requested amount:
 *
 *     10,000 kobo
 *
 * Paystack actual charged amount:
 *
 *     10,153 kobo
 *
 * The difference represents the customer-paid transaction fee.
 */


/**
 * Validate a successful Paystack transaction.
 *
 * Validation performed:
 *
 * 1. Local payment exists
 * 2. Payment ID is valid
 * 3. Payment method is Paystack
 * 4. Local reference exists
 * 5. Paystack transaction exists
 * 6. Paystack status is successful
 * 7. Paystack reference exists
 * 8. References match
 * 9. Local amount is valid
 * 10. Paystack requested amount exists
 * 11. Requested amount matches local amount
 * 12. Actual charged amount exists
 * 13. Actual charged amount is not less than requested amount
 * 14. Currency is NGN
 * 15. Paystack transaction ID exists
 *
 * No database changes are performed here.
 *
 * @param array $payment
 * @param array $transaction
 *
 * @return void
 *
 * @throws RuntimeException
 */
function validatePaystackTransaction(
    array $payment,
    array $transaction
): void {

    /*
    |--------------------------------------------------------------------------
    | 1. Validate local payment
    |--------------------------------------------------------------------------
    */

    if (empty($payment)) {

        throw new RuntimeException(
            'LOCAL_PAYMENT_MISSING'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | 2. Validate local payment ID
    |--------------------------------------------------------------------------
    */

    if (
        !isset($payment['id']) ||
        !is_numeric($payment['id']) ||
        (int) $payment['id'] <= 0
    ) {

        throw new RuntimeException(
            'LOCAL_PAYMENT_ID_INVALID'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | 3. Validate payment method
    |--------------------------------------------------------------------------
    */

    $paymentMethod = strtolower(
        trim(
            (string) (
                $payment['method'] ?? ''
            )
        )
    );


    if ($paymentMethod !== 'paystack') {

        throw new RuntimeException(
            'PAYMENT_METHOD_NOT_PAYSTACK'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | 4. Validate local reference
    |--------------------------------------------------------------------------
    */

    $localReference = trim(
        (string) (
            $payment['reference'] ?? ''
        )
    );


    if ($localReference === '') {

        throw new RuntimeException(
            'LOCAL_REFERENCE_MISSING'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | 5. Validate Paystack transaction
    |--------------------------------------------------------------------------
    */

    if (empty($transaction)) {

        throw new RuntimeException(
            'PAYSTACK_TRANSACTION_MISSING'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | 6. Validate transaction status
    |--------------------------------------------------------------------------
    */

    $transactionStatus = strtolower(
        trim(
            (string) (
                $transaction['status'] ?? ''
            )
        )
    );


    if ($transactionStatus !== 'success') {

        throw new RuntimeException(
            'PAYSTACK_TRANSACTION_NOT_SUCCESSFUL'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | 7. Validate Paystack reference
    |--------------------------------------------------------------------------
    */

    $paystackReference = trim(
        (string) (
            $transaction['reference'] ?? ''
        )
    );


    if ($paystackReference === '') {

        throw new RuntimeException(
            'PAYSTACK_REFERENCE_MISSING'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | 8. Compare references
    |--------------------------------------------------------------------------
    |
    | The reference returned by Paystack must exactly match
    | the reference belonging to our local payment.
    |
    */

    if (
        !hash_equals(
            $localReference,
            $paystackReference
        )
    ) {

        error_log(
            'PAYSTACK REFERENCE MISMATCH | ' .
            'Local=' . $localReference .
            ' | Paystack=' . $paystackReference
        );

        throw new RuntimeException(
            'PAYSTACK_REFERENCE_MISMATCH'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | 9. Validate local amount
    |--------------------------------------------------------------------------
    */

    if (
        !isset($payment['amount']) ||
        !is_numeric($payment['amount'])
    ) {

        throw new RuntimeException(
            'LOCAL_AMOUNT_INVALID'
        );
    }


    $localAmount = (float) $payment['amount'];


    if ($localAmount <= 0) {

        throw new RuntimeException(
            'LOCAL_AMOUNT_INVALID'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | 10. Calculate expected requested amount
    |--------------------------------------------------------------------------
    |
    | The local database stores the actual course/payment price.
    |
    | Example:
    |
    |     ₦100.00
    |
    | Paystack uses kobo:
    |
    |     10000
    |
    */

    $expectedRequestedAmount = (int) round(
        $localAmount * 100
    );


    /*
    |--------------------------------------------------------------------------
    | 11. Validate Paystack requested amount
    |--------------------------------------------------------------------------
    |
    | requested_amount represents the amount our application
    | requested before customer-paid Paystack fees.
    |
    | This is the amount that must match our database.
    |
    */

    if (
        !isset($transaction['requested_amount']) ||
        !is_numeric($transaction['requested_amount'])
    ) {

        /*
         * Do NOT silently fall back to transaction['amount'].
         *
         * When customer-paid fees are enabled, amount can be
         * greater than the requested amount.
         */

        error_log(
            'PAYSTACK REQUESTED AMOUNT MISSING | ' .
            'Reference=' . $localReference
        );

        throw new RuntimeException(
            'PAYSTACK_REQUESTED_AMOUNT_MISSING'
        );
    }


    $paystackRequestedAmount =
        (int) $transaction['requested_amount'];


    /*
    |--------------------------------------------------------------------------
    | 12. Compare requested amount
    |--------------------------------------------------------------------------
    */

    if (
        $expectedRequestedAmount !==
        $paystackRequestedAmount
    ) {

        error_log(
            'PAYSTACK REQUESTED AMOUNT MISMATCH | ' .
            'Reference=' . $localReference .
            ' | Expected=' . $expectedRequestedAmount .
            ' | Requested=' . $paystackRequestedAmount
        );

        throw new RuntimeException(
            'PAYSTACK_REQUESTED_AMOUNT_MISMATCH'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | 13. Validate actual charged amount
    |--------------------------------------------------------------------------
    |
    | Paystack's amount can be greater than requested_amount
    | because the customer is paying the transaction fee.
    |
    | Example:
    |
    |     requested_amount = 10000
    |     amount           = 10153
    |
    | This is valid.
    |
    | However:
    |
    |     requested_amount = 10000
    |     amount           = 9900
    |
    | is NOT valid.
    |--------------------------------------------------------------------------
    */

    if (
        !isset($transaction['amount']) ||
        !is_numeric($transaction['amount'])
    ) {

        throw new RuntimeException(
            'PAYSTACK_AMOUNT_MISSING'
        );
    }


    $paystackAmount =
        (int) $transaction['amount'];


    if ($paystackAmount <= 0) {

        throw new RuntimeException(
            'PAYSTACK_AMOUNT_INVALID'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | 14. Ensure customer paid at least the requested amount
    |--------------------------------------------------------------------------
    */

    if (
        $paystackAmount <
        $paystackRequestedAmount
    ) {

        error_log(
            'PAYSTACK ACTUAL AMOUNT LESS THAN REQUESTED | ' .
            'Reference=' . $localReference .
            ' | Requested=' . $paystackRequestedAmount .
            ' | Actual=' . $paystackAmount
        );

        throw new RuntimeException(
            'PAYSTACK_AMOUNT_BELOW_REQUESTED'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | 15. Calculate customer-paid fee
    |--------------------------------------------------------------------------
    |
    | This is informational only.
    |
    | We do NOT use this value to determine whether the
    | payment belongs to the course.
    |--------------------------------------------------------------------------
    */

    $customerFee =
        $paystackAmount -
        $paystackRequestedAmount;


    /*
    |--------------------------------------------------------------------------
    | 16. Validate currency
    |--------------------------------------------------------------------------
    */

    $currency = strtoupper(
        trim(
            (string) (
                $transaction['currency'] ?? ''
            )
        )
    );


    if ($currency === '') {

        throw new RuntimeException(
            'PAYSTACK_CURRENCY_MISSING'
        );
    }


    if ($currency !== 'NGN') {

        error_log(
            'PAYSTACK CURRENCY INVALID | ' .
            'Reference=' . $localReference .
            ' | Currency=' . $currency
        );

        throw new RuntimeException(
            'PAYSTACK_CURRENCY_INVALID'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | 17. Validate Paystack transaction ID
    |--------------------------------------------------------------------------
    */

    if (
        !isset($transaction['id']) ||
        !is_numeric($transaction['id']) ||
        (int) $transaction['id'] <= 0
    ) {

        throw new RuntimeException(
            'PAYSTACK_TRANSACTION_ID_INVALID'
        );
    }


    $transactionId =
        (int) $transaction['id'];


    /*
    |--------------------------------------------------------------------------
    | 18. Gateway response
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
    | 19. Optional fee information
    |--------------------------------------------------------------------------
    */

    $paystackReportedFees = null;

    if (
        isset($transaction['fees']) &&
        is_numeric($transaction['fees'])
    ) {

        $paystackReportedFees =
            (int) $transaction['fees'];
    }


    /*
    |--------------------------------------------------------------------------
    | 20. Diagnostic logging
    |--------------------------------------------------------------------------
    |
    | This is extremely useful when investigating
    | customer-paid transaction fees.
    |--------------------------------------------------------------------------
    */

    error_log(
        'PAYSTACK VALIDATION PASSED | ' .
        'Reference=' . $localReference .
        ' | LocalAmount=' . $localAmount .
        ' | RequestedAmount=' . $paystackRequestedAmount .
        ' | ActualAmount=' . $paystackAmount .
        ' | CustomerFee=' . $customerFee .
        ' | PaystackFees=' .
            (
                $paystackReportedFees !== null
                    ? $paystackReportedFees
                    : 'UNKNOWN'
            ) .
        ' | Currency=' . $currency .
        ' | TransactionID=' . $transactionId .
        ' | GatewayResponse=' . $gatewayResponse
    );


    /*
    |--------------------------------------------------------------------------
    | Validation complete
    |--------------------------------------------------------------------------
    |
    | At this point:
    |
    | - Local payment exists
    | - Payment belongs to Paystack
    | - Reference matches
    | - Local amount is valid
    | - Paystack requested amount matches local amount
    | - Actual amount is sufficient
    | - Currency is NGN
    | - Transaction ID exists
    | - Paystack says the transaction succeeded
    |
    | The transaction is now safe for:
    |
    |     fulfillPayment()
    |
    |--------------------------------------------------------------------------
    */

    return;
}