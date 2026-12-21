<?php

/**
 * Worldison Academy
 * Payment Success
 *
 * User-facing page displayed after a successful payment.
 */

session_start();

$courseId = (int) ($_GET['course_id'] ?? 0);
$reference = trim($_GET['reference'] ?? '');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Payment Successful | Worldison Academy</title>

    <link
        rel="stylesheet"
        href="/assets/css/bootstrap.min.css"
    >

    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f5f7fa;
            font-family: Arial, sans-serif;
        }

        .payment-card {
            width: 100%;
            max-width: 520px;
            background: #fff;
            border-radius: 16px;
            padding: 45px 35px;
            text-align: center;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.08);
        }

        .success-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 25px;
            border-radius: 50%;
            background: #e8f8ef;
            color: #198754;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 42px;
            font-weight: bold;
        }

        .payment-card h1 {
            font-size: 28px;
            margin-bottom: 12px;
            color: #212529;
        }

        .payment-card p {
            color: #6c757d;
            line-height: 1.6;
        }

        .reference {
            margin: 25px 0;
            padding: 14px;
            background: #f8f9fa;
            border-radius: 8px;
            font-size: 14px;
            word-break: break-all;
        }

        .btn-primary {
            padding: 12px 24px;
            border-radius: 8px;
        }
    </style>
</head>

<body>

<div class="payment-card">

    <div class="success-icon">
        ✓
    </div>

    <h1>Payment Successful</h1>

    <p>
        Your payment has been successfully processed.
        Your course enrollment is now active.
    </p>

    <?php if ($reference !== ''): ?>

        <div class="reference">
            <strong>Payment Reference</strong><br>

            <?= htmlspecialchars(
                $reference,
                ENT_QUOTES,
                'UTF-8'
            ) ?>
        </div>

    <?php endif; ?>


    <?php if ($courseId > 0): ?>

        <a
            href="/admin/course-details.php?id=<?= $courseId ?>"
            class="btn btn-primary"
        >
            Go to Course
        </a>

    <?php else: ?>

        <a
            href="/admin/dashboard.php"
            class="btn btn-primary"
        >
            Go to Dashboard
        </a>

    <?php endif; ?>

</div>

</body>
</html>