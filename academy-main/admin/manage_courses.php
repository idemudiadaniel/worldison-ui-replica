<?php
session_start();
require_once "../inc/db.php";
require_once __DIR__ . '/../inc/csrf.php';
// Only Admin & CEO
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'ceo'])) {
    header("Location: dashboard.php");
    exit;
}

// Fetch courses with instructor details
$stmt = $pdo->query("
    SELECT
        c.*,
        u.name AS instructor_name
    FROM courses c
    LEFT JOIN users u
        ON u.id = c.instructor_id
    ORDER BY c.created_at DESC, c.id DESC
");
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = "Manage Courses";
include __DIR__ . "/inc/header.php";
include __DIR__ . "/inc/sidebar.php";
include __DIR__ . "/inc/navbar.php";
?>

<div class="container-fluid pt-4 px-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">
                <i class="fas fa-book me-2"></i>
                Manage Courses
            </h3>
            <p class="text-muted mb-0">
                View and manage all courses.
            </p>
        </div>

        <a href="dashboard.php" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>
            Dashboard
        </a>
    </div>

    <div class="bg-light rounded p-4">

        <?php if (empty($courses)): ?>

            <div class="alert alert-info mb-0">
                No courses found.
            </div>

        <?php else: ?>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>
                            <th>Thumbnail</th>
                            <th>Course</th>
                            <th>Instructor</th>
                            <th>Type</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Price</th>
                            <th width="260">Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                    <?php foreach ($courses as $course): ?>

                        <?php
                        $thumbnail = !empty($course['thumbnail'])
                            ? "../" . ltrim($course['thumbnail'], "/")
                            : "../assets/img/course-placeholder.jpg";
                        ?>

                        <tr>

                            <td style="width:90px">
                                <img
                                    src="<?= htmlspecialchars(
                                        $thumbnail,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>"
                                    class="card-img-top"
                                    alt="<?= htmlspecialchars(
                                        $courseTitle,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>"
                                    class="rounded"
                                    style="width:70px;height:45px;object-fit:cover;">
                            </td>

                            <td>

                                <strong>
                                    <?= htmlspecialchars($course['title']) ?>
                                </strong>

                                <br>

                                <small class="text-muted">
                                    #<?= (int)$course['id'] ?>
                                </small>

                            </td>

                            <td>
                                <?= htmlspecialchars($course['instructor_name'] ?? 'Unknown') ?>
                            </td>

                            <td>

                                <?php if ($course['type'] === 'paid'): ?>

                                    <span class="badge bg-primary">
                                        Paid
                                    </span>

                                <?php else: ?>

                                    <span class="badge bg-success">
                                        Free
                                    </span>

                                <?php endif; ?>

                            </td>

                            <td>

                                <?php if ($course['type'] === 'paid'): ?>

                                    ₦<?= number_format($course['price'], 2) ?>

                                <?php else: ?>

                                    Free

                                <?php endif; ?>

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

                                <?php
                                $badge = "bg-success";

                                if ($course['price_status'] === "pending") {
                                    $badge = "bg-warning text-dark";
                                }

                                if ($course['price_status'] === "rejected") {
                                    $badge = "bg-danger";
                                }
                                ?>

                                <span class="badge <?= $badge ?>">
                                    <?= ucfirst($course['price_status']) ?>
                                </span>

                            </td>

                            <td>

                                <div class="btn-group btn-group-sm">

                                    <a
                                        href="edit_course.php?id=<?= $course['id'] ?>"
                                        class="btn btn-primary">

                                        <i class="fas fa-edit"></i>

                                    </a>

                                    <?php if ($course['type'] === 'paid' && $course['price_status'] === 'pending'): ?>

                                        <a
                                            href="approve_price.php?id=<?= $course['id'] ?>"
                                            class="btn btn-success"
                                            onclick="return confirm('Approve this course price?')">

                                            <i class="fas fa-check"></i>

                                        </a>

                                    <?php endif; ?>


                                    <a
                                        href="view_course.php?id=<?= $course['id'] ?>"
                                        class="btn btn-info">

                                        <i class="fas fa-eye"></i>

                                    </a>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </div>

</div>

<?php include __DIR__ . "/inc/script.php"; ?>