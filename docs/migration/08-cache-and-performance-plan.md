# 08 - Cache and Performance Plan

## React performance

- Code-split each portal route/module already possible through the existing router.
- Lazy-load grading dialogs, rich editors and media-heavy components.
- Keep TanStack Query for server state and remove static mock state duplication.
- Pagination and server-side filtering should replace client-loaded full result sets.
- Use stable query keys and invalidate only affected domain queries.
- Prefer accessible skeleton/loading states to layout shifts.

## Laravel and Redis

Redis is justified after Laravel API stabilization for sessions, cache, queues and rate limiting. Do not add Redis before there is measurable cache/queue value.

Cache candidates:

- published course catalogue and categories;
- public course detail and article detail;
- public certificate verification keyed by certificate code;
- short-lived dashboard aggregates;
- category/permission lookup sets.

Invalidate on course publish/category/profile/status mutations. Avoid caching enrollment, progress or payment state for long durations.

## Database and jobs

- Add indexes based on actual query plans, then verify EXPLAIN.
- Paginate all admin/student/instructor tables.
- Avoid N+1 course/instructor/category queries.
- Queue certificate PDFs, email notifications, report exports and media processing.
- Use retry/dead-letter policies for provider webhooks and mail.
- Make payment/webhook/certificate jobs idempotent.

## Delivery and operations

- Use CDN for public assets and an object store for uploads/certificates.
- Use signed URLs and lifecycle rules for private documents.
- Add API versioning and health endpoints.
- Add application/APM metrics, structured logs and queue alerts.
- Add CI lint, test and build gates plus database/rollback validation.
- Microservices should follow module boundaries only when independent scaling, ownership or deployment demand proves it.
