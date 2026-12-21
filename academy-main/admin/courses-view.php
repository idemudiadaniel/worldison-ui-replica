<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

require_once "inc/db.php";
require_once __DIR__ . '/../app/Repositories/CourseRepository.php';

/*
|--------------------------------------------------------------------------
| Courses
|--------------------------------------------------------------------------
*/

$courses = [];
$useNewBackend = false;

/*
|--------------------------------------------------------------------------
| Try Repository Backend
|--------------------------------------------------------------------------
*/

try {

    if (class_exists('CourseRepository')) {

        $courseRepo = new CourseRepository($pdo);

        if (
            isset($_SESSION['user_id']) &&
            ($_SESSION['role'] ?? '') === 'instructor'
        ) {
            $courses = $courseRepo->getAllCourses(
                (int) $_SESSION['user_id']
            );
        } else {
            $courses = $courseRepo->getAllCourses();
        }

        $useNewBackend = true;
    }

} catch (PDOException $e) {

    error_log(
        "DB backend error in courses-view.php: " .
        $e->getMessage()
    );

    $courses = [];
    $useNewBackend = false;
}

/*
|--------------------------------------------------------------------------
| Legacy Database Fallback
|--------------------------------------------------------------------------
*/

if (!$useNewBackend) {

    try {

        if (
            isset($_SESSION['user_id']) &&
            ($_SESSION['role'] ?? '') === 'instructor'
        ) {

            // Instructor: show only their courses
            $stmt = $pdo->prepare("
                SELECT
                    c.*,
                    u.name AS instructor_name,
                    u.profile_picture,
                    cat.name AS category_name
                FROM courses c
                JOIN users u
                    ON c.instructor_id = u.id
                LEFT JOIN categories cat
                    ON c.category_id = cat.id
                WHERE c.instructor_id = ?
                ORDER BY c.id DESC
            ");

            $stmt->execute([
                (int) $_SESSION['user_id']
            ]);

        } else {

            // Admin / other roles: show all courses
            $stmt = $pdo->prepare("
                SELECT
                    c.*,
                    u.name AS instructor_name,
                    u.profile_picture,
                    cat.name AS category_name
                FROM courses c
                JOIN users u
                    ON c.instructor_id = u.id
                LEFT JOIN categories cat
                    ON c.category_id = cat.id
                ORDER BY c.id DESC
            ");

            $stmt->execute();
        }

        $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {

        error_log(
            "DB error in courses-view.php: " .
            $e->getMessage()
        );

        $courses = [];
    }
}

/*
|--------------------------------------------------------------------------
| Page
|--------------------------------------------------------------------------
*/

$pageTitle = 'Courses - LMS';

include __DIR__ . '/inc/header.php';
include __DIR__ . '/inc/sidebar.php';
include __DIR__ . '/inc/navbar.php';

?>

<div class="main-content" id="mainContent">

    <!-- Page Header -->
    <div class="bg-body-light py-4 mb-4">

        <div class="container text-center">

            <h1 class="h3 fw-bold mb-1">
                Available Courses
            </h1>

            <p class="fs-sm text-muted">
                Explore free and premium courses by expert instructors.
            </p>

            <input
                type="text"
                id="courseSearch"
                class="form-control w-50 mx-auto mt-2"
                placeholder="Search by title, category, or instructor"
                autocomplete="off"
            >

        </div>

    </div>


    <!-- Courses Section -->
    <section id="courses" class="courses section">

        <div class="container">

            <div
                class="row gy-4"
                id="coursesContainer"
            >

                <?php if (!empty($courses)): ?>

                    <?php foreach ($courses as $course): ?>

                        <?php

                        /*
                         * Course information
                         */
                        $courseId = (int) ($course['id'] ?? 0);

                        $courseTitle = $course['title']
                            ?? 'Untitled Course';

                        $categoryName = $course['category_name']
                            ?? 'Uncategorized';

                        $instructorName = $course['instructor_name']
                            ?? 'Unknown Instructor';

                        /*
                         * Course thumbnail
                         *
                         * ImageService handles:
                         * - NULL
                         * - empty values
                         * - missing files
                         * - external URLs
                         * - default thumbnail
                         */
                        $thumbnail = ImageService::thumbnail(
                            $course['thumbnail'] ?? null
                        );

                        /*
                         * Instructor profile image
                         *
                         * Kept separate for now because profile
                         * images use a different storage location.
                         */
                        $profileImage = $course['profile_picture']
                            ?? '';

                        if (empty(trim($profileImage))) {
                            $profileImage = '../assets/img/trainers/default.jpg';
                        }

                        /*
                         * Description
                         */
                        $description = strip_tags(
                            $course['description'] ?? ''
                        );

                        $description = safe_substr(
                            $description,
                            0,
                            140
                        );

                        /*
                         * Course type / price
                         */
                        $courseType = strtolower(
                            $course['type'] ?? 'free'
                        );

                        $price = (float) (
                            $course['price'] ?? 0
                        );

                        /*
                         * Search attributes
                         */
                        $searchTitle = strtolower(
                            $courseTitle
                        );

                        $searchCategory = strtolower(
                            $categoryName
                        );

                        $searchInstructor = strtolower(
                            $instructorName
                        );

                        ?>

                        <div
                            class="col-lg-4 col-md-6 d-flex align-items-stretch course-card"
                            data-title="<?= htmlspecialchars(
                                $searchTitle,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>"
                            data-category="<?= htmlspecialchars(
                                $searchCategory,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>"
                            data-instructor="<?= htmlspecialchars(
                                $searchInstructor,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>"
                        >

                            <div class="card shadow-sm w-100">

                                <!-- Course Thumbnail -->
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
                                    style="
                                        max-height:220px;
                                        object-fit:cover;
                                        width:100%;
                                    "
                                >

                                <div class="card-body">

                                    <!-- Category + Price -->
                                    <div class="d-flex justify-content-between align-items-center mb-2">

                                        <span class="badge bg-secondary">
                                            <?= htmlspecialchars(
                                                ucfirst($categoryName),
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>
                                        </span>

                                        <span class="fw-bold">

                                            <?php if ($courseType === 'paid'): ?>

                                                ₦<?= number_format(
                                                    $price,
                                                    2
                                                ) ?>

                                            <?php else: ?>

                                                Free

                                            <?php endif; ?>

                                        </span>

                                    </div>


                                    <!-- Course Title -->
                                    <h5 class="card-title">

                                        <a
                                            href="course-details.php?id=<?= $courseId ?>"
                                            class="text-decoration-none"
                                        >
                                            <?= htmlspecialchars(
                                                $courseTitle,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>
                                        </a>

                                    </h5>


                                    <!-- Course Description -->
                                    <p class="card-text text-muted small">

                                        <?= htmlspecialchars(
                                            $description,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                        <?php if (strlen($description) >= 140): ?>
                                            ...
                                        <?php endif; ?>

                                    </p>


                                    <!-- Instructor + Statistics -->
                                    <div class="d-flex justify-content-between align-items-center mt-3">

                                        <!-- Instructor -->
                                        <div class="d-flex align-items-center">

                                            <img
                                                src="<?= htmlspecialchars(
                                                    $profileImage,
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>"
                                                class="rounded-circle me-2"
                                                width="40"
                                                height="40"
                                                style="object-fit:cover;"
                                                alt="<?= htmlspecialchars(
                                                    $instructorName,
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>"
                                            >

                                            <a
                                                href="course-details.php?id=<?= $courseId ?>"
                                                class="fw-semibold text-dark text-decoration-none"
                                            >
                                                <?= htmlspecialchars(
                                                    $instructorName,
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>
                                            </a>

                                        </div>


                                        <!-- Course Statistics -->
                                        <div class="text-muted small">

                                            <i class="bi bi-person"></i>
                                            <?= rand(10, 100) ?>

                                            &nbsp;

                                            <i class="bi bi-heart"></i>
                                            <?= rand(5, 100) ?>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>


                <?php else: ?>

                    <!-- No Courses -->
                    <div class="col-12 text-center py-5">

                        <p class="text-muted mb-3">
                            No courses available yet.
                        </p>

                        <?php if (
                            isset($_SESSION['role']) &&
                            $_SESSION['role'] === 'instructor'
                        ): ?>

                            <a
                                href="upload_course.php"
                                class="btn btn-primary"
                            >
                                Upload your first course
                            </a>

                        <?php endif; ?>

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </section>

</div>

<?php include 'inc/script.php'; ?>

<!-- Client-side Search Filter -->
<script>
const searchInput = document.getElementById('courseSearch');
const courseCards = document.querySelectorAll('.course-card');
if (searchInput && courseCards.length) {
    searchInput.addEventListener('input', () => {
        const term = searchInput.value.toLowerCase().trim();
        courseCards.forEach(card => {
            const title = card.dataset.title || '';
            const category = card.dataset.category || '';
            const instructor = card.dataset.instructor || '';
            card.style.display = (title.includes(term) || category.includes(term) || instructor.includes(term)) ? 'block' : 'none';
        });
    });
}
</script>

</body>
</html>
