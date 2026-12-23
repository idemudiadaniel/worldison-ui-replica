# 02 - PHP/React Feature Comparison

| Feature | PHP implementation status | PHP source files | React implementation status | React source files | Database dependencies | Missing React screens | Missing Laravel/PHP functionality | Recommended action |
|---|---|---|---|---|---|---|---|---|
| Login/register | Implemented | `inc/login_process.php`, `inc/register_process.php` | Mock interface only | `src/routes/login.tsx`, `register.tsx` | users | Auth state/session UI | Password reset, email verification, MFA, account lockout | Laravel Sanctum identity first |
| Student dashboard | Implemented | `admin/dashboard.php`, `admin/my_courses.php` | Fully replicated visually | `src/components/portal/student.tsx` | users, courses, enrollments, lesson_progress | Live data/error states | Current APIs should expose dashboard aggregates | Replace mock data with student API |
| My courses/details | Implemented | `admin/courses-view.php`, `course.php` | Mock interface only | `src/components/portal/student.tsx`, `src/routes/academy/**` | enrollments, courses | Live course detail after login | Enrollment-aware detail contract | Add TanStack Query services |
| Lesson player/progress | Implemented | `watch_lesson.php`, `api/progress.php` | Mock interface only | `student.tsx` | lessons, lesson_progress | Playback state, resume, resource download | Progress consistency, completion invariant | Laravel lesson/progress domain |
| Assessments/results | Partially implemented | `take_test.php`, `lesson_test.php` | Mock interface only | `student.tsx` | lesson_tests, lesson_test_results | Assessment history, attempt lifecycle | Attempt entity, timers, randomization, history | Requires redesign |
| Certificates | Implemented | `admin/certificates.php`, `admin/certificate_action.php`, `verify.php` | Mock interface only | `student.tsx`, `verify-certificate.tsx` | certificates/certificate_requests | Request form/status history | Revocation, signing, template versioning | Laravel workflow + queue |
| Payments | Implemented | `payment/**`, `admin/payments.php` | Mock interface only | `PortalFeatures.tsx` | payments, transactions | Checkout/manual proof/failed states | Canonical provider ledger, reconciliation | Laravel/Paystack adapter |
| Instructor dashboard/courses | Implemented | `admin/dashboard.php`, `admin/courses-view.php` | Mock interface only | `components/portal/instructor.tsx` | users, courses, enrollments | Live dashboard | Instructor aggregation endpoints | Replace mock data |
| Curriculum builder | Implemented | `add_lesson.php`, `edit_lesson.php`, `save_lesson_order.php` | Mock interface only | `PortalFeatures.tsx` | course_outline, lessons, lesson_attachments | Drag order, file uploads, publish | Versioning/media workflow | Laravel curriculum module |
| Instructor grading | Partial | `take_test.php`, `lesson_test.php` | Mock interface only | `instructor.tsx` | lesson_test_results | Submission detail, written/practical grading | General submission entity | Requires redesign |
| Earnings/payout | Implemented | `admin/payouts.php`, payout schema | Mock interface only | `PortalFeatures.tsx` | instructor earnings/payout tables | Payout history/withdrawal rules | Ledger and reconciliation | Laravel finance module |
| Admin dashboard | Implemented | `admin/dashboard.php` | Mock interface only | `admin.tsx` | multiple LMS tables | Live reports | Stable aggregate/report contracts | Laravel reporting queries |
| User management | Implemented | `admin/manage_users.php`, `add_user.php` | Mock table | `admin.tsx` | users | Create/edit, status, audit | Permission model | Laravel RBAC/audit |
| Course management | Implemented | `admin/manage_courses.php`, `edit_course.php` | Mock table | `admin.tsx` | courses, categories, users | Approval/editor actions | API moderation workflow | Laravel course module |
| Categories/content | Implemented/partial | categories and PHP content scripts | Mock interface only | `PortalFeatures.tsx` | categories/content tables | CRUD/editor/publish | Formal CMS contract | Laravel CMS module |
| Enrollments | Implemented | `admin/enrolled_courses.php`, `api/enroll.php` | Mock table | `PortalFeatures.tsx` | enrollments | Cancellation/admin creation | Stronger enrollment policies | Laravel enrollment domain |
| Admin payments/certificates | Implemented | `admin/payments.php`, `certificates.php` | Mock interface only | `PortalFeatures.tsx` | payments, certificate tables | Review actions/filters | Audit, idempotency, export | Laravel finance/certificate modules |
| Reports/logs | Partial | direct admin queries | Mock interface only | `PortalFeatures.tsx` | reports vary | Export/filters/date range | Audit and report query layer | Laravel reporting/audit |
| Staff portal | Missing | None | Proposed mock | `staff.tsx` | no staff model | Decision-dependent workflows | Staff role/permission requirements | Business approval required |

## Classification summary

- Mock interface only: most portal business screens.
- Partially replicated: public catalogue and certificate verification.
- Missing from React: password reset, payouts, CMS editing, written grading, role CRUD, audit log and export workflows.
- Missing from both: staff authorization, MFA, assessment attempt lifecycle, signed certificates and a formal reporting layer.
