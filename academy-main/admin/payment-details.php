<?php

/**
 * Worldison Academy
 * Admin Payment Details
 *
 * Displays complete information about a payment.
 *
 * Access:
 * - admin
 * - ceo
 */

require_once "../inc/db.php";
require_once "../inc/payment/PaymentRepository.php";

session_start();


/*
|--------------------------------------------------------------------------
| Authorization
|--------------------------------------------------------------------------
*/

if (
    empty($_SESSION['role']) ||
    !in_array(
        $_SESSION['role'],
        ['admin', 'ceo'],
        true
    )
) {
    http_response_code(403);
    exit('Unauthorized.');
}


/*
|--------------------------------------------------------------------------
| Payment ID
|--------------------------------------------------------------------------
*/

$paymentId = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);


if (!$paymentId || $paymentId <= 0) {

    http_response_code(400);

    exit('Invalid payment ID.');
}


/*
|--------------------------------------------------------------------------
| Repository
|--------------------------------------------------------------------------
*/

$paymentRepository =
    new PaymentRepository($pdo);


/*
|--------------------------------------------------------------------------
| Get Payment
|--------------------------------------------------------------------------
*/

$payment =
    $paymentRepository->getPaymentDetails(
        $paymentId
    );


if (!$payment) {

    http_response_code(404);

    exit('Payment not found.');
}


/*
|--------------------------------------------------------------------------
| Status
|--------------------------------------------------------------------------
*/

$status = strtolower(
    trim(
        (string) (
            $payment['status']
            ?? 'pending'
        )
    )
);


if ($status === 'success') {

    $statusClass = 'bg-success';
    $statusIcon = 'check-circle';
    $statusLabel = 'Successful';

} elseif ($status === 'failed') {

    $statusClass = 'bg-danger';
    $statusIcon = 'x-circle';
    $statusLabel = 'Failed';

} elseif ($status === 'pending') {

    $statusClass = 'bg-warning text-dark';
    $statusIcon = 'clock';
    $statusLabel = 'Pending';

} else {

    $statusClass = 'bg-secondary';
    $statusIcon = 'question-circle';
    $statusLabel = ucfirst($status);
}


/*
|--------------------------------------------------------------------------
| Payment Method
|--------------------------------------------------------------------------
*/

$method = strtolower(
    trim(
        (string) (
            $payment['method'] ?? ''
        )
    )
);


$methodLabel =
    $method !== ''
        ? ucfirst($method)
        : 'Unknown';


/*
|--------------------------------------------------------------------------
| Failure Reason
|--------------------------------------------------------------------------
*/

$failureReason = trim(
    (string) (
        $payment['failure_reason']
        ?? ''
    )
);


/*
|--------------------------------------------------------------------------
| Gateway Response
|--------------------------------------------------------------------------
*/

$gatewayResponse = trim(
    (string) (
        $payment['gateway_response']
        ?? ''
    )
);


/*
|--------------------------------------------------------------------------
| Dates
|--------------------------------------------------------------------------
*/

$createdAt = '—';
$paidAt = '—';


if (!empty($payment['created_at'])) {

    $timestamp =
        strtotime(
            $payment['created_at']
        );

    if ($timestamp !== false) {

        $createdAt =
            date(
                'M d, Y • h:i A',
                $timestamp
            );
    }
}


if (!empty($payment['paid_at'])) {

    $timestamp =
        strtotime(
            $payment['paid_at']
        );

    if ($timestamp !== false) {

        $paidAt =
            date(
                'M d, Y • h:i A',
                $timestamp
            );
    }
}


/*
|--------------------------------------------------------------------------
| Page
|--------------------------------------------------------------------------
*/

$pageTitle =
    'Payment Details - Worldison Academy';

include __DIR__ . '/inc/header.php';
include __DIR__ . '/inc/sidebar.php';
include __DIR__ . '/inc/navbar.php';

?>

