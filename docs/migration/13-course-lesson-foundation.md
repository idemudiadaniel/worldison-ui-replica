# 13 - Course and Lesson Foundation

## Stage status

Completed: database alignment and course/lesson management foundation (Phases A-D for core catalogue and content).

Not implemented in this stage:

- Enrollments and My Learning.
- Lesson player and progress.
- Paystack checkout/webhooks.
- Assessments and certificates.
- Instructor earnings.

## Legacy schema audit findings

Verified legacy names and relationships:

- `categories`
- `courses`
- `course_outline`
- `lessons`
- `lesson_attachments`
- `course_outline.course_id -> courses.id`
- `lessons.course_id -> courses.id`
- `lessons.outline_id -> course_outline.id`
- `courses.instructor_id -> users.id`
- `courses.category_id -> categories.id`

Confirmed PHP behavior:

- Instructor creation assigns the authenticated instructor and sets paid course prices to pending approval.
- Admin/CEO users can assign any instructor and manage all courses.
- Instructor updates/deletes are ownership constrained.
- Course deletion in legacy PHP is not clearly standardized; Laravel archives courses instead of physically deleting them.
- Legacy media uses `../assets/uploads/thumbnails`, `../assets/uploads/media` and `../assets/uploads/attachments` relative paths.
- Lessons support text, video, mixed, external URLs and uploaded videos.
- Supporting documents are stored as lesson attachments.
- Published/draft lesson status and `order_no` are the legacy ordering contract.
- Legacy `save_lesson_order.php` refers to `lesson_order`, but `lms.sql` and lesson repository use `order_no`.

## Intentional Laravel differences

- Laravel uses unsigned bigint IDs instead of legacy signed integer IDs.
- Laravel uses migration-created `timestamps`, while legacy SQL has `created_at/updated_at` defaults.
- `course_outline` remains singular legacy table name rather than introducing a duplicate `sections` table.
- Course deletion archives the course instead of deleting it.
- Media uses Laravel's `public` disk abstraction; legacy relative paths are not copied into Laravel database fields.
- Laravel includes `seo_title`, `meta_description`, `content_format`, `reading_time`, and lesson text fields in the aligned lesson schema.
- `lesson_order` is intentionally not used; ordering is canonicalized to `lessons.order_no` and `course_outline.order_no`.
- `users.status` and `users.is_active` remain separate: `status` preserves pending/approved/rejected workflow, while `is_active` represents deactivation.

## Database migrations

- `2026_12_22_231100_create_academy_catalogue_tables.php`
- `2026_12_22_231101_add_legacy_profile_fields_to_users.php`

No migration was run against `academy-main`, the LMS database or another production database.

## Endpoints implemented

Public:

- `GET /api/v1/categories`
- `GET /api/v1/courses`
- `GET /api/v1/courses/{course}`

Authenticated course management:

- `POST /api/v1/courses`
- `PUT|PATCH /api/v1/courses/{course}`
- `DELETE /api/v1/courses/{course}`

Sections:

- `POST /api/v1/courses/{course}/outlines`
- `PUT /api/v1/courses/{course}/outlines/order`
- `PATCH /api/v1/outlines/{outline}`
- `DELETE /api/v1/outlines/{outline}`

Lessons:

- `POST /api/v1/courses/{course}/lessons`
- `PUT /api/v1/courses/{course}/lessons/order`
- `PATCH /api/v1/lessons/{lesson}`
- `DELETE /api/v1/lessons/{lesson}`
- `DELETE /api/v1/lessons/{lesson}/attachments/{attachment}`

Admin category management:

- `POST /api/v1/admin/categories`
- `PATCH /api/v1/admin/categories/{category}`
- `DELETE /api/v1/admin/categories/{category}`

## React integration

Live:

- Instructor course list and course editor.
- Admin course list and shared course editor.
- Admin category CRUD.
- Instructor curriculum builder.
- Course thumbnail and lesson video/document uploads.
- Draft/published lesson status and section/lesson ordering controls.

Still mock-backed:

- Student learning dashboard/player.
- Progress and resume learning.
- Enrollment management/admin UI.
- Payments and earnings.
- Assessments and certificates.
- Remaining admin reports and website Pages CMS.
- Staff portal.

## Validation

Backend:

- `17` tests passed.
- `74` assertions passed.

Frontend:

- 2 test files passed.
- 2 tests passed.
- Production build passed.
- No diagnostics in touched React files.

## Next implementation task

Implement Watch Course: legacy `enrollments` and `lesson_progress` migrations/models, free enrollment and enrollment-based access, with “My Learning,” course curriculum, video playback, resume and progress APIs. Instructors should be able to retain a student role and enroll using the same account. Payments and Paystack should follow after enrollment foundations are stable.
