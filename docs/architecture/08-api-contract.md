# 08 - API Contract Proposal

The contract below is a proposed Laravel `/api/v1` design. It is not implemented. Existing PHP endpoints must remain as compatibility routes during migration.

All success envelopes should use `data`, `meta` and optional `links`. All errors should use `code`, `message`, `errors` and request ID. Protected endpoints require bearer or secure-cookie authentication plus role/policy authorization.

## Authentication and identity

| Method | Path | Purpose | Role | Request | Response | Pagination | Consumer |
|---|---|---|---|---|---|---|---|
| POST | `/api/v1/auth/register` | Register student/instructor | Public | name, email, password, role | user, status, auth session | No | Register |
| POST | `/api/v1/auth/login` | Authenticate | Public | email, password | access/session, user | No | Login |
| POST | `/api/v1/auth/logout` | Revoke session | Authenticated | none | success | No | All portals |
| POST | `/api/v1/auth/forgot-password` | Start reset | Public | email | success | No | Forgot password |
| POST | `/api/v1/auth/reset-password` | Complete reset | Public | token, email, password | success | No | Reset password |
| GET | `/api/v1/me` | Current user | Authenticated | none | user, roles, permissions | No | All portals |
| PATCH | `/api/v1/me/profile` | Update profile | Authenticated | name, bio, picture | user | No | Profile |

## Public catalogue and content

| Method | Path | Purpose | Role | Request | Response | Pagination | Consumer |
|---|---|---|---|---|---|---|---|
| GET | `/api/v1/courses` | Published course catalogue | Public | search, category, type, sort | CourseSummary[] | page, per_page | Academy index |
| GET | `/api/v1/courses/{slug}` | Course detail | Public/Student | none | CourseDetail, lessons, progress? | No | Course detail |
| GET | `/api/v1/categories` | Course categories | Public | search | Category[] | page, per_page | Filters |
| GET | `/api/v1/articles` | Published articles | Public | search, category | ArticleSummary[] | page, per_page | Knowledge centre |
| GET | `/api/v1/articles/{slug}` | Article detail | Public | none | ArticleDetail | No | Article page |
| GET | `/api/v1/certificates/verify/{code}` | Public verification | Public | none | verification status and public fields | No | Verification |
| POST | `/api/v1/service-requests` | Submit service request | Public | contact, service, location, details | request reference and status | No | Request service |

## Enrollment and student learning

| Method | Path | Purpose | Role | Request | Response | Pagination | Consumer |
|---|---|---|---|---|---|---|---|
| GET | `/api/v1/me/enrollments` | Student enrolments | Student | status, search | Enrollment[] | page, per_page | Student dashboard |
| POST | `/api/v1/enrollments/free` | Free-course enrollment | Student | course_id | enrollment | No | Course detail |
| GET | `/api/v1/enrollments/{id}` | Enrollment detail | Student | none | enrollment, progress | No | Course path |
| GET | `/api/v1/lessons/{lesson}` | Lesson content | Student | none | lesson, progress, resources, adjacent | No | Lesson player |
| POST | `/api/v1/lessons/{lesson}/progress` | Mark complete | Student | completed, position? | progress summary | No | Lesson player |
| GET | `/api/v1/assessments` | Assessments for student | Student | course_id, status | Assessment[] | page, per_page | Assessments |
| POST | `/api/v1/assessments/{id}/attempts` | Start attempt | Student | none | attempt ID, questions, expires_at | No | Assessment player |
| PUT | `/api/v1/assessment-attempts/{id}/answers` | Save answers | Student | answers | saved state | No | Assessment player |
| POST | `/api/v1/assessment-attempts/{id}/submit` | Submit assessment | Student | answers? | result | No | Assessment player |
| GET | `/api/v1/me/attempts` | Attempt history | Student | course_id, assessment_id | Attempt[] | page, per_page | Student dashboard |
| GET | `/api/v1/me/certificates` | Student certificates | Student | search, status | Certificate[] | page, per_page | Certificates |
| GET | `/api/v1/certificates/{id}/download` | Download certificate | Student/Staff/Admin | none | signed URL or file | No | Certificate screen |

## Payments

| Method | Path | Purpose | Role | Request | Response | Pagination | Consumer |
|---|---|---|---|---|---|---|---|
| POST | `/api/v1/payments/checkout` | Initialize paid checkout | Student | course_id, provider | checkout URL, reference | No | Checkout |
| POST | `/api/v1/payments/manual-proof` | Submit manual proof | Student | course_id, proof, reference | payment | No | Checkout |
| GET | `/api/v1/me/payments` | Payment history | Student | status, date range | Payment[] | page, per_page | Payment history |
| POST | `/api/v1/payments/{reference}/confirm` | Confirm pending payment | Student/Admin | none | payment status | No | Pending page |
| POST | `/api/v1/webhooks/paystack` | Paystack webhook | Webhook signature | raw event | accepted/rejected | No | Gateway |
| POST | `/api/v1/webhooks/payment-provider/{provider}` | Generic provider webhook | Signed provider | raw event | accepted/rejected | No | Gateway |

## Instructor

