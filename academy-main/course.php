<?php
$courseId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$destination = $courseId === false || $courseId === null
    ? '/academy'
    : '/academy/id-' . $courseId;
header('Location: ' . $destination, true, 302);
exit;
