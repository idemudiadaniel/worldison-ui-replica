<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "inc/db.php";

// Only CEO can permanently delete courses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'ceo') {
    header("Location: dashboard.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid course ID.");
}

$course_id = (int)$_GET['id'];

// Verify course exists
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$course_id]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    die("Course not found.");
}

try {

    $pdo->beginTransaction();

    /*
    |--------------------------------------------------------------------------
    | Delete related records first
    |--------------------------------------------------------------------------
    */

    $tables = [
        'payments',
        'enrollments',
        'certificate_requests',
        'lessons'
    ];

    foreach ($tables as $table) {
        $stmt = $pdo->prepare("DELETE FROM {$table} WHERE course_id = ?");
        $stmt->execute([$course_id]);
    }

    /*
    |--------------------------------------------------------------------------
    | Delete thumbnail
    |--------------------------------------------------------------------------
    */

    if (!empty($course['thumbnail'])) {
        $thumbnail = $course['thumbnail'];

        if (file_exists($thumbnail)) {
            unlink($thumbnail);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Delete course
    |--------------------------------------------------------------------------
    */

    $stmt = $pdo->prepare("DELETE FROM courses WHERE id = ?");
    $stmt->execute([$course_id]);

    $pdo->commit();

    echo "<script>
        alert('Course permanently deleted successfully.');
        window.location.href='manage_courses.php';
    </script>";

} catch (Exception $e) {

    $pdo->rollBack();

    die("Delete failed: " . $e->getMessage());
}