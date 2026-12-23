# 12 - Laravel Phase 1 Implementation

## Scope completed

Phase 1 adds a separate Laravel 12 application under `backend/`. It implements Sanctum SPA authentication, one user account model, multiple roles and admin-only user management. Staff management is unchanged.

## Authentication

Endpoints:

- `POST /api/v1/auth/register`
- `POST /api/v1/auth/login`
- `POST /api/v1/auth/logout`
- `GET /api/v1/me`

Public registration always assigns `student`. Login rejects inactive accounts. Logout invalidates the web session and CSRF token.

## Roles

The database uses `roles` and `role_user`. Supported role names are `student`, `instructor` and `admin`. A user may hold multiple roles. Public registration cannot request or receive another role.

## User management

Admin-only endpoints:

- `GET /api/v1/admin/users`
- `POST /api/v1/admin/users`
- `PATCH|PUT /api/v1/admin/users/{user}`
- `DELETE /api/v1/admin/users/{user}`

The delete operation deactivates rather than deletes the user. The authenticated administrator cannot deactivate themselves. `password` and `remember_token` are hidden by the user resource and model serialization.

## Instructor My Learning

Phase 1 does not implement enrollment. The model supports an instructor account with both `instructor` and `student` roles. A future React instructor portal should add a `My Learning` tab for learner enrollments and keep `My courses` as instructor-owned course management. Enrollment requires the Phase 2 enrollment/progress API and must not grant course access solely by role.

## Local Sanctum setup

Frontend and backend must use browser-visible origins and credentials:

1. Create the separate MySQL database `worldison_academy_phase1`.
2. Copy `backend/.env.example` to `backend/.env` and set local MySQL credentials.
3. Set `FRONTEND_URL` and `SANCTUM_STATEFUL_DOMAINS` for the Vite origin.
4. Copy `.env.example` to `.env.local` and set `VITE_API_BASE_URL=http://localhost:8000/api/v1`.
5. Start the backend and frontend.
6. Before login/register/logout mutations, the React client calls `GET /sanctum/csrf-cookie` with credentials enabled.
7. The client forwards the `XSRF-TOKEN` cookie as `X-XSRF-TOKEN`.

Example MySQL database creation:

```sql
CREATE DATABASE worldison_academy_phase1
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

## Local commands

```bash
cd backend
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve --host=127.0.0.1 --port=8000

cd /workspaces/worldison-ui-replica
cp .env.example .env.local
npm run dev
```

Do not run these migrations against `academy-main` or the existing LMS database.

## Tests

Backend:

```bash
cd backend
php artisan test
```

Frontend:

```bash
npm test
npm run build
```

The PHPUnit configuration uses SQLite `:memory:` and does not use the MySQL LMS database.

## React integration status

Live:

- Login screen.
- Registration screen.
- Backend logout action.
- Admin user list/create/update/deactivate screen.

Mock/proposed:

- Student courses, lessons, assessments and certificates.
- Instructor curriculum, grading and earnings.
- Remaining admin dashboards, categories, payments, reports and logs.
- Staff portal and permissions.
- Password reset.

No staff role or privileges were added.
