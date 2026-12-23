# 09 - Performance and Caching

## Existing bottlenecks

### PHP dashboard

`academy-main/admin/dashboard.php` calls `DashboardService`, which performs many separate aggregate repository queries. A dashboard can issue a large number of independent `SELECT` statements. `getMonthlyChartData()` alone performs 12 queries for six months of revenue and enrollments.

Mitigation: consolidate dashboard aggregates into a bounded set of indexed queries and cache completed dashboard snapshots.

### N+1 and repeated queries

`CourseRepository` uses correlated lesson counts but not classic N+1 in list loading. Legacy admin pages frequently fetch all users/courses and include repeated joins in template loops. `ProgressRepository::getCourseProgressPercent()` may call `getCompletedLessonCount()` repeatedly, and course detail calls enrollment/progress in several separate methods.

Mitigation: batch enrollment/progress lookups and use one aggregate SQL query or an eager-loading API resource.

### Dashboard chart

`DashboardRepository::getMonthlyRevenue()` and `getMonthlyEnrollments()` run one query for each month. Replace them with single grouped queries over date ranges.

### Frontend course loading

The React hook loads the full course list and the Academy API test explicitly loads every page. `fetchPublishedCourses()` requests all pages in parallel at limit 100. Large catalogues would transfer and hold a large catalogue in memory. Add server search/category filters and incremental pagination.

### No React Query cache usage

TanStack Query is installed and provided, but course hooks use local `useEffect/useState`. Every mount/revisit can refetch until network conditions apply. Move Academy resources to Query keys and set intentional stale times.

### Duplicate marketing content

React JSON and legacy PHP static pages duplicate content. Static snapshots and directory index HTML increase repository and deployment footprint. The React routes and Academy API should become source-of-truth.

### Upload and PDF work

Payment email sending and certificate PDF/mPDF generation are synchronous in PHP request paths. This creates slow callbacks/webhooks and brittle retry behavior.

### Session and database per request

PHP session and PDO connections are request-scoped. No Redis session layer or prepared persistent infrastructure is observed. Session files and database read load may become bottlenecks across horizontal hosts.

### Hardcoded and external assets

The root loads Google Fonts directly; public and LMS pages load several CSS/JS/CDN assets. Static HTML and images have no documented CDN/compression pipeline. `vite.apache.config.ts` explicitly relies on hosting compression and no longer includes compression.

## Opportunities

### Pagination

Required for users, courses, enrollments, lesson tests, payments, payouts, certificates, articles and reports. Existing course API has server pagination but the frontend requests every page. Keep the UI paged and use infinite scroll only when a UX benefit is clear.

### Lazy loading

Lazy-load React portal chunks and heavy chart components. Public route modules can remain prerendered, but high-cost admin/student modules should be route-level code split.

### Caching

Cache stable published course detail, public category lists, public article detail and dashboard snapshots. Add cache tags/versioned keys on mutations.

Use short TTL for course/detail and longer TTL for public content only if revalidation is clear. Public certificate verification should be protected against stale revoke status and should not cache indefinitely.

### Redis

Measurable Redis benefits:

- dashboard summary cache
- published course catalogue/category cache
- public article/cache catalogue
- current rate limiting
- signed auth/session state if infrastructure supports it
- idempotency keys and webhook deduplication
- queue broker
- temporary assessment state only if Redis is supplemented by MySQL persistence

Avoid Redis when:

- the dataset is accessed once and small
- MySQL can answer efficiently with a focused query
- the data changes rapidly and invalidation complexity exceeds benefit
- it would become a second source of truth for enrollment, progress or payments

### Background jobs

Move to queues:

- certificate PDF creation
- payment receipts and notifications
- webhook follow-up and retry
- course export/report generation
- bulk user/certificate operations
- media/thumbnail processing
- email and SMS
- search index updates

The queue should not be used for the initial payment state update. Payment state must be committed transactionally in MySQL.

### Static asset optimization

- serve WebP/AVIF thumbnails
- generate responsive sizes
- set immutable cache headers
- defer non-critical scripts
- audit bundled Radix/UI imports
- split chart and rich editor dependencies
- self-host or edge-cache fonts
- compress responses at CDN/edge

### CDN

Use a CDN for public course/article images, thumbnails, published static assets and public certificate assets. Private attachments and assessment uploads should use object storage with authorization/signed URLs.

## Sizing and indexes

Existing migration indexes cover lesson order and progress. Add/verify indexes for:

- `courses(status, created_at)`
- `courses(instructor_id, status)`
- `enrollments(status, course_id)`
- `enrollments(user_id, status)`
- `payments(status, created_at)`
- `payments(reference)` unique
- `lesson_progress(course_id, user_id, completed)`
- `lesson_test_results(user_id, lesson_id)`
- `certificate_verifications(cert_code)`
- `instructor_earnings(instructor_id,status,created_at)`
- `transactions(status,created_at)`

The live database must be measured before adding indexes to avoid duplicate or unnecessary ones.
