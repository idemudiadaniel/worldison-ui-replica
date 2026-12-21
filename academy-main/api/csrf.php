<?php
/**
 * API: GET /api/csrf.php
 * Return the current session's CSRF token for same-origin API form posts.
 */
require_once __DIR__ . '/_bootstrap.php';

if (http_method() !== 'GET') {
    json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
}

json_response(['ok' => true, 'data' => ['token' => csrf_token()]]);
