# Worldison Ecosystem

The repository root is the application folder. It contains the React public
website and the existing PHP LMS in `academy-main/`; React has not been
converted to PHP, and the PHP application has not been replaced.

## Application responsibilities

- **React (`src/`)** serves the public-facing website and course discovery pages.
- **PHP (`academy-main/`)** remains authoritative for login, registration,
  sessions, users, course records, enrollment, payments, learning progress,
  certificates, and protected LMS pages.
- **MySQL** remains the existing PHP application's database.

The public pages are served from React. Existing PHP public-page URLs remain
compatible through redirects to their corresponding React pages; legacy
placeholder pages without a React equivalent redirect to the relevant About,
Academy, or home page instead of presenting a second marketing site. No new
marketing pages are introduced by this integration.

## Local development

```sh
npm install
npm run dev
```

Run the PHP application at `http://localhost:8000` and MySQL locally. Vite runs
the React frontend at `http://localhost:8080` and proxies PHP routes, APIs,
assets, authentication, and payment requests to port 8000. Use only a local
database for development.

## Apache/PHP deployment

`npm run build:apache` creates a prerendered static React build in
`dist/client/`. Copy its `index.html`, prerendered public route directories,
`react-assets/`, and `worldison-academy-logo.png` into the PHP document root
(`academy-main/` for the local layout). Keep the PHP application, `.htaccess`,
`/assets/`, and `robots.txt` in place.

Apache serves the React site at `/` and the public routes. PHP endpoints,
authentication, payment callbacks, and protected LMS routes remain PHP-owned
on the same origin. Redirect rules preserve legacy public URLs without
redirecting API, session, payment, or LMS operations to React.

Do not change production hosting or DNS until direct-route refreshes,
authentication sessions, enrollment, payments, and callbacks have passed on
staging.
