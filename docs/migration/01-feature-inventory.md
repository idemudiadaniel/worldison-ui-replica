# 01 - Feature Inventory

## Scope

This inventory covers the existing PHP LMS under `academy-main`, the React application under `src`, and the target Laravel migration. It separates verified implementation from menu/database presence.

## Identity and access

| Feature | PHP status | React status | Migration disposition |
|---|---|---|---|
| Session login/logout | Implemented | Mock/auth shell only | Laravel Sanctum; preserve compatibility |
| Registration | Implemented | Mock form | Laravel; password policy review |
| Password reset | Not implemented | Missing | Laravel priority |
| Student/instructor/admin/CEO roles | Implemented | Mock role labels | Laravel RBAC; staff separate |
| Instructor approval | Implemented | Mock interface | Laravel moderation workflow |
| Staff role | Missing from PHP | Proposed mock | Business decision required |

## Catalogue and course delivery

| Feature | PHP status | React status | Migration disposition |
|---|---|---|---|
| Public course catalogue | Implemented | Implemented | Migrate API and preserve routes |
| Course detail | Implemented | Implemented | Migrate API; preserve SEO URLs |
| Categories | Implemented | Mock admin interface | Laravel content domain |
| Course outline/modules | Implemented | Mock curriculum builder | Laravel curriculum module |
| Lesson text/video/mixed | Implemented | Mock lesson player | Laravel lesson domain/media storage |
| Attachments | Implemented | Mock resources | Laravel signed/object storage |
| Enrollment | Implemented | Mock interface | Laravel; transactional/idempotent |
| Lesson progress | Implemented | Mock/local state | Laravel progress API |

## Assessments and certificates

| Feature | PHP status | React status | Migration disposition |
|---|---|---|---|
| Lesson tests | Implemented | Mock timed quiz | Laravel assessment/attempt redesign |
| Test results | Implemented, limited history | Mock result | Laravel attempt history |
| Certificate request/generation | Implemented | Mock interface | Laravel queued generation |
| Certificate approval/rejection | Implemented | Mock interface | Laravel workflow/audit |
| Public verification | Implemented | Implemented page | Laravel signed/immutable verification |

## Payments and finance

| Feature | PHP status | React status | Migration disposition |
|---|---|---|---|
| Paystack initialization/callback/webhook | Implemented | No real interface | Laravel provider adapter |
| Manual payment proof | Implemented | Mock payment view | Laravel review workflow |
| Payment history | Implemented | Mock interface | Laravel paginated API |
| Instructor earnings | Implemented | Mock interface | Laravel ledger/report |
| Payout status | Implemented | Missing | Laravel payout workflow |

## Administration and content

| Feature | PHP status | React status | Migration disposition |
|---|---|---|---|
| User management | Implemented | Mock table | Laravel policies/audit |
| Role/permission management | Partial; hardcoded roles | Missing | Business decision + Laravel RBAC |
| Dashboard analytics | Implemented | Mock overview | Laravel reports/cache |
| Course moderation | Implemented | Mock interface | Laravel workflow |
| Price approval | Implemented | Missing | Laravel approval workflow |
| Website content/CMS | Partial | Mock interface | Separate content module |
| Reports | Partial/direct PHP queries | Mock interface | Laravel query/report services |
| Administrative logs | Partial or missing | Mock activity | Laravel audit log |
| Service requests | React/PHP form integration exists | Mock admin queue | Laravel CMS/support queue |

## Required evidence sources

Primary PHP sources are tracked in `docs/architecture/03-academy-backend-audit.md`, `04-database-audit.md`, and `05-business-workflows.md`.
