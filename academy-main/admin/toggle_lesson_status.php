<?php
session_start();

require_once "inc/db.php";
require_once "../inc/auth.php";
require_once "../inc/csrf.php";

$allowed = ['admin', 'ceo', 'instructor'];

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], $allowed, true)) {
    header("Location: dashboard.php");
    exit;
}

$lesson_id = (int)($_GET['id'] ?? 0);
$status    = $_GET['status'] ?? '';

if (!$lesson_id || !in_array($status, ['draft', 'published'], true)) {
    header("Location: my_courses.php");
    exit;
}

// Fetch lesson + course
$stmt = $pdo->prepare("
    SELECT l.id,
           l.course_id,
           c.instructor_id
    FROM lessons l
    INNER JOIN courses c
        ON c.id = l.course_id
    WHERE l.id = ?
    LIMIT 1
");
$stmt->execute([$lesson_id]);

$lesson = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$lesson) {
    header("Location: my_courses.php");
    exit;
}

// Instructors can only edit their own lessons
if (
    $_SESSION['role'] === 'instructor' &&
    (int)$lesson['instructor_id'] !== (int)$_SESSION['user_id']
) {
    header("Location: dashboard.php");
    exit;
}

// Update lesson status
$stmt = $pdo->prepare("
    UPDATE lessons
    SET status = ?
    WHERE id = ?
");
$stmt->execute([$status, $lesson_id]);

header("Location: edit_course.php?id=" . $lesson['course_id']);
exit;