<div class="container-fluid px-4 mt-4">

    <!-- =========================================================
         HEADER
    ========================================================== -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-1">

                <i class="bi bi-receipt"></i>

                Payment Details

            </h3>

            <p class="text-muted mb-0">

                Detailed information about this transaction.

            </p>

        </div>


        <a
            href="payments.php"
            class="btn btn-secondary btn-sm"
        >

            <i class="bi bi-arrow-left"></i>

            Back to Payments

        </a>

    </div>


    <!-- =========================================================
         PAYMENT STATUS
    ========================================================== -->

    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <small class="text-muted">
                        Payment Status
                    </small>

                    <div class="mt-1">

                        <span
                            class="badge <?= htmlspecialchars(
                                $statusClass
                            ) ?> fs-6"
                        >

                            <i
                                class="bi bi-<?= htmlspecialchars(
                                    $statusIcon
                                ) ?>"
                            ></i>

                            <?= htmlspecialchars(
                                $statusLabel
                            ) ?>

                        </span>

                    </div>

                </div>


                <div class="text-end">

                    <small class="text-muted">
                        Amount
                    </small>

                    <h3 class="fw-bold mb-0">

                        ₦<?= number_format(
                            (float) (
                                $payment['amount']
                                ?? 0
                            ),
                            2
                        ) ?>

                    </h3>

                </div>

            </div>

        </div>

    </div>


    <div class="row g-4">

        <!-- =====================================================
             CUSTOMER INFORMATION
        ====================================================== -->

        <div class="col-lg-6">

            <div class="card shadow-sm h-100">

                <div class="card-header fw-bold">

                    <i class="bi bi-person"></i>

                    Customer Information

                </div>

                <div class="card-body">

                    <div class="mb-3">

                        <small class="text-muted">
                            Name
                        </small>

                        <div class="fw-semibold">

                            <?= htmlspecialchars(
                                $payment['user_name']
                                ?? 'Unknown'
                            ) ?>

                        </div>

                    </div>


                    <div class="mb-3">

                        <small class="text-muted">
                            Email
                        </small>

                        <div>

                            <?= htmlspecialchars(
                                $payment['user_email']
                                ?? '—'
                            ) ?>

                        </div>

                    </div>


                    <div>

                        <small class="text-muted">
                            User ID
                        </small>

                        <div>

                            <?= (int) (
                                $payment['user_id']
                                ?? 0
                            ) ?>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- =====================================================
             COURSE INFORMATION
        ====================================================== -->

        <div class="col-lg-6">

            <div class="card shadow-sm h-100">

                <div class="card-header fw-bold">

                    <i class="bi bi-book"></i>

                    Course Information

                </div>

                <div class="card-body">

                    <div class="mb-3">

                        <small class="text-muted">
                            Course
                        </small>

                        <div class="fw-semibold">

                            <?= htmlspecialchars(
                                $payment['course_title']
                                ?? 'Unknown course'
                            ) ?>

                        </div>

                    </div>


                    <div>

                        <small class="text-muted">
                            Course ID
                        </small>

                        <div>

                            <?= (int) (
                                $payment['course_id']
                                ?? 0
                            ) ?>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- =====================================================
             TRANSACTION INFORMATION
        ====================================================== -->

        <div class="col-12">

            <div class="card shadow-sm">

                <div class="card-header fw-bold">

                    <i class="bi bi-credit-card"></i>

                    Transaction Information

                </div>

                <div class="card-body">

                    <div class="row g-4">

                        <div class="col-md-6">

                            <small class="text-muted">
                                Payment Reference
                            </small>

                            <div class="mt-1">

                                <code>
                                    <?= htmlspecialchars(
                                        $payment['reference']
                                        ?? '—'
                                    ) ?>
                                </code>

                            </div>

                        </div>


                        <div class="col-md-6">

                            <small class="text-muted">
                                Transaction ID
                            </small>

                            <div class="mt-1">

                                <code>
                                    <?= htmlspecialchars(
                                        $payment['transaction_id']
                                        ?? '—'
                                    ) ?>
                                </code>

                            </div>

                        </div>


                        <div class="col-md-6">

                            <small class="text-muted">
                                Payment Method
                            </small>

                            <div class="mt-1">

                                <span class="badge bg-primary">

                                    <?= htmlspecialchars(
                                        $methodLabel
                                    ) ?>

                                </span>

                            </div>

                        </div>


                        <div class="col-md-6">

                            <small class="text-muted">
                                Created
                            </small>

                            <div class="mt-1">

                                <?= htmlspecialchars(
                                    $createdAt
                                ) ?>

                            </div>

                        </div>


                        <div class="col-md-6">

                            <small class="text-muted">
                                Paid At
                            </small>

                            <div class="mt-1">

                                <?= htmlspecialchars(
                                    $paidAt
                                ) ?>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- =====================================================
             FAILURE INFORMATION
        ====================================================== -->

        <?php if (
            $status === 'failed'
        ): ?>

            <div class="col-12">

                <div class="card border-danger shadow-sm">

                    <div class="card-header text-danger fw-bold">

                        <i class="bi bi-exclamation-triangle"></i>

                        Failure Information

                    </div>

                    <div class="card-body">

                        <div class="mb-4">

                            <small class="text-muted">
                                Failure Reason
                            </small>

                            <div
                                class="alert alert-danger mt-2 mb-0"
                            >

                                <?= htmlspecialchars(
                                    $failureReason !== ''
                                        ? $failureReason
                                        : 'No failure reason was recorded.'
                                ) ?>

                            </div>

                        </div>


                        <div>

                            <small class="text-muted">
                                Paystack Gateway Response
                            </small>

                            <div
                                class="alert alert-secondary mt-2 mb-0"
                            >

                                <?= htmlspecialchars(
                                    $gatewayResponse !== ''
                                        ? $gatewayResponse
                                        : 'No gateway response was recorded.'
                                ) ?>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        <?php endif; ?>


        <!-- =====================================================
             GATEWAY RESPONSE FOR NON-FAILED PAYMENTS
        ====================================================== -->

        <?php if (
            $status !== 'failed' &&
            $gatewayResponse !== ''
        ): ?>

            <div class="col-12">

                <div class="card shadow-sm">

                    <div class="card-header fw-bold">

                        <i class="bi bi-terminal"></i>

                        Gateway Response

                    </div>

                    <div class="card-body">

                        <code>
                            <?= htmlspecialchars(
                                $gatewayResponse
                            ) ?>
                        </code>

                    </div>

                </div>

            </div>

        <?php endif; ?>

    </div>

</div>


<?php include __DIR__ . '/inc/script.php'; ?>