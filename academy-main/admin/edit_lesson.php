<?php
// edit_lesson.php

session_start();

require_once __DIR__ . '/inc/db.php';

$allowed = ['instructor', 'admin', 'ceo'];

if (
    empty($_SESSION['user_id']) ||
    empty($_SESSION['role']) ||
    !in_array($_SESSION['role'], $allowed, true)
) {
    header("Location: dashboard.php");
    exit;
}

$lesson_id = (int)($_GET['id'] ?? 0);

if ($lesson_id <= 0) {
    die("Invalid lesson ID.");
}

/*
|--------------------------------------------------------------------------
| Load Lesson
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("SELECT * FROM lessons WHERE id = ? LIMIT 1");
$stmt->execute([$lesson_id]);

$lesson = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$lesson) {
    die("Lesson not found.");
}

/*
|--------------------------------------------------------------------------
| Load Attachments
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *
    FROM lesson_attachments
    WHERE lesson_id = ?
    ORDER BY id DESC
");
$stmt->execute([$lesson_id]);

$attachments = $stmt->fetchAll(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| Load Tests
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *
    FROM lesson_tests
    WHERE lesson_id = ?
    ORDER BY id ASC
");
$stmt->execute([$lesson_id]);

$tests = $stmt->fetchAll(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| Validation Limits
|--------------------------------------------------------------------------
*/

$errors = [];
$success = '';

$maxContentChars     = 10000000;
$maxDescriptionChars = 4000;
$maxUploadBytes      = 10 * 1024 * 1024;

/*
|--------------------------------------------------------------------------
| Save Lesson
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $content     = trim($_POST['content'] ?? '');

    $lesson_type = $_POST['lesson_type'] ?? 'mixed';

    if (!in_array($lesson_type, ['text', 'video', 'mixed'], true)) {
        $lesson_type = 'mixed';
    }

    $video_url = trim($_POST['video_url'] ?? '');

    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

    if ($title === '') {
        $errors[] = "Lesson title is required.";
    }

    if (mb_strlen($description) > $maxDescriptionChars) {
        $errors[] = "Lesson description is too long.";
    }

    if (mb_strlen($content) > $maxContentChars) {
        $errors[] = "Lesson content is too large.";
    }

    /*
    |--------------------------------------------------------------------------
    | Upload Video
    |--------------------------------------------------------------------------
    */

    if (!empty($_FILES['video_file']['name'])) {

        if ($_FILES['video_file']['size'] > $maxUploadBytes) {
            $errors[] = "Video exceeds maximum upload size.";
        } else {

            $mediaDir = __DIR__ . '/../assets/uploads/media/';

            if (!is_dir($mediaDir)) {
                mkdir($mediaDir, 0777, true);
            }

            $safeName = time() . '_' .
                preg_replace('/[^A-Za-z0-9._-]/', '', basename($_FILES['video_file']['name']));

            $destination = $mediaDir . $safeName;

            if (move_uploaded_file($_FILES['video_file']['tmp_name'], $destination)) {

                $video_url = '../assets/uploads/media/' . $safeName;

            } else {

                $errors[] = "Video upload failed.";

            }
        }
    }

$outline_id = !empty($_POST['outline_id']) && $_POST['outline_id'] !== 'new'
    ? (int)$_POST['outline_id']
    : null;

