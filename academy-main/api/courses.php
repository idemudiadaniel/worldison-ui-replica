<?php
/**
 * API: GET /api/courses.php?page=1&limit=20
 * List published courses for the public Academy.
 */
require_once __DIR__ . '/_bootstrap.php';

if (http_method() !== 'GET') {
    json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
}

$page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$limit = filter_var($_GET['limit'] ?? 100, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 100]]);
if ($page === false || $limit === false) {
    json_response(['ok' => false, 'error' => 'Invalid pagination parameters'], 400);
}

try {
    $courseService = new CourseService($pdo);
    $result = $courseService->getPublishedCourses($page, $limit);
    foreach ($result['courses'] as &$course) {
        $thumbnail = resolveWebImagePath($course['thumbnail'] ?? null, 'assets/uploads/thumbnails', 'assets/img/default-course.jpg');
        $course['thumbnail_url'] = preg_match('#^(https?://|//)#i', $thumbnail) ? $thumbnail : '/' . ltrim($thumbnail, '/');
    }
    unset($course);

    json_response(['ok' => true, 'data' => $result]);
} catch (Exception $e) {
    error_log($e->getMessage());
    json_response(['ok' => false, 'error' => 'Unable to load courses'], 500);
}
