# 07 - Database Migration Plan

## Safety rules

- Do not modify or depend on an undocumented live schema.
- Export and restore the live read-only schema to staging before migration work.
- All Laravel migrations are additive and reversible where possible.
- Preserve existing user, course, enrollment, payment reference and certificate code IDs.
- Use a migration ledger so Laravel and PHP can run in parallel.

## Known areas requiring live verification

- `users.role` and status constraints.
- Course category and instructor price approval fields.
- Enrollment uniqueness and status values.
- Payment and transaction schema drift recorded in the architecture database audit.
- Payout schema and earnings calculations.
- Certificate request/certificate generated-file fields.
- Assessment result uniqueness and serialized answer storage.
- Lesson text support migrations and attachment fields.

## Proposed migration phases

1. Add Laravel framework tables and audit infrastructure.
2. Add normalized roles/permissions without removing PHP role values.
3. Add assessments, attempts and answer records while retaining legacy test tables.
4. Add canonical payment, transaction and provider event tables; reconcile legacy rows.
5. Add payout ledger and immutable state-transition records.
6. Add certificate issuance/revoke/signing fields while preserving public codes.
7. Add staff permissions and content entities only after business decisions.

## Indexing baseline

Index foreign keys and common filters: role/status, course/instructor/category, enrollment user/course/status, lesson course/order, progress user/lesson/completed, payment reference/status/user, certificate code/status and audit actor/event/time.

## Cutover verification

Run Laravel and PHP in dual-read/write mode only under an explicit reconciliation plan. Compare row counts and hashes for reference data, progress totals, enrollment totals and payment totals. Retire legacy writes only after reconciliation and rollback acceptance.
