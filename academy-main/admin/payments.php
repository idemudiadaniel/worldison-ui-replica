<?php

/**
 * Worldison Academy
 * My Payments
 *
 * Displays payment history belonging only
 * to the currently authenticated user.
 */

require_once "../inc/db.php";
require_once "../inc/payment/PaymentRepository.php";

session_start();


/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

if (empty($_SESSION['user_id'])) {

    header('Location: login.php');

    exit;
}


$userId = (int) $_SESSION['user_id'];


if ($userId <= 0) {

    session_destroy();

    header('Location: login.php');

    exit;
}


/*
|--------------------------------------------------------------------------
| Payment Repository
|--------------------------------------------------------------------------
*/

$paymentRepository =
    new PaymentRepository($pdo);


/*
|--------------------------------------------------------------------------
| Get Current User's Payments
|--------------------------------------------------------------------------
*/

$payments =
    $paymentRepository->getUserPayments(
        $userId
    );


/*
|--------------------------------------------------------------------------
| Page
|--------------------------------------------------------------------------
*/

$pageTitle = 'My Payments - Worldison Academy';
include __DIR__ . '/inc/header.php';
include __DIR__ . '/inc/sidebar.php';
include __DIR__ . '/inc/navbar.php';
?>



<div class="container-fluid px-4 mt-4">

    <!-- =========================================================
         PAGE HEADER
    ========================================================== -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-1">

                <i class="bi bi-credit-card"></i>

                My Payments

            </h3>

            <p class="text-muted mb-0">

                View your course payment history.

            </p>

        </div>

    </div>


    <!-- =========================================================
         PAYMENT HISTORY
    ========================================================== -->

    <div class="card shadow-sm">

        <div class="card-body">

            <?php if (empty($payments)): ?>

                <!-- =================================================
                     EMPTY STATE
                ================================================== -->

                <div class="text-center py-5">

                    <i
                        class="bi bi-credit-card-2-front"
                        style="font-size: 3rem;"
                    ></i>

                    <h5 class="mt-3">
                        No payments yet
                    </h5>

                    <p class="text-muted mb-0">

                        You have not made any course payments.

                    </p>

                </div>


            <?php else: ?>


                <!-- =================================================
                     SEARCH
                ================================================== -->

                <div class="mb-3">

                    <div class="input-group">

                        <span class="input-group-text">

                            <i class="bi bi-search"></i>

                        </span>

                        <input
                            type="search"
                            id="paymentSearch"
                            class="form-control"
                            placeholder="Search your payments..."
                            autocomplete="off"
                        >

                    </div>

                </div>


                <!-- =================================================
                     PAYMENT TABLE
                ================================================== -->

                <div class="table-responsive">

                    <table
                        id="paymentTable"
                        class="table table-bordered table-hover align-middle"
                    >

                        <thead class="table-dark">

                            <tr>

                                <th>Course</th>

                                <th>Amount</th>

                                <th>Method</th>

                                <th>Status</th>

                                <th>Reference</th>

                                <th>Date</th>

                            </tr>

                        </thead>


                        <tbody>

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
                                        $payment['status']
                                        ?? 'pending'
                                    )
                                )
                            );


                            if ($status === 'success') {

                                $statusClass =
                                    'bg-success';

                                $statusIcon =
                                    'check-circle';

                                $statusLabel =
                                    'Successful';

                            } elseif ($status === 'failed') {

                                $statusClass =
                                    'bg-danger';

                                $statusIcon =
                                    'x-circle';

                                $statusLabel =
                                    'Failed';

                            } elseif ($status === 'pending') {

                                $statusClass =
                                    'bg-warning text-dark';

                                $statusIcon =
                                    'clock';

                                $statusLabel =
                                    'Pending';

                            } else {

                                $statusClass =
                                    'bg-secondary';

                                $statusIcon =
                                    'question-circle';

                                $statusLabel =
                                    ucfirst($status);
                            }


                            /*
                            |--------------------------------------------------------------------------
                            | Method
                            |--------------------------------------------------------------------------
                            */

                            $method = strtolower(
                                trim(
                                    (string) (
                                        $payment['method']
                                        ?? ''
                                    )
                                )
                            );


                            if ($method === 'paystack') {

                                $methodLabel =
                                    'Paystack';

                            } elseif ($method === 'manual') {

                                $methodLabel =
                                    'Manual';

                            } else {

                                $methodLabel =
                                    ucfirst(
                                        $method ?: 'Unknown'
                                    );
                            }


                            /*
                            |--------------------------------------------------------------------------
                            | Date
                            |--------------------------------------------------------------------------
                            */

                            $createdAt = '—';


                            if (
                                !empty(
                                    $payment['created_at']
                                )
                            ) {

                                $timestamp =
                                    strtotime(
                                        $payment['created_at']
                                    );


                                if (
                                    $timestamp !== false
                                ) {

                                    $createdAt =
                                        date(
                                            'M d, Y • h:i A',
                                            $timestamp
                                        );
                                }
                            }

                            ?>

                            <tr>

                                <!-- COURSE -->

                                <td>

                                    <div class="fw-semibold">

                                        <?= htmlspecialchars(
                                            $payment['course_title']
                                            ?? 'Unknown course'
                                        ) ?>

                                    </div>

                                </td>


                                <!-- AMOUNT -->

                                <td class="fw-bold">

                                    ₦<?= number_format(
                                        (float) (
                                            $payment['amount']
                                            ?? 0
                                        ),
                                        2
                                    ) ?>

                                </td>


                                <!-- METHOD -->

                                <td>

                                    <span class="badge bg-primary">

                                        <?= htmlspecialchars(
                                            $methodLabel
                                        ) ?>

                                    </span>

                                </td>


                                <!-- STATUS -->

                                <td>

                                    <span
                                        class="badge <?= htmlspecialchars(
                                            $statusClass
                                        ) ?>"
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

                            </tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>


<!-- =========================================================
     SEARCH
========================================================== -->

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        const searchInput =
            document.getElementById(
                'paymentSearch'
            );

        const table =
            document.getElementById(
                'paymentTable'
            );


        if (!searchInput || !table) {
            return;
        }


        const rows =
            table.querySelectorAll(
                'tbody tr'
            );


        searchInput.addEventListener(
            'input',
            function () {

                const value =
                    this.value
                        .trim()
                        .toLowerCase();


                rows.forEach(
                    function (row) {

                        const text =
                            row.textContent
                                .toLowerCase();


                        row.style.display =
                            text.includes(value)
                                ? ''
                                : 'none';

                    }
                );

            }
        );

    }
);

</script>


<?php include __DIR__ . '/inc/script.php'; ?>