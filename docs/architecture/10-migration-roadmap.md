# 10 - Migration Roadmap

## Migration principles

- migrate one workflow at a time behind compatibility routes
- use React for complete UI before replacing PHP behavior
- make MySQL schema changes additive and reversible
- preserve course IDs, user IDs, references and certificate codes
- make payment and certificate operations idempotent
- verify live database schema before writing final migrations
- do not rewrite Git history or Lovable-managed infrastructure

## Phase 0 - Baseline and safety

Deliverables:

- live schema dump and migration ledger
- test database restore
- inventory of production PHP URLs and cron/jobs
- environment inventory without exposing secrets
- baseline load and slow-query data
- automated test baseline

Dependencies: access to staging/live read-only schema and deployed route inventory.

Acceptance criteria:

- every table/column/index found in live is documented
- schema drift in payments is resolved
- no default credentials remain in application configuration
- production backup/restore is demonstrated

## Phase 1 - Laravel foundation

Deliverables:

- Laravel API skeleton and domain boundaries
- migration strategy
- Sanctum or chosen auth strategy
- policies and permission model
- API resources/error conventions
- React API client and TanStack Query

Dependencies: live schema baseline.

Acceptance criteria:

- `/api/v1` health and OpenAPI route documentation
- test database migration/seed
- role/policy matrix maps CEO/admin/instructor/student
- staff permissions are not role-coded

## Phase 2 - Identity and public catalogue

Deliverables:

- Laravel user/profile/registration/login/password reset
- course/category public catalogue
- course detail
- articles and public content
- service request persistence
- React auth and catalogue migration

Dependencies: Laravel foundation.

Acceptance criteria:

- existing users migrate with password compatibility
- student/instructor approval behavior preserved
- public catalogue pagination/search passes parity tests
- no PHP direct dependency remains for public content

## Phase 3 - Course delivery

Deliverables:

- course, module and lesson domains
- enrollment API
- progress API
- lesson player React interface
- attachment upload/object storage
- instructor course authoring

Dependencies: identity and public catalogue.

Acceptance criteria:

- enrollment and progress parity
- paid/free access policy enforced by Laravel policies
- progress recomputation/idempotency tested
- legacy PHP lesson URLs redirect with compatible session migration

## Phase 4 - Assessments and certificates

Deliverables:

- assessment/attempt/question schema
- timed submission
- instructor grading
- certificate issuance and verification
- mPDF replacement or queueable certificate service
- QR verification

Dependencies: course delivery.

Acceptance criteria:

- attempt history preserved
- scoring and pass rules server-tested
- certificate codes remain unique and immutable
- revoke status blocks public verification
- PDF generation works as a queued job

## Phase 5 - Payments and finance

Deliverables:

- payment domain and provider abstraction
- Paystack adapter
- manual-proof workflow
- transaction ledger
- webhook replay/idempotency
- instructor earnings/payout
- refund workflow

Dependencies: identity, enrolment and certificate domains.

Acceptance criteria:

- callback and webhook replay cannot duplicate enrollment or earning
- payment state transitions are audited
- reconciliation report matches gateway totals
- payout state cannot regress

## Phase 6 - Staff/admin CMS/reporting

Deliverables:

- staff permission model
- admin dashboard and tables
- instructor approvals
- course/price moderation
- payments/payout/certificate queues
- blog/CMS
- reports and exports

Dependencies: all core domains.

Acceptance criteria:

- role matrix tested
- all management actions are auditable
- export jobs run in background
- no direct SQL in React or API controllers

## Phase 7 - Scale and operations

Deliverables:

- Redis cache/queue configuration
- workers and dead-letter/retry policies
- CDN/object storage
- monitoring/APM
- CI/CD
- load testing
- autoscaling or capacity plan

Dependencies: stable Laravel API and React migration.

Acceptance criteria:

- queue failures alerted
- payment/certificate/webhook latency measured
- cache invalidation tested
- rollback and redeployment tested
- frontend and API assets deployed through CDN

## Phase 8 - PHP retirement

Deliverables:

- route-by-route decommission checklist
- traffic monitoring
- legacy public HTML removal
- duplicate database connection removal
- static backup and long-term archive

Dependencies: all critical workflows and monitoring stable.

Acceptance criteria:

- no authenticated LMS operation depends on PHP
- no public marketing route depends on PHP
- legacy URL compatibility returns redirect or success for a grace period
- database legacy-only tables/fields retired only after backup and reference scan

## Dependency graph

```mermaid
flowchart TD
  P0["Baseline and safety"] --> P1["Laravel foundation"]
  P1 --> P2["Identity and public catalogue"]
  P2 --> P3["Course delivery"]
  P3 --> P4["Assessments and certificates"]
  P3 --> P5["Payments and finance"]
  P4 --> P6["Staff/admin/CMS/reporting"]
  P5 --> P6
  P6 --> P7["Scale and operations"]
  P7 --> P8["PHP retirement"]
```

## Overall acceptance criteria

- complete React interface can operate without mock data for student, instructor, staff and admin roles
- Laravel API contract is versioned and documented
- MySQL schema is migrated and live-schema drift eliminated
- staff authorization is permission-based
- enrolment, progress and payments are transactional and idempotent
- certificates are unique, revocable and independently verifiable
- React page, API, payment and certificate workflows have automated tests
- Redis cache and queues are operationally measured, not speculative
- build, CI/CD, rollback and monitoring are repeatable
- PHP is retired only after evidence-based parity
