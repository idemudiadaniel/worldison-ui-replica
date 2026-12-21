<?php
// certificate_action.php

ob_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('pcre.jit', '0');

session_start();

require_once "inc/db.php";

/*
|--------------------------------------------------------------------------
| ACCESS CONTROL
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['user_id'], $_SESSION['role'])) {
    die("Access denied: not logged in.");
}

if (!in_array($_SESSION['role'], ['admin', 'ceo'], true)) {
    die("Access denied: insufficient permissions.");
}


/*
|--------------------------------------------------------------------------
| REQUEST VALIDATION
|--------------------------------------------------------------------------
*/

$id = intval($_GET['id'] ?? 0);
$action = strtolower($_GET['action'] ?? '');

$allowedActions = ['approve', 'reject'];

if (!$id || !in_array($action, $allowedActions, true)) {
    die("Invalid request.");
}


/*
|--------------------------------------------------------------------------
| FETCH CERTIFICATE REQUEST
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *
    FROM certificate_requests
    WHERE id = ?
");

$stmt->execute([$id]);

$request = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$request) {
    die("Request not found.");
}


/*
|--------------------------------------------------------------------------
| REJECT CERTIFICATE
|--------------------------------------------------------------------------
*/

if ($action === 'reject') {

    $update = $pdo->prepare("
        UPDATE certificate_requests
        SET
            status = 'rejected',
            admin_id = ?,
            approved_at = NOW()
        WHERE id = ?
    ");

    $update->execute([
        $_SESSION['user_id'],
        $id
    ]);

    header("Location: certificates.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| APPROVE — LOAD mPDF
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/../vendor/autoload.php';


/*
|--------------------------------------------------------------------------
| FETCH STUDENT
|--------------------------------------------------------------------------
*/

$u = $pdo->prepare("
    SELECT
        id,
        student_id,
        name,
        email
    FROM users
    WHERE id = ?
");

$u->execute([$request['user_id']]);

$user = $u->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("Student not found.");
}


/*
|--------------------------------------------------------------------------
| FETCH COURSE
|--------------------------------------------------------------------------
*/

$c = $pdo->prepare("
    SELECT
        id,
        title
    FROM courses
    WHERE id = ?
");

$c->execute([$request['course_id']]);

$course = $c->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    die("Course not found.");
}


/*
|--------------------------------------------------------------------------
| CREATE CERTIFICATE DIRECTORY
|--------------------------------------------------------------------------
*/

$uploadDir = __DIR__ . '/uploads/certificates';

if (!is_dir($uploadDir)) {

    if (!mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
        die("Unable to create certificate directory.");
    }
}


/*
|--------------------------------------------------------------------------
| GENERATE UNIQUE CERTIFICATE CODE
|--------------------------------------------------------------------------
*/

do {

    $cert_code = 'WLD-' . strtoupper(
        substr(
            bin2hex(random_bytes(4)),
            0,
            8
        )
    );

    $chk = $pdo->prepare("
        SELECT id
        FROM certificate_verifications
        WHERE cert_code = ?
    ");

    $chk->execute([$cert_code]);

    $exists = (bool) $chk->fetchColumn();

} while ($exists);


/*
|--------------------------------------------------------------------------
| CERTIFICATE FILE
|--------------------------------------------------------------------------
*/

$filename = sprintf(
    'cert_%s_u%d_c%d.pdf',
    $cert_code,
    $user['id'],
    $course['id']
);

$filepath = $uploadDir . '/' . $filename;

$public_url = '/admin/uploads/certificates/' . $filename;


/*
|--------------------------------------------------------------------------
| DATE
|--------------------------------------------------------------------------
*/

$issueDate = date('F j, Y');


/*
|--------------------------------------------------------------------------
| CERTIFICATE BACKGROUND
|--------------------------------------------------------------------------
*/

$bgPath = realpath(
    __DIR__ . '/img/certificate_bg.png'
);

if ($bgPath === false) {

    ob_end_clean();

    die("Background image not found.");
}

$bg = 'file://' . $bgPath;


/*
|--------------------------------------------------------------------------
| ESCAPE DATABASE VALUES FOR HTML
|--------------------------------------------------------------------------
*/

$studentName = htmlspecialchars(
    $user['name'] ?? '',
    ENT_QUOTES,
    'UTF-8'
);

$studentId = htmlspecialchars(
    $user['student_id'] ?? '',
    ENT_QUOTES,
    'UTF-8'
);

$courseTitle = htmlspecialchars(
    $course['title'] ?? '',
    ENT_QUOTES,
    'UTF-8'
);

$certCodeHtml = htmlspecialchars(
    $cert_code,
    ENT_QUOTES,
    'UTF-8'
);


/*
|--------------------------------------------------------------------------
| CERTIFICATE HTML
|--------------------------------------------------------------------------
*/

$html = <<<HTML
<!doctype html>

<html>

<head>

<meta charset="utf-8">

<style>

body {
    margin: 0;
    padding: 0;
    font-family: DejaVu Sans, sans-serif;
    text-align: center;
    color: #102A43;
}


/* ---------------------------------------------------------
   GREAT VIBES — STUDENT NAME
--------------------------------------------------------- */

.name {
    font-family: greatvibes;
    font-size: 46px;
    font-weight: normal;
    margin: 0;
    letter-spacing: 0.3px;
    white-space: nowrap;
}


/* ---------------------------------------------------------
   OTHER TEXT
--------------------------------------------------------- */

h1 {
    font-size: 40px;
    margin: 4px 0;
}

h2 {
    font-size: 20px;
    margin: 5px 0;
}

.footer {
    margin-top: 10px;
    font-size: 15px;
}

.code {
    margin-top: 10px;
    padding: 6px 15px;
    color: #FFFFFF;
}

body,
h1,
h2,
.name,
.footer {
    color: #102A43;
}

</style>

</head>


<body>


<!-- =====================================================
     CERTIFICATE BACKGROUND
===================================================== -->

<img
    src="$bg"
    style="
        position: fixed;
        top: 0;
        left: 0;
        width: 297mm;
        height: 210mm;
        z-index: -1;
    "
>


<!-- =====================================================
     STUDENT NAME
===================================================== -->

<div style="
    position: fixed;
    top: 96mm;
    left: 0;
    width: 100%;
    text-align: center;
">

    <div class="name">
        {$studentName}
    </div>

</div>


<!-- =====================================================
     STUDENT ID
===================================================== -->

<div style="
    position: fixed;
    top: 92mm;
    left: 60px;
    width: 100%;
    text-align: left;
">

    <div class="code">
        <strong>{$studentId}</strong>
    </div>

</div>


<!-- =====================================================
     COURSE TITLE
===================================================== -->

<div style="
    position: fixed;
    top: 130mm;
    left: 0;
    width: 100%;
    text-align: center;
">

    <h2>
        "{$courseTitle}"
    </h2>

</div>


<!-- =====================================================
     ISSUE DATE
===================================================== -->

<div style="
    position: fixed;
    top: 140mm;
    left: 0;
    width: 100%;
    text-align: center;
">

    <div class="footer">
        {$issueDate}
    </div>

</div>


<!-- =====================================================
     CERTIFICATE CODE
===================================================== -->

<div style="
    position: fixed;
    top: 110mm;
    left: 60px;
    width: 100%;
    text-align: left;
">

    <div class="code">
        <strong>{$certCodeHtml}</strong>
    </div>

</div>


<!-- =====================================================
     PRESIDENT SIGNATURE
===================================================== -->

<div style="
    position: fixed;
    top: 168mm;
    left: 64mm;
    width: 80mm;
    text-align: center;
">

    <div class="footer">

        <strong>
            Dr Jude O Oruke
        </strong>

        <br>

        <span style="font-size:13px;">
            President
        </span>

    </div>

</div>


<!-- =====================================================
     ACADEMY DIRECTOR SIGNATURE
===================================================== -->

<div style="
    position: fixed;
    top: 168mm;
    right: 40mm;
    width: 80mm;
    text-align: center;
">

    <div class="footer">

        <strong>
            Dr Stephen Oduware
        </strong>

        <br>

        <span style="font-size:13px;">
            Academy Director
        </span>

    </div>

</div>


</body>

</html>
HTML;


/*
|--------------------------------------------------------------------------
| GENERATE PDF
|--------------------------------------------------------------------------
*/

try {

    /*
    |--------------------------------------------------------------------------
    | LOAD DEFAULT mPDF FONT CONFIGURATION
    |--------------------------------------------------------------------------
    */

    $defaultConfig =
        (new \Mpdf\Config\ConfigVariables())
        ->getDefaults();

    $fontDirs = $defaultConfig['fontDir'];


    $defaultFontConfig =
        (new \Mpdf\Config\FontVariables())
        ->getDefaults();

    $fontData = $defaultFontConfig['fontdata'];


    /*
    |--------------------------------------------------------------------------
    | ADD GREAT VIBES
    |--------------------------------------------------------------------------
    */

    $fontData['greatvibes'] = [
        'R' => 'GreatVibes-Regular.ttf',
    ];


    /*
    |--------------------------------------------------------------------------
    | CREATE mPDF
    |--------------------------------------------------------------------------
    */

    $mpdf = new \Mpdf\Mpdf([

        'tempDir' => __DIR__ . '/tmp',

        'format' => 'A4-L',

        'margin_left' => 0,
        'margin_right' => 0,
        'margin_top' => 0,
        'margin_bottom' => 0,

        /*
        |--------------------------------------------------------------------------
        | FONT DIRECTORY
        |--------------------------------------------------------------------------
        */

        'fontDir' => array_merge(
            $fontDirs,
            [
                __DIR__ . '/fonts'
            ]
        ),

        /*
        |--------------------------------------------------------------------------
        | FONT DATA
        |--------------------------------------------------------------------------
        */

        'fontdata' => $fontData,

        /*
        |--------------------------------------------------------------------------
        | DEFAULT FONT
        |--------------------------------------------------------------------------
        */

        'default_font' => 'dejavusans',

    ]);


    /*
    |--------------------------------------------------------------------------
    | ENABLE IMAGE ERROR REPORTING
    |--------------------------------------------------------------------------
    */

    $mpdf->showImageErrors = true;


    /*
    |--------------------------------------------------------------------------
    | WRITE CERTIFICATE
    |--------------------------------------------------------------------------
    */

    $mpdf->WriteHTML($html);


    /*
    |--------------------------------------------------------------------------
    | SAVE PDF
    |--------------------------------------------------------------------------
    */

    $mpdf->Output(
        $filepath,
        \Mpdf\Output\Destination::FILE
    );


} catch (\Mpdf\MpdfException $e) {

    error_log(
        "mPDF error: " . $e->getMessage()
    );

    die(
        "Failed to generate certificate PDF: " .
        $e->getMessage()
    );
}


/*
|--------------------------------------------------------------------------
| INSERT VERIFICATION RECORD
|--------------------------------------------------------------------------
*/

$verify = $pdo->prepare("
    INSERT INTO certificate_verifications
    (
        cert_code,
        user_id,
        course_id,
        issued_at
    )
    VALUES (?, ?, ?, NOW())
");

$verify->execute([
    $cert_code,
    $user['id'],
    $course['id']
]);


/*
|--------------------------------------------------------------------------
| UPDATE CERTIFICATE REQUEST
|--------------------------------------------------------------------------
*/

$update = $pdo->prepare("
    UPDATE certificate_requests
    SET
        status = 'approved',
        admin_id = ?,
        certificate_url = ?,
        approved_at = NOW()
    WHERE id = ?
");

$update->execute([
    $_SESSION['user_id'],
    $public_url,
    $id
]);


/*
|--------------------------------------------------------------------------
| CREATE / UPDATE COURSE COMPLETION
|--------------------------------------------------------------------------
*/

$cc = $pdo->prepare("
    INSERT INTO course_completions
    (
        user_id,
        course_id,
        completed_at,
        certificate_path
    )
    VALUES (?, ?, NOW(), ?)

    ON DUPLICATE KEY UPDATE
        certificate_path = VALUES(certificate_path),
        completed_at = VALUES(completed_at)
");

$cc->execute([
    $user['id'],
    $course['id'],
    $public_url
]);


/*
|--------------------------------------------------------------------------
| DONE
|--------------------------------------------------------------------------
*/

header("Location: certificates.php");
exit;