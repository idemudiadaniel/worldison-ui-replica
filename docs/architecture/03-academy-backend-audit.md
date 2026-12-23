# 03 - Existing Academy Backend Audit

## Architecture

Academy is a procedural PHP application with PDO/MySQL, direct HTTP handlers and selected repository/service classes. It has no Laravel framework or routing layer.

There are multiple architectural generations:

- legacy public/admin scripts
- newer repositories/services in `academy-main/app/`
- JSON API endpoints in `academy-main/api/`
- Paystack orchestration in `academy-main/inc/payment/`
- static PHP public pages and duplicated `academy-main/public/` pages

## Implemented functionality

### Users and authentication

- session login: `academy-main/inc/login_process.php`
- registration: `academy-main/inc/register_process.php`
- password hashing and verification: `password_hash()`/`password_verify()`
- password policy: `academy-main/inc/auth_functions.php::valid_password_policy()`
- session authorization: `academy-main/inc/auth.php`
- logout: `academy-main/logout.php` and `academy-main/admin/logout.php`
- roles in schema: `ceo`, `admin`, `instructor`, `student`
- status: `pending`, `approved`, `rejected`

Missing/stated gaps: staff role, token-based API authentication, password reset, email verification, MFA, session hardening/rotation policy, account lockout and audit trail.

### Student management

- registration and profile
- student dashboard
- course enrollment
- lesson progress
- test submission
- certificate access
- PDF certificate download

Primary files: `academy-main/admin/dashboard.php`, `academy-main/admin/profile.php`, `academy-main/admin/my_courses.php`, `academy-main/admin/courses-view.php`.

### Instructor management

- instructor registration is initially pending
- admin/CEO approval
- instructor-owned course views and editing
- instructor dashboard statistics and earnings
- lesson creation/editing
- tests and course outline management

Primary files: `academy-main/admin/approve_instructors.php`, `academy-main/admin/upload_course.php`, `academy-main/admin/edit_course.php`, `academy-main/admin/courses-view.php`, `academy-main/admin/add_lesson.php`, `academy-main/admin/edit_lesson.php`.

### Staff management

No staff role exists in `users.role` or registration. Staff is only a React portal URL redirect. Staff management should be classified missing, not partially implemented.

### Administrator/CEO management

- user approval, rejection, reactivation and deletion
- course moderation
- instructor price approval
- payment review
- payout review
- certificate requests/actions
- settings and profile
- add user

Primary files include `academy-main/admin/manage_users.php`, `academy-main/admin/manage_courses.php`, `academy-main/admin/approve_instructors.php`, `academy-main/admin/approve_price.php`, `academy-main/admin/payments.php`, `academy-main/admin/payouts.php`, `academy-main/admin/certificates.php`.

### Course management

Implemented:

- category
- instructor assignment
- free/paid type
- price and price approval
- thumbnail
- draft/published/archived status
- course outline and lesson ordering
- lesson draft/published status

Primary files: `academy-main/admin/upload_course.php`, `academy-main/admin/edit_course.php`, `academy-main/admin/manage_courses.php`, `academy-main/admin/draft_courses.php`, `academy-main/admin/save_lesson_order.php`, `academy-main/admin/toggle_lesson_status.php`.

### Lessons and modules

`course_outline` stores module headings. `lessons` support HTML/text, video URL, mixed type, duration, order and SEO fields. Published lessons are listed and watched in `academy-main/admin/watch_lesson.php`.

Lesson attachments are stored in `lesson_attachments`. The lesson table also has text support columns added by `academy-main/migrations/001_lesson_text_support.php`.

Missing: curriculum versioning, prerequisites, scheduled publishing, bulk import/export, media transcoding and resumable uploads.

### Assessments and examinations

`lesson_tests` stores a question, serialized answers and correct index. `lesson_test_results` stores submitted answers and score. `academy-main/admin/take_test.php` displays and submits lesson tests and marks the lesson completed.

Shortcomings:

- no separate assessment/attempt entity
- no attempt history because result is uniquely scoped to user/lesson
- no pass threshold or assessment configuration
- no question banks/randomization
- no time limit server-side
- no instructor review workflow for written/practical submissions
- no anti-cheating or per-question audit

### Enrollment

Enrollment supports active/cancelled status and a unique `(user_id, course_id)` constraint. Free enrollment is implemented through `/api/enroll.php`; paid fulfillment creates/reactivates enrollment after verified payment.

Primary files: `academy-main/api/enroll.php`, `academy-main/app/Services/EnrollmentService.php`, `academy-main/app/Repositories/EnrollmentRepository.php`.

### Payments

Implemented:

- Paystack initialization
- Paystack callback
- Paystack signed webhook
- manual proof upload
- local payment and transaction records
- payment verification
- transactional payment fulfillment and enrollment creation
- failure handling
- payout recording and payout status
- receipt email on successful processing

Primary files:

- `academy-main/payment/paystack_initialize.php`
- `academy-main/payment/paystack_callback.php`
- `academy-main/payment/paystack_webhook.php`
- `academy-main/payment/upload_proof.php`
- `academy-main/inc/payment/payment_service.php`
- `academy-main/inc/payment/payment_verifier.php`
- `academy-main/inc/payment/payment_fulfillment.php`
- `academy-main/inc/payment/payment_failure.php`

Schema drift is a critical issue: payment fulfillment updates columns not declared in `inc/lms.sql`.

### Certificates

Certificates can be generated, requested, approved/rejected and verified. QR codes and mPDF support are present. Files:

- `academy-main/admin/generate_certificate.php`
- `academy-main/admin/certificate_action.php`
- `academy-main/admin/cert_request.php`
- `academy-main/admin/certificates.php`
- `academy-main/admin/download_certificate.php`
- `academy-main/verify.php`
- `academy-main/admin/upload_course.php` for certificate-related flows

Missing: cryptographic signing, certificate template versioning, robust certificate uniqueness/revoke status and immutable verification event history.

### Progress

`lesson_progress` uses a unique user/lesson key and tracks completed and completion time. APIs mark lessons complete and calculate course percentages. The lesson test submission also marks completion directly.

Potential inconsistency: direct test submission bypasses `ProgressService` and uses an `UPDATE` that may not create a progress row if none exists.

### File uploads

User/profile images, course thumbnails, lesson attachments, payment proofs and certificates are implemented through direct filesystem storage. Upload MIME/extension checks exist in several handlers.

Object-storage abstraction is missing. Upload paths and public URLs are also embedded into database/HTML scripts.

### API layer

Verified JSON endpoints:

- `GET /api/courses.php`
- `GET /api/course.php`
- `GET /api/lesson.php`
- `GET /api/csrf.php`
- `POST /api/enroll.php`
- `POST /api/progress.php`

The API uses session authentication and same-origin CSRF, not a stateless API token. It has limited JSON error handling and no versioning or formal OpenAPI contract.

## Duplication and legacy risk

Duplicated public PHP and React pages coexist in `academy-main/` and `academy-main/public/`. Public HTML and static route snapshots under many directories are build/output-like duplicates. Database connection logic is duplicated between `inc/db.php` and `admin/inc/db.php`. The HTML and SQL administration scripts are tightly coupled.

## Retain, redesign or retire

- Retain: user/role model, course/outline/lesson model, enrollment, progress, Paystack and mPDF flows.
- Retain with redesign: payments and earnings, certificate generation, repository/service pattern and direct JSON API.
- Redesign: authentication, authorization, schema migrations, uploads and dashboard querying.
- Retire: duplicate public PHP marketing pages, hardcoded database credentials, direct admin SQL, legacy static HTML, session-only RBAC in React and mock portals.
