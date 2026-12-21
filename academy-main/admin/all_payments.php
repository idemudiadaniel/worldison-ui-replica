<?php

/**
 * Worldison Academy
 * Admin - All Payments
 *
 * Displays all payment transactions.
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
| Payment Repository
|--------------------------------------------------------------------------
*/

$paymentRepository = new PaymentRepository($pdo);


/*
|--------------------------------------------------------------------------
| Get All Payments
|--------------------------------------------------------------------------
*/

$payments = $paymentRepository->getAllPayments();


/*
|--------------------------------------------------------------------------
| Page
|--------------------------------------------------------------------------
*/

$pageTitle = 'All Payments - Worldison Academy';

include __DIR__ . '/inc/header.php';
include __DIR__ . '/inc/sidebar.php';
include __DIR__ . '/inc/navbar.php';

?>

<div class="container-fluid px-4 mt-4">

    <!-- PAGE HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-1">
                <i class="bi bi-credit-card"></i>
                All Payments
            </h3>

            <p class="text-muted mb-0">
                Monitor all student payment transactions.
            </p>

        </div>

        <a
            href="dashboard.php"
            class="btn btn-secondary btn-sm"
        >
            <i class="bi bi-arrow-left"></i>
            Back
        </a>

    </div>


    <!-- SEARCH -->

    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <div class="input-group">

                <span class="input-group-text">
                    <i class="bi bi-search"></i>
                </span>

                <input
                    type="search"
                    id="paymentSearch"
                    class="form-control"
                    placeholder="Search user, email, course, status, reference..."
                    autocomplete="off"
                >

            </div>

        </div>

    </div>


    <!-- PAYMENT TABLE -->

    <div class="card shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table
                    id="paymentTable"
                    class="table table-bordered table-hover align-middle"
                >

                    <thead class="table-dark">

                        <tr>

                            <th>User</th>
                            <th>Email</th>
                            <th>Course</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Status</th>
                            <th>Reference</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>

                    </thead>

                    <tbody>

                    <?php if (empty($payments)): ?>

                        <tr>

                            <td
                                colspan="8"
                                class="text-center text-muted py-5"
                            >

                                <i class="bi bi-credit-card-2-front fs-2 d-block mb-2"></i>

                                No payment records found.

                            </td>

                        </tr>

                    <?php else: ?>

                        <?php foreach ($payments as $payment): ?>

                            <?php

                            /*
                            |--------------------------------------------------------------------------
                            | Status
                            |--------------------------------------------------------------------------
                            */

                            $status = strtolower(
                                trim(
                                    (string) (
                                        $payment['status'] ?? 'pending'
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

                            if ($method === 'paystack') {

                                $methodLabel =
                                    '<span class="badge bg-primary">
                                        Paystack
                                    </span>';

                            } elseif ($method === 'manual') {

                                $methodLabel =
                                    '<span class="badge bg-secondary">
                                        Manual
                                    </span>';

                            } else {

                                $methodLabel =
                                    '<span class="badge bg-dark">'
                                    .
                                    htmlspecialchars(
                                        $method ?: 'Unknown'
                                    )
                                    .
                                    '</span>';
                            }


                            /*
                            |--------------------------------------------------------------------------
                            | Date
                            |--------------------------------------------------------------------------
                            */

                            $createdAt = '—';

                            if (!empty($payment['created_at'])) {

                                $timestamp = strtotime(
                                    $payment['created_at']
                                );

                                if ($timestamp !== false) {

                                    $createdAt = date(
                                        'M d, Y • h:i A',
                                        $timestamp
                                    );
                                }
                            }

                            ?>

                            <tr>

                                <!-- USER -->

                                <td>

                                    <strong>
                                        <?= htmlspecialchars(
                                            $payment['user_name']
                                            ?? 'Unknown'
                                        ) ?>
                                    </strong>

                                </td>


                                <!-- EMAIL -->

                                <td>

                                    <?= htmlspecialchars(
                                        $payment['user_email']
                                        ?? '—'
                                    ) ?>

                                </td>


                                <!-- COURSE -->

                                <td>

                                    <?= htmlspecialchars(
                                        $payment['course_title']
                                        ?? 'Unknown course'
                                    ) ?>

                                </td>


                                <!-- AMOUNT -->

                                <td class="fw-bold">

                                    ₦<?= number_format(
                                        (float) (
                                            $payment['amount'] ?? 0
                                        ),
                                        2
                                    ) ?>

                                </td>


                                <!-- METHOD -->

                                <td>
                                    <?= $methodLabel ?>
                                </td>


                                <!-- STATUS -->

                                <td>

                                    <span
                                        class="badge <?= htmlspecialchars(
                                            $statusClass
                                        ) ?>"
                                    >

                                        <i class="bi bi-<?= htmlspecialchars(
                                            $statusIcon
                                        ) ?>"></i>

                                        <?= htmlspecialchars(
                                            $statusLabel
                                        ) ?>

                                    </span>

                                </td>


                                <!-- REFERENCE -->

                                <td>

                                    <code>
                                        <?= htmlspecialchars(
                                            $payment['reference']
                                            ?? '—'
                                        ) ?>
                                    </code>

                                </td>


                                <!-- DATE -->

                                <td>

                                    <?= htmlspecialchars(
                                        $createdAt
                                    ) ?>

                                </td>
                                <td>
                                    <a
                                        href="payment-details.php?id=<?= (int) $payment['id'] ?>"
                                        class="btn btn-sm btn-outline-primary"
                                    >
                                        <i class="bi bi-eye"></i>
                                        View
                                    </a>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


<!-- SEARCH -->

<script>

document.addEventListener('DOMContentLoaded', function () {

    const searchInput =
        document.getElementById('paymentSearch');

    const table =
        document.getElementById('paymentTable');

    if (!searchInput || !table) {
        return;
    }

    const rows =
        table.querySelectorAll('tbody tr');

    searchInput.addEventListener('input', function () {

        const value =
            this.value
                .trim()
                .toLowerCase();

        rows.forEach(function (row) {

            const text =
                row.textContent.toLowerCase();

            row.style.display =
                text.includes(value)
                    ? ''
                    : 'none';

        });

    });

});

</script>


<?php

include __DIR__ . '/inc/script.php';

?>