if ($_POST['outline_id'] === 'new') {

    $title = trim($_POST['new_module_title']);

    if ($title !== '') {

        $stmt = $pdo->prepare("
            SELECT COALESCE(MAX(order_no),0)+1
            FROM course_outline
            WHERE course_id = ?
        ");
        $stmt->execute([$lesson['course_id']]);

        $order = $stmt->fetchColumn();

        $stmt = $pdo->prepare("
            INSERT INTO course_outline
            (
                course_id,
                title,
                description,
                order_no,
                created_at
            )
            VALUES
            (
                ?,?,?,?,NOW()
            )
        ");

        $stmt->execute([
            $lesson['course_id'],
            $title,
            trim($_POST['new_module_description']),
            $order
        ]);

        $outline_id = $pdo->lastInsertId();
    }
}
    /*
    |--------------------------------------------------------------------------
    | Save Lesson
    |--------------------------------------------------------------------------
    */

    if (empty($errors)) {

        $slug = strtolower(
            trim(
                preg_replace('/[^A-Za-z0-9]+/', '-', $title),
                '-'
            )
        );

        $wordCount = str_word_count(strip_tags($content));

        $readingTime = max(1, ceil($wordCount / 180));

        $stmt = $pdo->prepare("
        UPDATE lessons
        SET
            outline_id = ?,
            title = ?,
            slug = ?,
            description = ?,
            content = ?,
            content_format = 'html',
            reading_time = ?,
            video_url = ?,
            lesson_type = ?,
            updated_at = NOW()
        WHERE id = ?
        ");

        $stmt->execute([
            $outline_id,
            $title,
            $slug,
            $description,
            $content,
            $readingTime,
            $video_url,
            $lesson_type,
            $lesson_id
        ]);

        /*
        |--------------------------------------------------------------------------
        | Upload Attachments
        |--------------------------------------------------------------------------
        */

        if (!empty($_FILES['attachments']['name'][0])) {

            $attachmentDir = __DIR__ . '/../assets/uploads/attachments/';

            if (!is_dir($attachmentDir)) {
                mkdir($attachmentDir, 0777, true);
            }

            foreach ($_FILES['attachments']['name'] as $i => $filename) {

                if (empty($filename)) {
                    continue;
                }

                $safeName = time() . '_' .
                    preg_replace('/[^A-Za-z0-9._-]/', '', basename($filename));

                $destination = $attachmentDir . $safeName;

                if (move_uploaded_file($_FILES['attachments']['tmp_name'][$i], $destination)) {

                    $stmt = $pdo->prepare("
                        INSERT INTO lesson_attachments
                        (
                            lesson_id,
                            file_name,
                            file_path,
                            file_type
                        )
                        VALUES (?, ?, ?, ?)
                    ");

                    $stmt->execute([
                        $lesson_id,
                        $safeName,
                        '../assets/uploads/attachments/' . $safeName,
                        pathinfo($safeName, PATHINFO_EXTENSION)
                    ]);
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Save Tests
        |--------------------------------------------------------------------------
        */

        if (!empty($_POST['tests']) && is_array($_POST['tests'])) {

            foreach ($_POST['tests'] as $test) {

                $question = trim($test['question'] ?? '');

                if ($question === '') {
                    continue;
                }

                $answers = json_encode([
                    $test['a'] ?? '',
                    $test['b'] ?? '',
                    $test['c'] ?? '',
                    $test['d'] ?? ''
                ]);

                $correct = (int)($test['correct_index'] ?? 0);

                if (!empty($test['id'])) {

                    $stmt = $pdo->prepare("
                        UPDATE lesson_tests
                        SET
                            question = ?,
                            answers = ?,
                            correct_index = ?,
                            updated_at = NOW()
                        WHERE id = ?
                        AND lesson_id = ?
                    ");

                    $stmt->execute([
                        $question,
                        $answers,
                        $correct,
                        $test['id'],
                        $lesson_id
                    ]);

                } else {

                    $stmt = $pdo->prepare("
                        INSERT INTO lesson_tests
                        (
                            lesson_id,
                            question,
                            answers,
                            correct_index,
                            created_at
                        )
                        VALUES (?, ?, ?, ?, NOW())
                    ");

                    $stmt->execute([
                        $lesson_id,
                        $question,
                        $answers,
                        $correct
                    ]);
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Reload Updated Data
        |--------------------------------------------------------------------------
        */

        $stmt = $pdo->prepare("SELECT * FROM lessons WHERE id=?");
        $stmt->execute([$lesson_id]);
        $lesson = $stmt->fetch(PDO::FETCH_ASSOC);

        $success = "Lesson updated successfully.";
    }
}

$pageTitle = 'Edit Lesson';

include __DIR__ . '/inc/header.php';
include __DIR__ . '/inc/sidebar.php';
include __DIR__ . '/inc/navbar.php';
?>
<main class="container my-4">
<h1>Edit Lesson</h1>

<?php if($errors): ?>
<div class="alert alert-danger">
    <ul><?php foreach($errors as $e) echo "<li>".htmlspecialchars($e)."</li>"; ?></ul>
</div>
<?php endif; ?>

<?php if($success): ?>
<div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<form id="lessonForm" method="POST" enctype="multipart/form-data">
    <div class="mb-3">
        <label>Lesson Title</label>
        <input name="title" id="lessonTitle" class="form-control" value="<?= htmlspecialchars($lesson['title']) ?>" required>
        <div class="form-text">Drafts autosave locally while you edit.</div>
    </div>

<?php
// Fetch modules for this course
$moduleStmt = $pdo->prepare("
    SELECT *
    FROM course_outline
    WHERE course_id = ?
    ORDER BY order_no ASC
");
$moduleStmt->execute([$lesson['course_id']]);
$modules = $moduleStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="row g-3 mb-3">

    <div class="col-md-6">
        <label class="form-label">Module</label>

        <select name="outline_id" id="outlineSelect" class="form-select">
            <option value="">-- No Module --</option>

            <?php foreach ($modules as $module): ?>

                <option
                    value="<?= $module['id'] ?>"
                    <?= ($lesson['outline_id'] == $module['id']) ? 'selected' : '' ?>>

                    <?= htmlspecialchars($module['title']) ?>

                </option>

            <?php endforeach; ?>

            <option value="new">
                + Create New Module
            </option>

        </select>
    </div>

</div>

<div
    id="newModuleBox"
    class="card mt-3"
    style="display:none;">

    <div class="card-header">
        Create New Module
    </div>

    <div class="card-body">

        <div class="mb-3">
            <label class="form-label">Module Title</label>

            <input
                type="text"
                name="new_module_title"
                class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Module Description</label>

            <textarea
                name="new_module_description"
                rows="3"
                class="form-control"></textarea>
        </div>

    </div>

</div>

    <div class="mb-3">
        <label>Description</label>
        <div class="d-flex flex-wrap gap-2 mb-2">

        </div>
        <div id="descriptionEditor" style="min-height:100px; background:#fff; border:1px solid #ddd; border-radius:6px;"></div>
        <textarea name="description" id="description" style="display:none;"></textarea>
    </div>

    <div class="mb-3">
        <label>Content</label>
        <div class="d-flex flex-wrap gap-2 mb-2">

        </div>
        <div id="contentEditor" style="min-height:180px; background:#fff; border:1px solid #ddd; border-radius:6px;"></div>
        <textarea name="content" id="content" style="display:none;"></textarea>
        <div class="form-text">Long-form lessons are supported and will display with a cleaner reading experience.</div>
    </div>

    <div class="mb-3">
        <label>Lesson Type</label>
        <select name="lesson_type" class="form-select">
            <option value="mixed" <?= $lesson['lesson_type']=='mixed'?'selected':'' ?>>Mixed</option>
            <option value="text" <?= $lesson['lesson_type']=='text'?'selected':'' ?>>Text</option>
            <option value="video" <?= $lesson['lesson_type']=='video'?'selected':'' ?>>Video</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Video URL</label>
        <input type="url" name="video_url" class="form-control" value="<?= htmlspecialchars($lesson['video_url']) ?>">
    </div>

    <div class="mb-3">
        <label>Upload Video</label>
        <input type="file" name="video_file" class="form-control" accept="video/*">
    </div>

    <div class="mb-3">
        <label>Attachments</label>
        <input type="file" name="attachments[]" class="form-control" multiple>
        <?php if($attachments): ?>
        <ul>
            <?php foreach($attachments as $att): ?>
                <li><a href="<?= htmlspecialchars($att['file_path']) ?>" target="_blank"><?= htmlspecialchars($att['file_name'] ?: basename($att['file_path'])) ?></a></li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>
    </div>

    <h4>Tests</h4>
    <div id="testsContainer">
        <?php foreach($tests as $idx => $t): 
            $answers = json_decode($t['answers'], true); ?>
            <div class="test-item mb-2 p-2 border" data-idx="<?= $idx ?>">
                <label>Question</label>
                <input type="text" name="tests[<?= $idx ?>][question]" class="form-control mb-1" value="<?= htmlspecialchars($t['question']) ?>" required>
                <?php foreach(['a','b','c','d'] as $i): ?>
                    <label>Answer <?= strtoupper($i) ?></label>
                    <input type="text" name="tests[<?= $idx ?>][<?= $i ?>]" class="form-control mb-1" value="<?= htmlspecialchars($answers[array_search($i,['a','b','c','d'])] ?? '') ?>" required>
                <?php endforeach; ?>
                <label>Correct Answer</label>
                <select name="tests[<?= $idx ?>][correct_index]" class="form-select mb-1">
                    <?php for($i=0;$i<4;$i++): ?>
                        <option value="<?= $i ?>" <?= $t['correct_index']==$i?'selected':'' ?>><?= ['A','B','C','D'][$i] ?></option>
                    <?php endfor; ?>
                </select>
                <input type="hidden" name="tests[<?= $idx ?>][id]" value="<?= $t['id'] ?>">
                <button type="button" class="btn btn-sm btn-danger mt-1" onclick="this.closest('.test-item').remove()">Remove Test</button>
            </div>
        <?php endforeach; ?>
    </div>
    <button type="button" class="btn btn-sm btn-secondary mb-3" onclick="addTest()">+ Add Test</button>

    <div>
        <button type="submit" class="btn btn-primary">Update Lesson</button>
    </div>
</form>
</main>

<!-- Quill JS -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>

<script>
const fullToolbar = [
    [{ font: [] }, { size: [] }],
    [{ header: [1,2,3,4,5,6,false] }],
    ['bold','italic','underline','strike'],
    [{ color: [] }, { background: [] }],
    [{ align: [] }],
    [{ list: 'ordered' }, { list: 'bullet' }],
    [{ indent: '-1' }, { indent: '+1' }],
    ['blockquote','code-block'],
    ['link','image'],
    ['clean']
];

const descriptionQuill = new Quill('#descriptionEditor', { theme: 'snow', modules:{ toolbar: fullToolbar } });
const contentQuill = new Quill('#contentEditor', { theme: 'snow', modules:{ toolbar: fullToolbar } });

descriptionQuill.root.innerHTML = <?php echo json_encode(htmlspecialchars_decode($lesson['description'] ?? '')); ?>;
contentQuill.root.innerHTML = <?php echo json_encode(htmlspecialchars_decode($lesson['content'] ?? '')); ?>;

function insertStructuredBlock(quill, type) {
    const range = quill.getSelection(true) || { index: quill.getLength(), length: 0 };
    if (type === 'table') {
        quill.insertEmbed(range.index, 'html', '<table class="table table-bordered mb-3"><tbody><tr><th>Header</th><th>Header</th></tr><tr><td>Cell</td><td>Cell</td></tr></tbody></table>');
    } else {
        quill.insertEmbed(range.index, 'html', '<div class="alert alert-info mb-3"><strong>Callout</strong><p>Use this section to highlight key points.</p></div>');
    }
    quill.setSelection(range.index + 1, 0);
}

document.querySelectorAll('[data-action="insert-table"]').forEach((btn) => {
    btn.addEventListener('click', () => {
        const quill = btn.dataset.editor === 'content' ? contentQuill : descriptionQuill;
        insertStructuredBlock(quill, 'table');
    });
});

document.querySelectorAll('[data-action="insert-callout"]').forEach((btn) => {
    btn.addEventListener('click', () => {
        const quill = btn.dataset.editor === 'content' ? contentQuill : descriptionQuill;
        insertStructuredBlock(quill, 'callout');
    });
});

document.getElementById('lessonForm').addEventListener('submit', () => {
    document.getElementById('description').value = descriptionQuill.root.innerHTML;
    document.getElementById('content').value = contentQuill.root.innerHTML;
    localStorage.removeItem('lessonEditDraft_<?= $lesson_id ?>');
});

const draftKey = 'lessonEditDraft_<?= $lesson_id ?>';
function saveDraft() {
    const payload = {
        title: document.getElementById('lessonTitle').value,
        seo_title: document.querySelector('input[name="seo_title"]').value,
        meta_description: document.querySelector('input[name="meta_description"]').value,
        description: descriptionQuill.root.innerHTML,
        content: contentQuill.root.innerHTML,
        lesson_type: document.querySelector('select[name="lesson_type"]').value,
        video_url: document.querySelector('input[name="video_url"]').value
    };
    localStorage.setItem(draftKey, JSON.stringify(payload));
}

function restoreDraft() {
    try {
        const saved = localStorage.getItem(draftKey);
        if (!saved) return;
        const payload = JSON.parse(saved);
        if (payload.title) document.getElementById('lessonTitle').value = payload.title;
        if (payload.seo_title) document.querySelector('input[name="seo_title"]').value = payload.seo_title;
        if (payload.meta_description) document.querySelector('input[name="meta_description"]').value = payload.meta_description;
        if (payload.description) descriptionQuill.root.innerHTML = payload.description;
        if (payload.content) contentQuill.root.innerHTML = payload.content;
        if (payload.lesson_type) document.querySelector('select[name="lesson_type"]').value = payload.lesson_type;
        if (payload.video_url) document.querySelector('input[name="video_url"]').value = payload.video_url;
    } catch (e) {}
}

['input','change'].forEach((evt) => {
    document.getElementById('lessonForm').addEventListener(evt, saveDraft);
});
document.addEventListener('DOMContentLoaded', restoreDraft);

document.getElementById('outlineSelect').addEventListener('change', function () {

    document.getElementById('newModuleBox').style.display =
        this.value === 'new'
            ? 'block'
            : 'none';

});

// Test management
let testIndex = <?= count($tests) ?>;
function addTest() {
    const container = document.getElementById('testsContainer');
    const html = `
    <div class="test-item mb-2 p-2 border" data-idx="${testIndex}">
        <label>Question</label>
        <input type="text" name="tests[${testIndex}][question]" class="form-control mb-1" required>
        ${['A','B','C','D'].map((l,i) => `
            <label>Answer ${l}</label>
            <input type="text" name="tests[${testIndex}][${['a','b','c','d'][i]}]" class="form-control mb-1" required>
        `).join('')}
        <label>Correct Answer</label>
        <select name="tests[${testIndex}][correct_index]" class="form-select mb-1">
            <option value="0">A</option>
            <option value="1">B</option>
            <option value="2">C</option>
            <option value="3">D</option>
        </select>
        <button type="button" class="btn btn-sm btn-danger mt-1" onclick="this.closest('.test-item').remove()">Remove Test</button>
    </div>`;
    container.insertAdjacentHTML('beforeend', html);
    testIndex++;
}
</script>

<?php include __DIR__ . '/inc/script.php'; ?>
