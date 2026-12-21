
<?php

/**
 * Worldison Academy
 * Create Pending Payment
 *
 * Responsibilities:
 * - Authenticate user
 * - Validate POST request
 * - Validate CSRF token
 * - Validate course
 * - Get authoritative course price
 * - Check existing enrollment
 * - Validate payment method
 * - Generate unique payment reference
 * - Create pending payment
 * - Redirect to Paystack initialization
 *
 * This file does NOT:
 * - communicate with Paystack
 * - verify transactions
 * - mark payments successful
 * - create enrollments
 * - create instructor earnings
 */

session_start();

require_once "../inc/env.php";
require_once "../inc/db.php";
require_once "../inc/auth.php";
require_once "../inc/csrf.php";


/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

if (empty($_SESSION['user_id'])) {

    header("Location: ../login.php");
    exit;
}

$userId = (int) $_SESSION['user_id'];


/*
|--------------------------------------------------------------------------
| Request Method
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    http_response_code(405);

    header('Allow: POST');

    exit('Method Not Allowed.');
}


/*
|--------------------------------------------------------------------------
| CSRF Protection
|--------------------------------------------------------------------------
*/

csrf_verify();


/*
|--------------------------------------------------------------------------
| Course ID
|--------------------------------------------------------------------------
*/

$courseId = (int) ($_POST['course_id'] ?? 0);

if ($courseId <= 0) {

    http_response_code(400);

    exit('Invalid course.');
}


/*
|--------------------------------------------------------------------------
| Payment Method
|--------------------------------------------------------------------------
*/

$paymentMethod = trim(
    $_POST['payment_method'] ?? ''
);

if ($paymentMethod === '') {

    http_response_code(400);

    exit('Please select a payment method.');
}


/*
|--------------------------------------------------------------------------
| Supported Payment Method
|--------------------------------------------------------------------------
|
| The current automated payment flow uses Paystack.
|
| Manual bank transfer should have its own workflow rather
| than being silently processed as Paystack.
|
*/

if ($paymentMethod !== 'paystack') {

    http_response_code(400);

    exit(
        'The selected payment method is currently unavailable.'
    );
}


/*
|--------------------------------------------------------------------------
| Get Course
|--------------------------------------------------------------------------
|
| The browser is NOT trusted for the course price.
|
*/

$stmt = $pdo->prepare("
    SELECT
        id,
        price
    FROM courses
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([
    $courseId
]);

$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {

    http_response_code(404);

    exit('Course not found.');
}


/*
|--------------------------------------------------------------------------
| Check Existing Enrollment
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT 1
    FROM enrollments
    WHERE user_id = ?
      AND course_id = ?
    LIMIT 1
");

$stmt->execute([
    $userId,
    $courseId
]);

if ($stmt->fetchColumn()) {

    header(
        "Location: ../admin/course-details.php?id=" .
        $courseId
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| Validate Course Price
|--------------------------------------------------------------------------
*/

$amount = (float) $course['price'];

if ($amount <= 0) {

    http_response_code(400);

    exit('Invalid course price.');
}


/*
|--------------------------------------------------------------------------
| Generate Unique Payment Reference
|--------------------------------------------------------------------------
*/

try {

    $reference = bin2hex(
        random_bytes(16)
    );

} catch (Throwable $e) {

    error_log(
        'Payment reference generation failed. ' .
        'User: ' . $userId .
        ' Course: ' . $courseId .
        ' Error: ' . $e->getMessage()
    );

    http_response_code(500);

    exit('Unable to create payment.');
}


/*
|--------------------------------------------------------------------------
| Create Pending Payment
|--------------------------------------------------------------------------
*/

try {

    $stmt = $pdo->prepare("
        INSERT INTO payments
        (
            user_id,
            course_id,
            amount,
            reference,
            method,
            status
        )
        VALUES
        (
            ?,
            ?,
            ?,
            ?,
            ?,
            'pending'
        )
    ");

    $stmt->execute([
        $userId,
        $courseId,
        $amount,
        $reference,
        $paymentMethod
    ]);

} catch (PDOException $e) {

    error_log(
        'Payment creation failed. ' .
        'User: ' . $userId .
        ' Course: ' . $courseId .
        ' Reference: ' . $reference .
        ' Error: ' . $e->getMessage()
    );

    http_response_code(500);

    exit(
        'Unable to create payment. Please try again.'
    );
}


/*
|--------------------------------------------------------------------------
| Redirect To Paystack Initialization
|--------------------------------------------------------------------------
|
| paystack_initialize.php will:
|
| 1. Load the pending payment
| 2. Validate ownership
| 3. Build the Paystack payload
| 4. Initialize the transaction
| 5. Redirect the customer to Paystack
|
*/

header(
    "Location: paystack_initialize.php?ref=" .
    rawurlencode($reference)
);

exit;
?>