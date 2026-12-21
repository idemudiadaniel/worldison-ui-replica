<div class="container-fluid pt-4 px-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-1">
                <i class="fas fa-edit text-primary me-2"></i>
                Edit Course
            </h3>

            <p class="text-muted mb-0">
                Update your course information, thumbnail and lessons.
            </p>
        </div>

        <div>

            <a href="my_courses.php" class="btn btn-light border me-2">
                <i class="fas fa-arrow-left"></i>
                Back
            </a>

            <a href="add_lesson.php?course_id=<?= $course_id ?>"
               class="btn btn-success">

                <i class="fas fa-plus"></i>

                Add Lesson

            </a>

        </div>

    </div>


<form
method="POST"
id="courseForm"
enctype="multipart/form-data">

<?= csrf_input(); ?>

<div class="row">

<div class="col-lg-8">

<div class="card border-0 shadow-sm mb-4">

<div class="card-header bg-white">

<h5 class="mb-0">

Course Information

</h5>

</div>

<div class="card-body">

<div class="mb-3">

<label class="form-label">

Course Title

</label>

<input
type="text"
name="title"
class="form-control"
value="<?= htmlspecialchars($course['title']) ?>"
required>

</div>


<div class="row">

<div class="col-md-6">

<label class="form-label">

Course Type

</label>

<select
name="type"
id="courseType"
class="form-select">

<option value="free"
<?= $course['type']=='free'?'selected':'' ?>>

Free

</option>

<option value="paid"
<?= $course['type']=='paid'?'selected':'' ?>>

Paid

</option>

</select>

</div>

<div
class="col-md-6"
id="priceField">

<label class="form-label">

Price

</label>

<div class="input-group">

<span class="input-group-text">

₦

</span>

<input
type="number"
step="0.01"
name="price"
class="form-control"
value="<?= number_format($course['price'],2,'.','') ?>">

</div>

<small class="text-muted">

Changing price requires approval.

</small>

</div>

</div>


<div class="mt-4">

<label class="form-label">

Course Description

</label>

<div
id="courseDescriptionEditor"
style="height:320px">

</div>

<textarea
id="courseDescription"
name="description"
hidden></textarea>

</div>

</div>

</div>


<div class="card border-0 shadow-sm">

<div class="card-header bg-white">

<h5 class="mb-0">

Lessons

</h5>

</div>

<div class="card-body">

<?php if(empty($lessons)): ?>

<div class="alert alert-info">

No lessons found.

</div>

<?php else: ?>

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead>

<tr>

<th>#</th>

<th>Lesson</th>

<th>Type</th>

<th>Status</th>

<th width="180">

Actions

</th>

</tr>

</thead>

<tbody>

<?php foreach($lessons as $lesson): ?>

<tr>

<td>

<?= (int)$lesson['order_no'] ?>

</td>

<td>

<strong>

<?= htmlspecialchars($lesson['title']) ?>

</strong>

</td>

<td>

<span class="badge bg-primary">

<?= ucfirst($lesson['lesson_type']) ?>

</span>

</td>

<td>


<?php if ($lesson['status'] === 'published'): ?>

    <span class="badge bg-success mb-2">Published</span><br>

    <a href="toggle_lesson_status.php?id=<?= $lesson['id'] ?>&status=draft"
       class="btn btn-warning btn-sm"
       onclick="return confirm('Move this lesson to draft?');">

        <i class="fas fa-eye-slash"></i>
        Draft

    </a>

<?php else: ?>

    <span class="badge bg-warning text-dark mb-2">Draft</span><br>

    <a href="toggle_lesson_status.php?id=<?= $lesson['id'] ?>&status=published"
       class="btn btn-success btn-sm"
       onclick="return confirm('Publish this lesson?');">

        <i class="fas fa-check"></i>
        Publish

    </a>

<?php endif; ?>
</td>

<td>

<a
href="edit_lesson.php?id=<?= $lesson['id'] ?>"
class="btn btn-sm btn-primary">

Edit

</a>

<a
href="delete_lesson.php?id=<?= $lesson['id'] ?>&course_id=<?= $course_id ?>"
onclick="return confirm('Delete lesson?')"
class="btn btn-sm btn-danger">

Delete

</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

<?php endif; ?>

</div>

</div>

</div>


<div class="col-lg-4">

<div class="card border-0 shadow-sm sticky-top">

<div class="card-header bg-white">

<h5>

Course Thumbnail

</h5>

</div>

<div class="card-body text-center">

<?php
$thumbnail = ImageService::thumbnail(
    $course['thumbnail'] ?? null
);
?>

<img
    id="thumbnailPreview"
    src="<?= htmlspecialchars(
        $thumbnail,
        ENT_QUOTES,
        'UTF-8'
    ) ?>"
    alt="Course Thumbnail"
    class="img-fluid rounded mb-3 border"
    style="width:100%;height:220px;object-fit:cover;"
>

<input
    type="file"
    name="thumbnail"
    id="thumbnailInput"
    accept="image/*"
    class="form-control"
>

<hr>

<div class="d-grid">

<button
class="btn btn-primary btn-lg"
type="submit">

<i class="fas fa-save me-2"></i>

Save Course

</button>

</div>

</div>

</div>

</div>

</div>

</form>

</div>

<?php include 'edit_course_script.php'; ?>