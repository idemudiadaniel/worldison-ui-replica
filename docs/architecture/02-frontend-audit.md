# 02 - React Frontend Audit

## Stack and configuration

- React: 19.2
- TypeScript: 5.8, strict mode
- Router: TanStack Router 1.170
- SSR/framework: TanStack Start 1.168
- State: local component state plus TanStack Query provider
- Forms: React Hook Form and Zod dependencies are installed; most current forms use native HTML or React state
- HTTP: browser `fetch`
- Styling: Tailwind CSS 4, shadcn/Radix primitives
- Tests: Vitest, Testing Library, jsdom

TypeScript target is ES2022 with bundler module resolution, no emit and `@/*` alias to `src/*`. Strict options include `noUncheckedIndexedAccess` and `exactOptionalPropertyTypes`.

## Existing routes and page status

| Route | Source | Purpose | Status |
|---|---|---|---|
| `/` | `src/routes/index.tsx` | Public website landing page | Implemented |
| `/about` | `src/routes/about.tsx` | Company/about content | Implemented |
| `/services` | `src/routes/services/index.tsx` | Services directory | Implemented |
| `/services/$slug` | `src/routes/services/$slug.tsx` | Service detail | Implemented against JSON |
| `/industries` | `src/routes/industries/index.tsx` | Industries directory | Implemented |
| `/industries/$slug` | `src/routes/industries/$slug.tsx` | Industry detail | Implemented against JSON |
| `/locations` | `src/routes/locations/index.tsx` | Service-location directory | Implemented |
| `/locations/$slug` | `src/routes/locations/$slug.tsx` | Location detail | Implemented against JSON |
| `/projects` | `src/routes/projects.tsx` | Projects/case studies | Implemented as static UI |
| `/knowledge-centre` | `src/routes/knowledge-centre/index.tsx` | Blog/article index | Implemented |
| `/knowledge-centre/$slug` | `src/routes/knowledge-centre/$slug.tsx` | Article detail | Implemented against JSON |
| `/academy` | `src/routes/academy/index.tsx` | Course catalogue and Academy information | Partially implemented; live course list, static explanatory content |
| `/academy/$slug` | `src/routes/academy/$slug/index.tsx` | Course detail, enrollment CTA | Implemented for free/paid UI and APIs |
| `/academy/$slug/register` | `src/routes/academy/$slug/register.tsx` | Legacy registration redirect | Implemented redirect |
| `/verify-certificate` | `src/routes/verify-certificate.tsx` | Certificate verification form | Partially implemented; posts to PHP |
| `/contact` | `src/routes/contact.tsx` | Contact form and communications | Implemented against PHP contact handler |
| `/request-service` | `src/routes/request-service.tsx` | Service request form | Static/partial; verify backend persistence |
| `/login` | `src/routes/login.tsx` | Login entry | Redirect to PHP |
| `/register` | `src/routes/register.tsx` | Registration entry | Redirect to PHP |
| `/forgot-password` | `src/routes/forgot-password.tsx` | Password reset UI | Missing backend workflow |
| `/privacy-policy` | `src/routes/privacy-policy.tsx` | Legal content | Implemented |
| `/refund-policy` | `src/routes/refund-policy.tsx` | Legal content | Implemented |
| `/terms` | `src/routes/terms.tsx` | Legal content | Implemented |
| `/assistant` | `src/routes/assistant.tsx` | Assistant interface | Implemented UI; external integration/production behavior needs verification |
| `/student` | `src/routes/student.tsx` | Student portal entry | Redirect to PHP LMS |
| `/instructor` | `src/routes/instructor.tsx` | Instructor portal entry | Redirect to PHP LMS |
| `/staff` | `src/routes/staff.tsx` | Staff portal entry | Redirect to PHP LMS |
| `/admin` | `src/routes/admin.tsx` | Admin portal entry | Redirect to PHP LMS |

