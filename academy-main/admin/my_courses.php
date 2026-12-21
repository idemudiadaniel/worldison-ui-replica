<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

require_once "inc/db.php";


$allowed = ['admin', 'ceo', 'instructor'];

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowed)) {
    die("Access denied.");
}


$instructor_id = $_SESSION['user_id'];


// Fetch instructor courses
$stmt = $pdo->prepare("
    SELECT *
    FROM courses
    WHERE instructor_id = ?
    ORDER BY id DESC
");

$stmt->execute([$instructor_id]);

$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);



/*
|--------------------------------------------------------------------------
| Fetch all lessons at once
|--------------------------------------------------------------------------
*/

$lessonsByCourse = [];

if (!empty($courses)) {

    $courseIds = array_column($courses, 'id');

    $placeholders = implode(',', array_fill(0, count($courseIds), '?'));


    $lessonStmt = $pdo->prepare("
        SELECT *
        FROM lessons
        WHERE course_id IN ($placeholders)
        ORDER BY id ASC
    ");


    $lessonStmt->execute($courseIds);

    $lessons = $lessonStmt->fetchAll(PDO::FETCH_ASSOC);



    foreach ($lessons as $lesson) {

        $lessonsByCourse[$lesson['course_id']][] = $lesson;

    }

}



$pageTitle = 'My Courses';

include __DIR__ . '/inc/header.php';
include __DIR__ . '/inc/sidebar.php';
include __DIR__ . '/inc/navbar.php';

?>


<div class="container-fluid pt-4 px-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="mb-1">
                <i class="fa fa-book text-primary me-2"></i>
                My Courses
            </h3>

            <p class="text-muted mb-0">
                Manage your courses and lessons
            </p>
        </div>


        <a href="upload_course.php" class="btn btn-primary">
            <i class="fa fa-upload me-2"></i>
            Upload New Course
        </a>

    </div>




<?php if (empty($courses)): ?>


    <div class="card shadow-sm">

        <div class="card-body text-center">

            <h5 class="text-muted">
                No courses found.
            </h5>

            <a href="upload_course.php" class="btn btn-primary mt-3">
                Upload your first course
            </a>

        </div>

    </div>



<?php else: ?>



<?php foreach ($courses as $course): ?>


<div class="card shadow-sm mb-4">


    <!-- Course Header -->

    <div class="card-header bg-white">

        <div class="d-flex justify-content-between align-items-center">


            <div>


                <h5 class="mb-2">

                    <button 
                        class="btn btn-link text-decoration-none p-0 fw-bold"
                        data-bs-toggle="collapse"
                        data-bs-target="#courseLessons<?= $course['id'] ?>"
                    >

                        <i class="fa fa-chevron-down me-2 text-primary"></i>

                        <?= htmlspecialchars($course['title']) ?>

                    </button>

                </h5>



                <div class="small text-muted">


                    <span class="badge bg-primary me-2">

                        <?= ucfirst($course['type']) ?>

                    </span>



                    <?php if ($course['type'] === 'paid'): ?>

                        ₦<?= number_format($course['price'], 2) ?>

                    <?php else: ?>

                        Free

                    <?php endif; ?>


                    <span class="mx-2">|</span>


                    Category ID:
                    <?= htmlspecialchars($course['category_id'] ?? 'Uncategorized') ?>


                </div>


            </div>




            <div class="btn-group">


                <a href="edit_course.php?id=<?= $course['id'] ?>"
                   class="btn btn-sm btn-outline-primary">

                    <i class="fa fa-edit"></i>

                </a>



                <a href="delete_course.php?id=<?= $course['id'] ?>"
                   class="btn btn-sm btn-outline-danger"
                   onclick="return confirm('Delete this course and all its lessons?')">

                    <i class="fa fa-trash"></i>

                </a>


            </div>



        </div>


    </div>





    <!-- Lessons -->

    <div 
        id="courseLessons<?= $course['id'] ?>"
        class="collapse"
    >

        <div class="card-body">

        <button 
            class="btn btn-success btn-sm mb-3 save-order-btn d-none"
            data-course="<?= $course['id'] ?>"
        >
            <i class="fa fa-save me-1"></i>
            Save Lesson Order
        </button>



            <?php if (!empty($lessonsByCourse[$course['id']])): ?>


                <div class="lesson-list">


                <?php foreach ($lessonsByCourse[$course['id']] as $lesson): ?>


                    <div 
                        class="card border mb-2 lesson-item"
                        data-id="<?= $lesson['id'] ?>"
                    >


                        <div class="card-body py-3">


                            <div class="d-flex justify-content-between align-items-center">


                                <div>


                                    <i class="fa fa-grip-vertical text-muted me-3 drag-handle"></i>


                                    <i class="fa fa-play-circle text-primary me-2"></i>


                                    <?= htmlspecialchars($lesson['title']) ?>


                                </div>




                                <div>


                                    <a href="edit_lesson.php?id=<?= $lesson['id'] ?>"
                                       class="btn btn-sm btn-outline-primary">

                                        <i class="fa fa-edit"></i>

                                    </a>




                                    <a href="delete_lesson.php?id=<?= $lesson['id'] ?>&course_id=<?= $course['id'] ?>"
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Delete this lesson?')">

                                        <i class="fa fa-trash"></i>

                                    </a>


                                </div>



                            </div>


                        </div>


                    </div>



                <?php endforeach; ?>


                </div>



            <?php else: ?>


                <p class="text-muted">

                    No lessons available for this course.

                </p>


            <?php endif; ?>





            <a href="add_lesson.php?course_id=<?= $course['id'] ?>"
               class="btn btn-primary btn-sm mt-3">

                <i class="fa fa-plus me-1"></i>

                Add Lesson

            </a>



        </div>


    </div>



</div>



<?php endforeach; ?>



<?php endif; ?>


</div>



<?php include 'inc/script.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script src="inc/instructor-courses.js"></script>

<script>

document.addEventListener("DOMContentLoaded", function(){

    if(typeof lucide !== "undefined"){
        lucide.createIcons();
    }

});

</script>


</body>
</html>