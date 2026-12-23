# 05 - Laravel Module Plan

## Recommended initial structure

```text
app/
  Domains/
    Identity/
      Models/User.php
      Actions/RegisterUser.php
      Actions/AuthenticateUser.php
    Profiles/
    Authorization/
      Models/Role.php
      Models/Permission.php
      Policies/
    Courses/
      Models/Course.php
      Models/Category.php
      Actions/
      Policies/CoursePolicy.php
    Curriculum/
      Models/Module.php
      Models/Lesson.php
      Models/LessonAttachment.php
    Enrollment/
    Progress/
    Assessments/
    Payments/
    Earnings/
    Certificates/
    Notifications/
    Content/
    Reporting/
    Audit/
  Http/
    Controllers/Api/V1/
    Requests/
    Resources/
    Middleware/
  Jobs/
  Providers/
routes/api.php
```

## Priority 1

Implement authentication, user CRUD, profiles, roles/permissions and course management. User passwords should migrate with a compatibility strategy; no password hashes should be exposed or bulk-replaced without verification.

## Module dependencies

- Authorization depends on Identity and Profiles.
- Courses depends on Authorization, Categories and users.
- Curriculum depends on Courses and object storage.
- Enrollment depends on Identity and Courses.
- Progress depends on Enrollment and Curriculum.
- Assessments depends on Curriculum and Enrollment.
- Payments depends on Identity, Courses and provider adapters.
- Earnings depends on Payments and Course ownership.
- Certificates depends on Enrollment, Progress and Assessments.
- Notifications depends on all mutation domains.
- Reporting and Audit depend on read models and all domain events.

## Cross-cutting Laravel conventions

- Sanctum/secure cookie strategy must be chosen before React auth integration.
- Use form requests and API resources.
- Use policies, not role-name conditionals in controllers/components.
- Use database transactions for payment/enrollment and certificate state changes.
- Dispatch notification, report export and certificate PDF work to queues.
- Preserve legacy PHP endpoint URLs until parity and cutover are proven.

## Staff authorization

No staff role or permission set is assumed. Staff should use granular permission records or team capabilities assigned by CEO/admin, and API policies must be tested independently of UI visibility.
