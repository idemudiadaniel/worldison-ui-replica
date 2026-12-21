<?php
/**
 * API: GET /api/course.php?id=123
 * Get course details with enrollment + progress info.
 */
require_once __DIR__ . '/_bootstrap.php';

$method = http_method();

if ($method !== 'GET') {
    json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
}

$course_id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$slug = trim((string) ($_GET['slug'] ?? ''));
if (($course_id === false || $course_id === null) && $slug === '') {
    json_response(['ok' => false, 'error' => 'Course ID or slug required'], 400);
}

try {
    $courseService = new CourseService($pdo);
    $user_id = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;

    $course = $course_id !== false && $course_id !== null
        ? $courseService->getCourseDetail($course_id, $user_id)
        : $courseService->getCourseDetailBySlug($slug, $user_id);
    if (!$course) {
        json_response(['ok' => false, 'error' => 'Course not found'], 404);
    }

    $lessonService = new LessonService($pdo);
    $course['lessons'] = $lessonService->getCourseLessons((int) $course['id'], $user_id);
    $course['isAuthenticated'] = $user_id !== null;
    $thumbnail = resolveWebImagePath($course['thumbnail'] ?? null, 'assets/uploads/thumbnails', 'assets/img/default-course.jpg');
    $course['thumbnail_url'] = preg_match('#^(https?://|//)#i', $thumbnail) ? $thumbnail : '/' . ltrim($thumbnail, '/');

    json_response([
        'ok' => true,
        'data' => $course,
    ]);
} catch (Exception $e) {
    error_log($e->getMessage());
    json_response(['ok' => false, 'error' => 'Server error'], 500);
}
