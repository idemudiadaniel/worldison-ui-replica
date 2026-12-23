# 04 - Database Audit

## Schema sources

The only complete DDL artifact found is `academy-main/inc/lms.sql`. `academy-main/migrations/001_lesson_text_support.php` is an imperative deployment patch adding columns and indexes. No migration ledger, live dump or Eloquent migrations were found.

## Table inventory

### `users`

- Purpose: learners, instructors, administrators and CEO accounts
- Columns: `id INT PK AUTO_INCREMENT`; `name VARCHAR(100)`; `email VARCHAR(191) UNIQUE`; `password VARCHAR(255)`; `role ENUM('ceo','admin','instructor','student')`; `status ENUM('pending','approved','rejected')`; `profile_picture VARCHAR(255)`; `bio TEXT`; `created_at`; `updated_at`
- Relationships: instructor courses, enrollments, progress, transactions, earnings, certificates and certificate requests
- Missing in SQL: staff role, soft-delete flag, email verification, last login, password reset fields, account lockout and audit metadata

### `categories`

- Purpose: course taxonomy
- Columns: `id`, `name UNIQUE`, `created_at`
- Relationship: one category has many courses

### `courses`

- Purpose: catalogue and LMS course records
- Columns: `id`; `instructor_id FK users`; `category_id nullable FK categories`; `title`; `slug UNIQUE`; `description LONGTEXT`; `type ENUM('free','paid')`; `price DECIMAL(10,2)`; `price_status ENUM('pending','approved')`; `thumbnail`; `status ENUM('draft','published','archived')`; timestamps; `order_no`
- Relationships: instructor, category, outlines, lessons, enrollments, payments, earnings and completions
- Indexes: primary; unique slug; foreign keys
- Missing: published-at, expiry, difficulty, language, access policy and content-version fields

### `enrollments`

- Purpose: user access to courses
- Columns: `id`; `user_id`; `course_id`; `enrolled_at`; `status ENUM('active','cancelled')`
- Keys: primary; unique `(user_id, course_id)`; foreign keys with cascade

### `transactions`

- Purpose: gateway or local transaction totals
- Columns: `id`; `user_id`; `amount`; `reference UNIQUE in application? no database unique constraint in DDL`; `status`; `created_at`
- Missing: currency, gateway, course, transaction ID, paid-at and idempotency constraints

### `instructor_earnings`

- Purpose: instructor/platform revenue split
- Columns: `id`; `instructor_id`; `course_id`; `transaction_id`; `student_id`; `amount`; `platform_share`; `instructor_share`; `status`; `created_at`; `paid_at`
- Relationships: users, course and transaction
- Missing: payout ID, currency, refund state and unique transaction/course/student constraint

### `course_outline`

- Purpose: course modules/sections
- Columns: `id`; `course_id`; `title`; `description`; `order_no`; `created_at`
- Relationship: many lessons optional reference

### `lessons`

- Purpose: learning units
- Columns: `id`; `course_id`; `outline_id nullable`; `title`; `slug UNIQUE`; SEO fields; `content LONGTEXT`; `content_format`; `reading_time`; `video_url`; `description`; `duration`; `lesson_type`; `order_no`; `status`; timestamps
- Relationships: course and outline
- Indexes: migration adds `(course_id, status, order_no, id)`
- Missing: media object key, draft/published time, prerequisites and content version

### `lesson_progress`

- Purpose: per-lesson completion
- Columns: `id`; `user_id`; `course_id`; `lesson_id`; `completed`; `completed_at`
- Keys: unique `(user_id, lesson_id)`
- Indexes: migration adds `(user_id, lesson_id)` and `(course_id, user_id, completed)`
- Relationships: cascade users/courses/lessons

### `lesson_tests`

- Purpose: multiple-choice lesson questions
- Columns: `id`; `lesson_id`; `question TEXT`; `answers TEXT`; `correct_index TINYINT`; `created_at`
- Relationship: lesson
- Missing: question type, points, explanation, position and assessment entity

### `lesson_attachments`

- Purpose: lesson resource files
- Columns: `id`; `lesson_id`; `file_name`; `file_path`; `file_type`; `created_at`
- Relationship: lesson cascade

### `certificates`

- Purpose: certificate issuance records
- Columns: `id`; `user_id`; `course_id`; `status`; `admin_id`; `issued_at`; `created_at`; `certificate_url`
- Relationships: student, course and approving admin
- Missing: unique certificate code, template version, revoke status and expiry

### `lesson_test_results`

- Purpose: latest or only lesson test submission
- Columns: `id`; `user_id`; `lesson_id`; `test_data JSON`; `score`; `submitted_at`
- Key: unique `(user_id, lesson_id)`
- Missing foreign keys; missing assessment attempt history and pass threshold

### `certificate_requests`

- Purpose: student certificate request queue
- Columns: `id`; `user_id`; `course_id`; `admin_id`; `status`; `certificate_url`; `reason`; timestamps
- Relationships: users/courses cascade

### `certificate_verifications`

- Purpose: public certificate verification lookup
- Columns: `id`; `cert_code UNIQUE`; `user_id`; `course_id`; `issued_at`
- Relationships: users/courses

### `course_completions`

- Purpose: course-completion aggregate
- Columns: `id`; `user_id`; `course_id`; `completed_at`; `certificate_path`
- Relationships: users/courses
- Missing unique `(user_id, course_id)` and status/revoke fields

### `payments`

- Purpose: course purchase/payment record
- Columns: `id`; `user_id`; `course_id`; `amount`; `reference`; `method ENUM('paystack','manual')`; `status`; `proof`; `created_at`
- Relationships: users/courses
- Missing in DDL: payment gateway transaction ID, gateway response, paid-at and currency

## Runtime/schema drift

Code in `academy-main/inc/payment/payment_fulfillment.php` and `payment_failure.php` updates `payments.transaction_id`, `payments.gateway_response` and `payments.paid_at`. `academy-main/admin/payment-details.php` reads them. These columns are absent from `inc/lms.sql`. This must be reconciled before migration.

The live database may contain other drift not observable from source. Missing information is explicitly:

- live `SHOW CREATE TABLE` dumps
- actual indexes
- stored procedures/triggers/views
- migration history
- row counts/table sizes
- foreign-key constraints absent from SQL
- environment/database ownership

## Relational model

```mermaid
erDiagram
  USERS ||--o{ COURSES : instructs
  USERS ||--o{ ENROLLMENTS : enrolls
  COURSES ||--o{ ENROLLMENTS : has
  COURSES ||--o{ COURSE_OUTLINE : contains
  COURSES ||--o{ LESSONS : contains
  COURSE_OUTLINE o{--o{ LESSONS : groups
  USERS ||--o{ LESSON_PROGRESS : tracks
  LESSONS ||--o{ LESSON_PROGRESS : has
  LESSONS ||--o{ LESSON_TESTS : contains
  USERS ||--o{ LESSON_TEST_RESULTS : submits
  USERS ||--o{ PAYMENTS : makes
  COURSES ||--o{ PAYMENTS : purchased
  USERS ||--o{ CERTIFICATES : receives
  COURSES ||--o{ CERTIFICATES : issues
  USERS ||--o{ INSTRUCTOR_EARNINGS : earns
  COURSES ||--o{ INSTRUCTOR_EARNINGS : generates
```
