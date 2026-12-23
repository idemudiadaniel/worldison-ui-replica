# 14 - Enrollment and Watch Course

## Stage status

Completed: enrollment foundation, My Learning, protected course player and lesson progress.

Paid course enrollment is intentionally not implemented. The free enrollment endpoint rejects paid courses. A future verified-payment workflow must create or reactivate the same `enrollments` record.

## Legacy audit findings

Verified legacy tables and behavior:

- `enrollments` has a unique `(user_id, course_id)` key and `active/cancelled` status.
- Free enrollment is implemented in `academy-main/admin/enroll.php` and `academy-main/api/enroll.php`.
- Paid lesson access checks for an active enrollment.
- `lesson_progress` has a unique `(user_id, lesson_id)` key.
- Legacy progress completion uses `completed` and `completed_at`.
- Legacy course/player logic selects published lessons, calculates adjacent lessons and counts completed rows.
- Legacy course progress uses all lessons in several pages, while the player/certificate code can mix published and all-course counts.

## Intentional differences

- Laravel canonicalizes eligible progress to published lessons only.
- Laravel adds `last_lesson_id` and `last_accessed_at` to `enrollments` for explicit resume behavior.
- Cancelled enrollments are reactivated for a free-course request rather than creating duplicate rows.
- The Laravel player rejects draft lessons even for an enrolled course owner.
- Payment verification, paid transaction records and paid-course checkout are not implemented.
- The legacy `lesson_progress.course_id` is retained for direct course progress queries.

## Migrations and models

- `2026_12_23_220731_create_enrollments_table.php`
- `2026_12_23_220731_create_lesson_progress_table.php`
- `App\Models\Enrollment`
- `App\Models\LessonProgress`

Indexes preserve the legacy duplicate-protection rules and add course/status and course progress indexes.

## Backend services

- `App\Services\EnrollmentService`
- `App\Services\ProgressService`
- `App\Services\LearningService`

Thin controllers expose enrollment and learning operations without embedding progress SQL or access logic.

## API endpoints

- `POST /api/v1/enrollments`
- `GET /api/v1/me/enrollments`
- `GET /api/v1/learning/courses/{course}`
- `GET /api/v1/learning/lessons/{lesson}`
- `POST /api/v1/learning/lessons/{lesson}/complete`

## React integration

Live:

- Student dashboard enrolled-course statistics.
- My courses enrolled-course list and progress.
- Course resume information.
- Watch Course course selector.
- Published curriculum sidebar.
- YouTube, uploaded video and text lesson rendering.
- Previous/next lesson navigation.
- Mark-complete mutation.
- Loading, error and empty states.
- Lesson attachment links.

Mock-backed:

- Assessment and assessment result tabs.
- Certificates and certificate requests.
- Payment history and checkout UI.
- Instructor earnings and remaining instructor curriculum extensions.
- Student upcoming/announcement seed data.

## Tests

Backend:

- 24 total tests passed.
- 103 assertions passed.
- Phase 3: 7 tests passed, 29 assertions.

Covered:

- Free course enrollment.
- Duplicate enrollment.
- Draft/paid enrollment rejection.
- Instructor-as-student enrollment.
- Unenrolled course/lesson restrictions.
- Duplicate completion protection.
- Published-lesson progress calculation.
- Draft lesson restriction.
- Cancelled enrollment reactivation.
- Resume lesson fields.

Frontend:

- 3 test files passed.
- 4 tests passed.
- Production build passed.
- No diagnostics in touched React or service files.

## Next implementation stage

Implement payment and enrollment verification: Paystack credentials through environment variables, payment records, server-side verification, signed webhooks, duplicate callback protection and verified paid-course enrollment. After that, add Watch Course to display paid access only after the enrollment is created by verified payment.
