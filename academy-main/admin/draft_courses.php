<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);



require_once "../inc/db.php";
require_once "../inc/auth.php";
require_once __DIR__ . '/../inc/csrf.php';

$allowedRoles = ['instructor', 'admin', 'ceo'];

if (
    empty($_SESSION['user_id']) ||
    empty($_SESSION['role']) ||
    !in_array($_SESSION['role'], $allowedRoles, true)
) {
    die('Access denied.');
}

$userId = (int) $_SESSION['user_id'];
$role   = $_SESSION['role'];

/*
|--------------------------------------------------------------------------
| Publish / Draft Toggle
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_status'])) {

    $courseId = (int) $_POST['course_id'];

    if ($role === 'instructor') {

        $stmt = $pdo->prepare("
            SELECT id, status
            FROM courses
            WHERE id = ?
            AND instructor_id = ?
            LIMIT 1
        ");

        $stmt->execute([$courseId, $userId]);

    } else {

        $stmt = $pdo->prepare("
            SELECT id, status
            FROM courses
            WHERE id = ?
            LIMIT 1
        ");

        $stmt->execute([$courseId]);
    }

    $course = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($course) {

        $newStatus = $course['status'] === 'published'
            ? 'draft'
            : 'published';

        $update = $pdo->prepare("
            UPDATE courses
            SET
                status = ?,
                updated_at = NOW()
            WHERE id = ?
        ");

        $update->execute([
            $newStatus,
            $courseId
        ]);
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

/*
|--------------------------------------------------------------------------
| Fetch Courses
|--------------------------------------------------------------------------
*/

if ($role === 'instructor') {

    $stmt = $pdo->prepare("
        SELECT
            *
        FROM courses
        WHERE instructor_id = ?
        ORDER BY created_at DESC, id DESC
    ");

    $stmt->execute([$userId]);

} else {

    $stmt = $pdo->query("
        SELECT
            c.*,
            u.name AS instructor_name
        FROM courses c
        LEFT JOIN users u
            ON u.id = c.instructor_id
        ORDER BY c.created_at DESC, c.id DESC
    ");
}

$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = "Draft Courses - LMS";

include __DIR__ . '/inc/header.php';
include __DIR__ . '/inc/sidebar.php';
include __DIR__ . '/inc/navbar.php';
?>

<div class="container-fluid pt-4 px-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="mb-1">
                <i class="fas fa-book me-2"></i>
                Manage Courses
            </h3>

            <p class="text-muted mb-0">
                Publish, unpublish, edit and manage your courses.
            </p>
        </div>

        <a href="upload_course.php" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>
            New Course
        </a>

    </div>

    <div class="bg-light rounded p-4">

        <?php if (empty($courses)): ?>

            <div class="text-center py-5">

                <i class="fas fa-book-open fa-3x text-muted mb-3"></i>

                <h5>No courses found</h5>

                <p class="text-muted">
                    You haven't created any courses yet.
                </p>

            </div>

        <?php else: ?>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>

                            <th>Course</th>

                            <?php if ($role !== 'instructor'): ?>
                                <th>Instructor</th>
                            <?php endif; ?>

                            <th>Type</th>

                            <th>Price</th>

                            <th>Status</th>

                            <th width="320">Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php foreach ($courses as $course): ?>

                        <tr>

                            <td>

                                <strong>
                                    <?= htmlspecialchars($course['title']) ?>
                                </strong>

                            </td>

                            <?php if ($role !== 'instructor'): ?>

                                <td>

                                    <?= htmlspecialchars(
                                        $course['instructor_name'] ?? 'Unknown'
                                    ) ?>

                                </td>

                            <?php endif; ?>

                            <td>

                                <span class="badge bg-info">

                                    <?= ucfirst($course['type']) ?>

                                </span>

                            </td>

                            <td>

                                <?= $course['type'] === 'paid'
                                    ? '₦' . number_format((float)$course['price'],2)
                                    : 'Free'; ?>

                            </td>

                            <td>

                                <?php if ($course['status'] === 'published'): ?>

                                    <span class="badge bg-success">

                                        Published

                                    </span>

                                <?php else: ?>

                                    <span class="badge bg-warning text-dark">

                                        Draft

                                    </span>

                                <?php endif; ?>

                            </td>

                            <td>

                                <a
                                    href="edit_course.php?id=<?= $course['id'] ?>"
                                    class="btn btn-primary btn-sm">

                                    Edit

                                </a>

                                <a
                                    href="add_lesson.php?course_id=<?= $course['id'] ?>"
                                    class="btn btn-secondary btn-sm">

                                    Lessons

                                </a>

                                <form
                                    method="POST"
                                    class="d-inline">
                                    <?= csrf_input(); ?>
                                    <input
                                        type="hidden"
                                        name="course_id"
                                        value="<?= (int)$course['id'] ?>">


                                    <button
                                        type="submit"
                                        name="toggle_status"
                                        class="btn btn-sm <?= $course['status'] === 'published'
                                            ? 'btn-warning'
                                            : 'btn-success'; ?>">

                                        <?= $course['status'] === 'published'
                                            ? 'Move to Draft'
                                            : 'Publish'; ?>

                                    </button>

                                </form>

                                <a
                                    href="delete_course.php?id=<?= $course['id'] ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete this course permanently?')">

                                    Delete

                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </div>

</div>

<?php include __DIR__ . '/inc/script.php'; ?>