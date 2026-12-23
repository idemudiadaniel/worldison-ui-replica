# 06 - API Contracts

The proposed contracts are defined in `docs/architecture/08-api-contract.md`. This document defines implementation conventions for the React and Laravel sides.

## Envelope

Success:

```json
{
  "data": {},
  "meta": { "page": 1, "per_page": 20, "total": 100 },
  "links": { "prev": null, "next": "/api/v1/resource?page=2" }
}
```

Error:

```json
{
  "code": "VALIDATION_ERROR",
  "message": "The request could not be validated.",
  "errors": { "email": ["Email is required."] },
  "request_id": "uuid"
}
```

## TypeScript boundary

- Domain interfaces live in `src/lib/portal/types.ts` and domain-specific modules.
- `src/lib/api-client.ts` owns transport, credentials and envelope/error handling.
- `src/lib/portal/service.ts` owns service selection and mock implementations.
- Page components must not call `fetch` or construct API URLs.
- Laravel pagination and filters use `page`, `per_page`, `search`, `sort`, `status` and explicit date ranges.

## Contract families

### Identity

`register`, `login`, `logout`, `forgot-password`, `reset-password`, `/me`, `/me/profile`.

### Courses and curriculum

Course summary/detail, category, module, lesson, attachment and publish-state types.

### Enrollment and progress

Enrollment, progress summary, lesson position and completion types.

### Assessments

Assessment, question, attempt, saved answer, result and submission types. Return correct answers only after submission or where authorization permits.

### Payments and earnings

Payment, transaction, provider checkout, manual proof, payout and earnings summary types.

### Certificates

Certificate request, issuance, public verification, template and revoke types.

### Administration

User, role/permission, report, audit log, CMS, service request and moderation action types.

## Service replacement pattern

Add a Laravel implementation beside the mock implementation and select it through configuration or a service interface. UI components keep the same return types and error behavior. Do not place Laravel response structures directly in page components.
