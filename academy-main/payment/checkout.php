<?php



require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/auth.php';
require_once __DIR__ . '/../inc/csrf.php';

if (empty($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$user_id   = (int)$_SESSION['user_id'];
$course_id = (int)($_GET['course_id'] ?? 0);

if ($course_id <= 0) {
    exit('Invalid course.');
}

/*
|--------------------------------------------------------------------------
| Course
|--------------------------------------------------------------------------
*/

$sql = "
    SELECT
        c.*,
        u.name AS instructor_name
    FROM courses c
    INNER JOIN users u
        ON u.id = c.instructor_id
    WHERE c.id = ?
    LIMIT 1
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$course_id]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    exit('Course not found.');
}

/*
|--------------------------------------------------------------------------
| Already enrolled?
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT 1
    FROM enrollments
    WHERE user_id = ?
      AND course_id = ?
    LIMIT 1
");
$stmt->execute([$user_id, $course_id]);

if ($stmt->fetchColumn()) {
    header("Location: ../admin/view_courses.php?id={$course_id}");
    exit;
}

/*
|--------------------------------------------------------------------------
| User
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        name,
        email,
        phone,
        address,
        country
    FROM users
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$user_id]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    exit('User not found.');
}

/*
|--------------------------------------------------------------------------
| Defaults
|--------------------------------------------------------------------------
*/

$user['phone']   = $user['phone'] ?? '';
$user['address'] = $user['address'] ?? '';
$user['country'] = $user['country'] ?: 'Nigeria';

$thumbnail = !empty($course['thumbnail'])
    ? '../' . ltrim($course['thumbnail'], '/')
    : '../assets/img/course-placeholder.jpg';

$pageTitle = 'Checkout';
$basePath  = '../admin/';


include __DIR__ . '/../admin/inc/header.php';
include __DIR__ . '/../admin/inc/sidebar.php';
include __DIR__ . '/../admin/inc/navbar.php';

?>

<div class="container-fluid pt-4 px-4">

    <div class="row mb-4">
        <div class="col">
            <h3 class="fw-bold">Checkout</h3>
            <p class="text-muted">
                Complete your payment to enroll in this course.
            </p>
        </div>
    </div>

    <form action="process_payment.php" method="POST">

        <?= csrf_input(); ?>

        <input type="hidden" name="course_id" value="<?= $course_id ?>">

        <div class="row g-4">

            <!-- Billing Information -->

            <div class="col-lg-8">

                <div class="bg-light rounded p-4 shadow-sm">

                    <h5 class="mb-4">Billing Information</h5>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Full Name</label>

                            <input
                                type="text"
                                class="form-control"
                                id="name"
                                name="name"
                                autocomplete="name"
                                value="<?= htmlspecialchars($user['name']) ?>"
                                required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email Address</label>

                            <input
                                type="email"
                                class="form-control"
                                id="email"
                                name="email"
                                autocomplete="email"
                                value="<?= htmlspecialchars($user['email']) ?>"
                                required>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone Number</label>

                            <input
                                type="tel"
                                class="form-control"
                                id="phone"
                                name="phone"
                                autocomplete="tel"
                                value="<?= htmlspecialchars($user['phone']) ?>"
                                placeholder="+234..."
                                required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="address" class="form-label">Address</label>

                            <input
                                type="text"
                                class="form-control"
                                id="address"
                                name="address"
                                autocomplete="street-address"
                                value="<?= htmlspecialchars($user['address']) ?>"
                                required>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label for="country" class="form-label">Country</label>

                            <input
                                type="text"
                                class="form-control"
                                id="country"
                                name="country"
                                autocomplete="country-name"
                                value="<?= htmlspecialchars($user['country']) ?>"
                                required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="payment_method" class="form-label">Payment Method</label>
                        <select
                            class="form-select"
                            id="payment_method"
                            name="payment_method"
                            autocomplete="off"
                            required>
                        
                            <option value="paystack" selected>
                                Paystack
                            </option>
                        
                            <option value="manual">
                                Manual Bank Transfer
                            </option>
                        
                        </select>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Order Summary -->

            <div class="col-lg-4">

                <div class="bg-light rounded p-4 shadow-sm sticky-top">

                    <h5 class="mb-4">
                        Order Summary
                    </h5>

                    <img
                        src="<?= htmlspecialchars($thumbnail) ?>"
                        class="img-fluid rounded mb-3"
                        style="height:220px;object-fit:cover;width:100%;"
                        alt="<?= htmlspecialchars($course['title']) ?>">

                    <h5>
                        <?= htmlspecialchars($course['title']) ?>
                    </h5>

                    <p class="text-muted">
                        Instructor:
                        <?= htmlspecialchars($course['instructor_name']) ?>
                    </p>

                    <hr>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Course Price</span>
                        <strong>₦<?= number_format((float)$course['price'], 2) ?></strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Processing Fee</span>
                        <span>₦0.00</span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between fs-5 mb-4">
                        <strong>Total</strong>
                        <strong class="text-success">
                            ₦<?= number_format((float)$course['price'], 2) ?>
                        </strong>
                    </div>

                    <button
                        type="submit"
                        class="btn btn-success w-100 py-2">

                        <i class="fas fa-lock me-2"></i>
                        Proceed to Payment

                    </button>

                </div>

            </div>

        </div>

    </form>

</div>

<?php include __DIR__ . '/../admin/inc/script.php'; ?>