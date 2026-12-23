# 05 - Business Workflows

## Registration and login

Frontend:

- `/register` redirects to `academy-main/register.php`
- `/login` redirects to `academy-main/login.php`
- React `forgot-password` has no implemented reset handler

Backend:

- `academy-main/inc/register_process.php`
- `academy-main/inc/login_process.php`
- `academy-main/inc/csrf.php`
- `academy-main/inc/auth_functions.php`

Database:

- `users`

Student registration creates an approved student. Instructor registration creates a pending instructor and notifies admin/CEO users. Login verifies `password_hash`, checks approved status and creates a PHP session.

Gap: no staff role, email verification or password reset.

## Free-course enrollment

Frontend:

- course detail in `src/routes/academy/$slug/index.tsx`
- `src/lib/academy-api.ts::enrollInFreeCourse`

Backend:

- `/api/csrf.php`
- `/api/enroll.php`
- `EnrollmentService::enrollFree`
- `EnrollmentRepository::enroll`

Database:

- `courses`
- `enrollments`

The UI obtains a CSRF token, POSTs `{ course_id }`, verifies authentication and course type and inserts an active enrollment.

## Paid course purchase

Frontend:

- course CTA links to `/payment/checkout.php`

Backend:

- `academy-main/payment/checkout.php`
- `academy-main/payment/paystack_initialize.php`
- `academy-main/inc/payment/payment_service.php`

Database:

- `payments`
- `transactions`
- `enrollments`

The system creates a pending local payment, redirects to Paystack and later processes callback/webhook confirmation. Manual proof payment is another implemented path.

## Payment confirmation

Backend:

- callback: `academy-main/payment/paystack_callback.php`
- webhook: `academy-main/payment/paystack_webhook.php`
- verifier: `academy-main/inc/payment/payment_verifier.php`
- fulfillment: `academy-main/inc/payment/payment_fulfillment.php`
- failure: `academy-main/inc/payment/payment_failure.php`

The fulfillment layer locks the payment row, marks it successful, locks or creates the enrollment and commits both together. Webhook and callback must be idempotent.

Critical gap: SQL DDL does not define gateway transaction/payment columns referenced by fulfillment.

## Lesson access

Frontend:

- lesson link is `/admin/watch_lesson.php?id=<lesson>`
- React course detail only fetches lesson metadata

Backend:

- `academy-main/admin/watch_lesson.php`
- `academy-main/api/lesson.php`
- `LessonService::getLessonForUser`

Database:

- `lessons`
- `courses`
- `enrollments`
- `lesson_progress`
- `lesson_attachments`

Paid-course access requires active enrollment. Free-course access is allowed by lesson service logic.

## Progress tracking

Frontend:

- course detail receives `progress_percent`, `completed_lessons` and lesson completion flags
- `/api/progress.php` exists but no complete React player integration

Backend:

- `academy-main/api/progress.php`
- `ProgressService`
- `ProgressRepository`
- direct test update in `academy-main/admin/take_test.php`

Database:

- `lesson_progress`
- `lesson_test_results`

Marking complete creates or updates a progress row and calculates course percentage.

## Assessment submission

Frontend:

- React mock assessment interface exists in `src/components/portal/student.tsx`, but it is not connected to Academy data

Backend:

- `academy-main/admin/add_test.php`
- `academy-main/admin/lesson_test.php`
- `academy-main/admin/take_test.php`

Database:

- `lesson_tests`
- `lesson_test_results`
- `lesson_progress`

Submission calculates score against `correct_index`, upserts latest result and marks lesson complete. This implementation lacks attempt history and server-side timing.

## Instructor workflow

Instructor registration is pending, then approved. Instructor can create or edit courses and lessons, reorder lessons, manage questions and view courses/students/earnings.

Key files:

- `academy-main/admin/upload_course.php`
- `academy-main/admin/edit_course.php`
- `academy-main/admin/add_lesson.php`
- `academy-main/admin/edit_lesson.php`
- `academy-main/admin/save_lesson_order.php`
- `academy-main/admin/add_test.php`
- `academy-main/admin/dashboard.php`

## Staff workflow

No implemented Academy staff role or workflow exists. The React `/staff` route is only a redirect to the LMS dashboard, and the schema cannot create staff users. Staff functionality should be a new domain rather than reusing the PHP role model.

## Administrator workflow

Admin/CEO roles can manage users, courses, instructor approvals, prices, payments, payouts and certificates.

Key files:

- `academy-main/admin/manage_users.php`
- `academy-main/admin/manage_courses.php`
- `academy-main/admin/approve_instructors.php`
- `academy-main/admin/approve_price.php`
- `academy-main/admin/payments.php`
- `academy-main/admin/payouts.php`
- `academy-main/admin/certificates.php`

Authorization is repeated with `$_SESSION['role']` checks throughout direct PHP scripts. It is not centrally audited or policy-based.
