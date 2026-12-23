# 06 - Target Architecture

## Recommendation

Use a modular Laravel monolith for the first enterprise release, not microservices.

The recommended deployment units are:

1. React/TanStack or React SPA for public and portal UIs
2. Laravel REST API
3. MySQL
4. Redis cache and queues
5. queue workers
6. object storage
7. CDN
8. monitoring and log aggregation

```mermaid
flowchart LR
  Browser["React / TypeScript"] --> CDN["CDN / Edge"]
  CDN --> Web["Laravel API"]
  Browser --> Web
  Web --> MySQL["MySQL"]
  Web --> Redis["Redis Cache"]
  Web --> Queue["Redis Queue"]
  Queue --> Workers["Background Workers"]
  Web --> Storage["Object Storage"]
  Workers --> Storage
  Workers --> Mail["Email Provider"]
  Workers --> Payment["Payment / Notification Webhooks"]
  Web --> Monitor["Monitoring / APM"]
```

## Modular Laravel domains

Recommended modules:

- Identity and access
- Profiles and staff
- Courses
- Curriculum
- Enrolment
- Learning progress
- Assessments
- Payments
- Payouts
- Certificates
- Content CMS
- Service requests
- Notifications
- Reporting
- Audit

Each domain should use Laravel modules/packages or bounded-domain directories with clear public actions/services and event contracts. Keep cross-domain database transactions inside the monolith until a domain justifies independent scaling or deployment.

## API

Use Laravel API routes under `/api/v1`, Laravel Sanctum or Passport according to the frontend deployment model, request validation, API resources, pagination and policy authorization. Keep the React app on bearer/cookie auth with CSRF rules consistently enforced.

Versioning should begin at `/api/v1` and remain stable while PHP compatibility routes exist during migration.

## React boundary

React should own all interface rendering and call the Laravel API for data/actions. It should not depend on direct PHP URLs except during the compatibility phase. Shared server-side PHP rendering should be removed after migration.

## Redis

Use Redis for session or cache data only after load and security review. Use Redis queues for email, certificate PDF generation, export reports, media processing and webhook completion.

Do not cache mutable student progress or authorization decisions by default. Do not use Redis as the source of truth.

## Object storage

Migrate course images, lesson media, attachments, payment proofs and certificates to S3-compatible object storage. Use private signed URLs for protected resources and CDN URLs for public approved assets.

## Independent service extraction

Extract a service only when a bounded domain has clear independent scaling, data ownership and operational ownership. Likely later candidates:

- media processing
- certificate generation/verification
- notification delivery
- reporting/analytics
- payment processing

Do not extract identity, enrollment or course management solely to demonstrate service architecture.

## Modular monolith vs microservices

### Modular monolith benefits

- lower operational cost
- simple transactions
- easier local development and testing
- faster feature delivery
- central observability
- low-latency internal calls

### Microservice costs

- distributed transactions and consistency problems
- separate deployments and secrets
- service discovery and networking
- observability, tracing and data ownership
- duplicate authentication/authorization
- on-call and scaling complexity

Microservices should follow stable domain boundaries and independent bottlenecks, not precede them.

## Testing

Minimum layers:

- PHP unit and feature tests
- React component and route tests
- API contract tests
- database migration tests
- Playwright end-to-end flows
- payment callback/webhook replay tests
- certificate verification tests
- security and authorization tests

## CI/CD

Create CI pipelines for lint, typecheck, PHP tests, React tests, migrations, build and artifact publishing. CD should deploy through staged environments with database backup, migration approval and rollback strategy.

## Monitoring

Track latency, error rate, queue depth, failed jobs, webhook lag, database queries, slow queries, cache hit ratio and course/checkout conversion. Use structured logs and application traces. Alert on payment and certificate failures separately from generic application errors.