## Layouts and navigation

`src/routes/__root.tsx` supplies the global shell, SEO metadata, fonts, QueryClient, error boundary and 404. Public routes receive `SiteHeader` and `SiteFooter`; auth and portal routes are bare.

Reusable public components:

- `src/components/site/SiteHeader.tsx`
- `src/components/site/SiteFooter.tsx`
- `src/components/site/cards.tsx`
- `src/components/site/ui.tsx`
- `src/components/site/Field.tsx`
- `src/components/site/FilterPills.tsx`
- `src/components/site/RequestBox.tsx`
- `src/components/site/AuthCard.tsx`
- `src/components/site/PhpRedirect.tsx`

The Radix UI primitives live under `src/components/ui/`.

## Portal previews

`src/components/portal/PortalShell.tsx` provides a mock portal shell and preview switcher. `src/components/portal/student.tsx`, `instructor.tsx` and `admin.tsx` are UI demonstrations; `src/lib/portal-mock.ts` contains all illustrative data. This is explicitly mock and must not be mistaken for a production student/instructor/staff/admin portal.

The portal shell has:

- responsive desktop/mobile sidebar
- top navigation
- notification affordance
- profile area
- tab switching

The PHP admin dashboard remains the implemented role-aware LMS interface.

## API integrations

`src/lib/academy-api.ts` integrates:

- `GET /api/courses.php`
- `GET /api/course.php`
- `GET /api/csrf.php`
- `POST /api/enroll.php`

Course discovery and detail loading use custom hooks in `src/hooks/use-academy-courses.ts`. Loading, error and retry states are implemented. Course pagination fetches all pages in parallel using `Promise.all`.

Other integrations:

- contact form: `POST /forms/contact.php`
- verification: `GET /verify.php`
- paid checkout: `/payment/checkout.php`
- lesson player: `/admin/watch_lesson.php`

No authenticated React API client covers lesson, assessments, profile, dashboard, payments, certificates or content management.

## Mock data and hardcoded content

Static public content comes from JSON under `src/data/`:

- `courses.json`
- `services.json`
- `industries.json`
- `locations.json`
- `articles.json`
- `legal.json`

Portal mock data is isolated in `src/lib/portal-mock.ts`. External support links in the contact page are hardcoded. Academy marketing statistics and grading policy are hardcoded in `src/routes/academy/index.tsx` rather than database/CMS values.

## Authentication and dashboard interfaces

React login/register routes are redirects to PHP; no in-React authentication session or token state exists.

The PHP `admin/dashboard.php` has implemented role-specific overview data for CEO/admin, instructor and student. React has mock-only presentation components for the same roles. Staff is not an existing Academy role in the SQL or registration logic.

## Forms and validation

React Hook Form, Zod and resolvers are dependencies, but current routes use native form markup and submit handlers. Validation is basic HTML `required` and PHP-side checks. The Academy API uses server-side CSRF for free-course enrollment.

Missing across the React frontend: reusable schema-backed forms, password reset, profile editing, admin tables, course authoring, lesson authoring, assessment authoring, payment review and reporting filters.

## Responsive design and loading/error behavior

Responsive behavior uses Tailwind breakpoints, a mobile portal drawer and grid layouts. Public routes are generally responsive.

Existing loading states:

- course catalogue and course detail loading text
- retry controls
- course unavailable state
- exam timer/result UI
- `Sonner` toast integration

Existing error states:

- root TanStack error component
- not-found component
- course API errors
- contact form errors
- enrollment errors

Missing: skeletons for most routes, route-scoped loading, API timeout handling, offline state and centralized API error normalization.

## Styling and design tokens

`src/styles.css` defines OKLCH semantic tokens for background, foreground, cards, primary, accent, dark brand, success/danger and charts. Fonts are Inter and Plus Jakarta Sans. The Worldison identity is preserved through green accent, dark navy and a grid/gradient treatment.
