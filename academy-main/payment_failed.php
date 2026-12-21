<?php

/**
 * Worldison Academy
 * Payment Failed
 *
 * User-facing page displayed when payment verification
 * or processing fails.
 */

session_start();

$reason = trim($_GET['reason'] ?? '');

$messages = [

    'missing_reference' =>
        'No payment reference was received.',

    'verification_failed' =>
        'We could not verify your payment with Paystack.',

    'processing_failed' =>
        'Your payment was received, but we could not complete the payment processing.',

    'invalid_payment' =>
        'The payment information is invalid.',

    'payment_failed' =>
        'The payment was not completed successfully.',
];

$message = $messages[$reason]
    ?? 'We were unable to complete your payment.';

?>
<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Payment Unsuccessful | Worldison Academy</title>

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

        .failed-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 25px;
            border-radius: 50%;
            background: #fdecec;
            color: #dc3545;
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

        .actions {
            margin-top: 30px;
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 11px 22px;
            border-radius: 8px;
        }

    </style>

</head>

<body>

<div class="payment-card">

    <div class="failed-icon">
        ×
    </div>

    <h1>Payment Unsuccessful</h1>

    <p>
        <?= htmlspecialchars(
            $message,
            ENT_QUOTES,
            'UTF-8'
        ) ?>
    </p>

    <p>
        If money was deducted from your account, please
        do not make another payment immediately.
        Your payment may still be processing.
    </p>

    <div class="actions">

        <a
            href="/"
            class="btn btn-outline-secondary"
        >
            Back to Home
        </a>

        <a
            href="/admin/dashboard.php"
            class="btn btn-primary"
        >
            Go to Dashboard
        </a>

    </div>

</div>

</body>
</html>