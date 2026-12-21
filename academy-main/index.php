<?php
// Prefer the built React public site when it is deployed; keep the PHP site as a safe fallback.
$reactIndex = __DIR__ . '/index.html';
if (is_file($reactIndex)) {
    readfile($reactIndex);
    exit;
}

http_response_code(503);
header('Content-Type: text/plain; charset=utf-8');
echo 'The public React site has not been built yet.';
