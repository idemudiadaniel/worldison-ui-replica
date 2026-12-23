# 11 - React API Service Plan

## Existing boundaries

- `src/lib/portal/types.ts` contains shared domain types.
- `src/lib/portal/service.ts` contains mock service methods.
- `src/lib/portal-mock.ts` contains visual seed data used by selected components.
- `src/lib/api-client.ts` contains reusable Laravel transport logic.

## Required next implementation

1. Convert `portalMockService` to implement a `PortalService` interface.
2. Add a Laravel implementation using `portalApiClient`.
3. Select mock or Laravel service through an environment-independent factory and explicit feature flags.
4. Add domain query hooks for users, courses, enrollments, payments, certificates and earnings.
5. Migrate static arrays in `portal-mock.ts` only where the corresponding UI is live.

## Page rule

Page components may map loading/error states and call hooks, but must not contain response parsing or API URLs.

## State conventions

- Loading: stable skeleton or existing panel loading row.
- Empty: explicit text and a domain action.
- Error: `PortalApiError` message plus retry action.
- Mutation: validation, pending, success and server error states.
- Pagination: URL state plus `meta.page/total`.
