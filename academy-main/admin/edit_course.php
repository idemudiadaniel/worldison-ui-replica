<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);


require_once __DIR__ . "/inc/db.php";
require_once __DIR__ . "/../inc/auth.php";
require_once __DIR__ . "/../inc/csrf.php";

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

$allowed = ['admin', 'ceo', 'instructor'];

if (
    empty($_SESSION['user_id']) ||
    empty($_SESSION['role']) ||
    !in_array($_SESSION['role'], $allowed, true)
) {
    die('Access denied.');
}

$role          = $_SESSION['role'];
$instructor_id = (int) $_SESSION['user_id'];
$course_id     = (int) ($_GET['id'] ?? 0);

if ($course_id <= 0) {
    die('Invalid course ID.');
}

/*
|--------------------------------------------------------------------------
| Load Course
|--------------------------------------------------------------------------
*/

if ($role === 'instructor') {

    $stmt = $pdo->prepare("
        SELECT *
        FROM courses
        WHERE id = ?
        AND instructor_id = ?
        LIMIT 1
    ");

    $stmt->execute([$course_id, $instructor_id]);

} else {

    $stmt = $pdo->prepare("
        SELECT *
        FROM courses
        WHERE id = ?
        LIMIT 1
    ");

    $stmt->execute([$course_id]);
}

$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    die('Course not found.');
}

/*
|--------------------------------------------------------------------------
| Update Course
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    csrf_verify();

    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $type        = $_POST['type'] ?? 'free';

    $price = ($type === 'paid')
        ? (float) ($_POST['price'] ?? 0)
        : 0;

    $price_status = ($type === 'paid')
        ? 'pending'
        : 'approved';
        


    /*
    |--------------------------------------------------------------------------
    | Thumbnail Upload
    |--------------------------------------------------------------------------
    */

    $thumbnail = $course['thumbnail'];

    if (
        isset($_FILES['thumbnail']) &&
        $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK
    ) {

        $uploadDir = __DIR__ . '/../assets/uploads/thumbnails/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $extension = strtolower(pathinfo(
            $_FILES['thumbnail']['name'],
            PATHINFO_EXTENSION
        ));

        $filename = uniqid('thumb_', true) . '.' . $extension;

        $destination = $uploadDir . $filename;

        if (move_uploaded_file($_FILES['thumbnail']['tmp_name'], $destination)) {

            $thumbnail = 'assets/uploads/thumbnails/' . $filename;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Save Course
    |--------------------------------------------------------------------------
    */

    if ($role === 'instructor') {

        $stmt = $pdo->prepare("
            UPDATE courses
            SET
                title=?,
                description=?,
                type=?,
                price=?,
                price_status=?,
                thumbnail=?,
                updated_at=NOW()
            WHERE id=?
            AND instructor_id=?
        ");

        $stmt->execute([
            $title,
            $description,
            $type,
            $price,
            $price_status,
            $thumbnail,
            $course_id,
            $instructor_id
        ]);

    } else {

        $stmt = $pdo->prepare("
            UPDATE courses
            SET
                title=?,
                description=?,
                type=?,
                price=?,
                price_status=?,
                thumbnail=?,
                updated_at=NOW()
            WHERE id=?
        ");

        $stmt->execute([
            $title,
            $description,
            $type,
            $price,
            $price_status,
            $thumbnail,
            $course_id
        ]);
    }

    header("Location: edit_course.php?id={$course_id}&updated=1");
    exit;
}

/*
|--------------------------------------------------------------------------
| Lessons
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *
    FROM lessons
    WHERE course_id=?
    ORDER BY order_no ASC, created_at ASC
");

$stmt->execute([$course_id]);

$lessons = $stmt->fetchAll(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| Page Variables
|--------------------------------------------------------------------------
*/

$pageTitle = 'Edit Course';

include __DIR__ . '/inc/header.php';
include __DIR__ . '/inc/sidebar.php';
include __DIR__ . '/inc/navbar.php';

/*
|--------------------------------------------------------------------------
| Page View
|--------------------------------------------------------------------------
*/

include __DIR__ . '/inc/edit_course_view.php';

/*
|--------------------------------------------------------------------------
| Scripts
|--------------------------------------------------------------------------
*/

include __DIR__ . '/inc/edit_course_script.php';

include __DIR__ . '/inc/script.php';