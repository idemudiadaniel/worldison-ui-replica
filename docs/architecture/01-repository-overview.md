# 01 - Repository Overview

## Scope and current state

This repository is an integration repository containing a React/TanStack public application and the existing PHP Academy/LMS in `academy-main/`. It is not yet a Laravel application. React is not converted to PHP, and the PHP system remains authoritative for authenticated LMS operations.

The high-confidence architecture is:

- public marketing and Academy discovery: React
- authentication, sessions, LMS, payments and certificates: PHP/MySQL
- static/build artifacts: committed in places (`dist/`, `.output/`) but are not source
- generated route tree: `src/routeTree.gen.ts`

## Complete relevant directory structure

```text
/
├── src/
│   ├── components/
│   │   ├── portal/          React portal previews and mock UI
│   │   ├── site/            public-site cards, layouts and form components
│   │   └── ui/              Radix/shadcn-style primitives
│   ├── data/                typed JSON content for public pages
│   ├── hooks/               Academy API and viewport hooks
│   ├── lib/                 API clients, mocks, SEO and utilities
│   ├── routes/              TanStack file-based routes
│   ├── test/                Vitest and Testing Library tests
│   ├── router.tsx           TanStack Router creation
│   ├── server.ts            SSR/server wrapper
│   ├── start.ts             TanStack Start entry
│   └── styles.css           Tailwind v4 and design tokens
├── academy-main/
│   ├── admin/               PHP LMS administration and instructor/student pages
│   │   ├── ajax/            Ajax operations
│   │   └── inc/             shared LMS layout and upload/watch includes
│   ├── api/                 small same-origin JSON API
│   ├── app/
│   │   ├── Repositories/    SQL repositories
│   │   └── Services/        Academy business services
│   ├── assets/              PHP public assets and uploads
│   ├── forms/               PHP contact/newsletter handlers
│   ├── inc/                 auth, database, email, CSRF and payment support
│   │   └── payment/         Paystack verification, fulfillment and failure services
│   ├── migrations/          deployment-time PHP schema migration
│   ├── payment/             checkout, callback, webhook and proof-upload handlers
│   ├── public/              legacy duplicate public PHP files
│   ├── composer.json         PHP dependencies
│   ├── docker-compose.yml   local MySQL 8 service
│   └── inc/lms.sql          canonical DDL found in the repository
├── public/                   static React assets
├── docs/architecture/        this architecture audit
├── package.json              React build/test dependencies
├── vite.config.ts            development TanStack/Vite integration
├── vite.apache.config.ts     prerender/static Apache build
├── tsconfig.json             strict TypeScript settings
└── README.md                 existing integration/deployment instructions
```

`node_modules/`, `vendor/`, `dist/`, `.output/`, backup archives and test mpdf temporary output are excluded from this design inventory.

## React entry points and framework

- React 19.2, TypeScript 5.8 and Vite 8
- TanStack Router 1.170 with TanStack Start 1.168
- TanStack Query 5.101
- Tailwind CSS 4.3
- Radix primitives, Lucide, React Hook Form, Zod, Recharts and Sonner
- SSR/server entry: `src/start.ts`
- SSR wrapper: `src/server.ts`
- router creation: `src/router.tsx`
- root layout: `src/routes/__root.tsx`
- file-based route generation: `src/routeTree.gen.ts`

The server creates a fresh TanStack Query client per request to avoid SSR cache leakage.

## PHP entry points and architecture

Academy PHP uses direct page scripts rather than a framework:

- public entry pages: `academy-main/index.php`, `courses.php`, `course.php`, `login.php`, `register.php`
- LMS entry: `academy-main/admin/dashboard.php`
- JSON API: `academy-main/api/*.php`
- payments: `academy-main/payment/*.php`
- shared database: `academy-main/inc/db.php`
- legacy/admin database duplication: `academy-main/admin/inc/db.php`

The `app/` folder provides repository and service classes for selected Academy operations. It is not a complete application framework and is mixed with direct SQL in many legacy admin scripts.

PHP dependencies are Composer-managed:

- PHPMailer
- chillerlan/php-qrcode
- mPDF

## Frontend architecture

The frontend combines SSR/static-capable TanStack routes with same-origin PHP pages. Public routes use JSON data and live `/api/courses.php` and `/api/course.php` calls where implemented. Protected LMS routes redirect to PHP. A shared root layout switches between the public header/footer and bare auth/portal routes.

Routing is file-based. `$slug` routes use TanStack dynamic route parameters. The existing portal preview components are not the PHP LMS and use mock data.

## Database architecture

MySQL 8 is the only database engine found. The repository DDL is `academy-main/inc/lms.sql`. Runtime code refers to additional payment columns not present in that SQL (`transaction_id`, `gateway_response`, `paid_at`), so deployment drift is probable. No migration system, migration ledger or exported live-schema dump is present.

Docker Compose defines a local MySQL service. Database credentials are hardcoded in source and compose configuration; they must be treated as local-only and rotated outside source control in real environments.

## Routing and integration

`vite.config.ts` proxies `/admin`, `/api`, assets, authentication, payment and contact PHP routes to `http://localhost:8000`.

`vite.apache.config.ts` prerenders public React routes for Apache deployment and emits React assets under `react-assets/`. It disables the Nitro server and statically writes public route HTML.

`academy-main/.htaccess` contains the Apache integration and legacy URL rules and should be the deployment routing source of truth.

## Build and deployment

Scripts:

- `npm run dev`: Vite/TanStack development
- `npm run build`: standard build
- `npm run build:apache`: static prerendered Apache build
- `npm run test`: Vitest
- `npm run lint`: ESLint

The README documents a split local runtime: React on port 8080, PHP on 8000, MySQL locally. The Apache build copies React output into `academy-main/`, preserving PHP endpoints and asset routes.

No CI/CD workflow, Docker image for PHP/React, or infrastructure-as-code is present in the repository.