| Method | Path | Purpose | Role | Request | Response | Pagination | Consumer |
|---|---|---|---|---|---|---|---|
| GET | `/api/v1/instructor/dashboard` | Instructor KPIs | Instructor | period | overview | No | Dashboard |
| GET | `/api/v1/instructor/courses` | Instructor courses | Instructor | status, search | Course[] | page, per_page | Courses |
| POST | `/api/v1/instructor/courses` | Create course | Instructor | course fields | course | No | Course editor |
| PATCH | `/api/v1/instructor/courses/{id}` | Update course | Instructor | course fields | course | No | Course editor |
| POST | `/api/v1/instructor/courses/{id}/modules` | Add module | Instructor | title, description, order | module | No | Curriculum builder |
| POST | `/api/v1/instructor/courses/{id}/lessons` | Create lesson | Instructor | lesson fields | lesson | No | Lesson editor |
| PATCH | `/api/v1/instructor/lessons/{id}` | Update lesson | Instructor | lesson fields | lesson | No | Lesson editor |
| POST | `/api/v1/instructor/lessons/{id}/attachments` | Upload attachment | Instructor | multipart file | attachment | No | Lesson editor |
| POST | `/api/v1/instructor/lessons/{id}/tests` | Create/update test | Instructor | questions | assessment | No | Test editor |
| GET | `/api/v1/instructor/courses/{id}/students` | Course roster | Instructor | search, progress | Roster[] | page, per_page | Roster |
| GET | `/api/v1/instructor/submissions` | Review queue | Instructor | status, course_id | Submission[] | page, per_page | Grading |
| PATCH | `/api/v1/instructor/submissions/{id}` | Grade submission | Instructor | score, feedback | submission | No | Grading |
| GET | `/api/v1/instructor/earnings` | Earnings summary | Instructor | period | earning summary | page, per_page for entries | Earnings |

## Staff and administration

| Method | Path | Purpose | Role | Request | Response | Pagination | Consumer |
|---|---|---|---|---|---|---|---|
| GET | `/api/v1/admin/dashboard` | Admin overview | Admin/CEO | period | KPIs/chart data | No | Dashboard |
| GET | `/api/v1/admin/users` | User directory | Admin/CEO/Staff(permission) | role, status, search | User[] | page, per_page | User management |
| POST | `/api/v1/admin/users` | Create user | Admin/CEO | name, email, role, status | user | No | User management |
| PATCH | `/api/v1/admin/users/{id}/status` | Approve/deactivate | Admin/CEO | status, reason | user | No | User management |
| PATCH | `/api/v1/admin/users/{id}/roles` | Change role | CEO | roles/permissions | user | No | Role management |
| GET | `/api/v1/admin/courses` | Moderation catalogue | Admin/CEO/Instructor | status, instructor, search | Course[] | page, per_page | Course management |
| PATCH | `/api/v1/admin/courses/{id}/status` | Publish/archive | Admin/CEO | status, reason | course | No | Course moderation |
| PATCH | `/api/v1/admin/courses/{id}/price-status` | Approve price | Admin/CEO | status | course | No | Price approval |
| GET | `/api/v1/admin/payments` | Payment queue | Admin/CEO/Finance | status, provider, date | Payment[] | page, per_page | Payments |
| PATCH | `/api/v1/admin/payments/{id}/status` | Review payment | Admin/CEO/Finance | status, reason | payment | No | Payment review |
| GET | `/api/v1/admin/payouts` | Payout queue | Admin/CEO/Finance | status, instructor | Payout[] | page, per_page | Payouts |
| PATCH | `/api/v1/admin/payouts/{id}/paid` | Mark payout paid | Admin/CEO/Finance | reference, paid_at | payout | No | Payouts |
| GET | `/api/v1/admin/certificates` | Certificate queue | Admin/CEO/Staff | status, course, search | Certificate[] | page, per_page | Certificate management |
| POST | `/api/v1/admin/certificates/{request}/approve` | Issue certificate | Admin/CEO | template_id | certificate | No | Certificate management |
| PATCH | `/api/v1/admin/certificates/{id}/revoke` | Revoke certificate | Admin/CEO | reason | certificate | No | Certificate management |
| GET | `/api/v1/admin/audit-logs` | Audit events | Admin/CEO | actor, event, date | AuditLog[] | page, per_page | Audit |
| GET | `/api/v1/admin/reports/{name}` | Domain report | Admin/CEO/Staff(permission) | filters, format | report or export job | page, per_page | Reports |

## CMS and service operations

| Method | Path | Purpose | Role | Request | Response | Pagination | Consumer |
|---|---|---|---|---|---|---|---|
| GET | `/api/v1/admin/articles` | Manage articles | CMS/Admin | status, category, search | Article[] | page, per_page | CMS |
| POST | `/api/v1/admin/articles` | Create article | CMS/Admin | article fields | article | No | CMS |
| PATCH | `/api/v1/admin/articles/{id}` | Update/publish | CMS/Admin | article fields/status | article | No | CMS |
| GET | `/api/v1/admin/service-requests` | Work queue | Staff/Admin | status, service, location | Request[] | page, per_page | Staff/Admin |
| PATCH | `/api/v1/admin/service-requests/{id}` | Assign/update | Staff/Admin | assignee, status, notes | request | No | Staff/Admin |

## Standards

- cursor or page-number pagination: `page`, `per_page` with maximum 100
- default sort and stable order
- ISO 8601 timestamps and ISO 4217 currencies
- IDs should not expose secrets; use opaque public keys where appropriate
- payment webhook endpoints verify provider signature and are idempotent
- mutation endpoints require policy authorization and audit metadata
- file uploads use signed multipart/object-storage workflows
