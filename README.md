<p align="center">
  <img src="docs/screenshots/cover.jpeg" alt="folio-php banner" width="100%" />
</p>

<h1 align="center">folio-php</h1>

<p align="center">
  A lightweight, zero-dependency portfolio &amp; CMS built with plain PHP 8.3, MySQL, and Docker.
</p>

## Project Status & Background

`folio-php` is an open-source reference/showcase release of a personal portfolio
CMS originally built with plain PHP to meet real day-to-day needs. Its source
code was never publicly released before; it ran in production for a limited time
and has since been superseded by a newer **React + Node.js** version live at
[aliasghar.ia-a.dev](https://aliasghar.ia-a.dev).

This repository is shared as a **community-driven** project under
**GNU AGPL-3.0**. If you deploy or customize it, please **fork** the repository,
keep any modifications open-source under AGPL-3.0, and submit **Pull Requests**
for security updates or improvements so the community benefits.

## Features

- Public portfolio pages with per-project detail views
- Admin dashboard for managing projects, site settings, and uploaded images
- Visitor analytics with per-visitor detail views
- SEO support: meta tags, `sitemap.xml`, and `robots.txt`
- Security audit log with severity levels
- Mobile JSON API protected by an API key and JWT bearer tokens
- Security headers, secure sessions, login rate limiting, and CSRF protection
- Docker image based on `php:8.3-apache`

## Screenshots

### Public Portfolio

| Bento Homepage | Project Detail View |
| :---: | :---: |
| <img src="docs/screenshots/home-bento.png" alt="Public Bento Portfolio Homepage" width="100%" /> | <img src="docs/screenshots/project-detail.png" alt="Project Detail Page" width="100%" /> |

### Admin Dashboard & CMS

| Analytics & Projects Dashboard | Edit Project & Live Google SEO Preview |
| :---: | :---: |
| <img src="docs/screenshots/admin-dashboard.png" alt="Admin Analytics Dashboard" width="100%" /> | <img src="docs/screenshots/admin-edit-project.png" alt="Edit Project with Live SEO Preview" width="100%" /> |

| New Project Composer | General Settings & Work Status Badges |
| :---: | :---: |
| <img src="docs/screenshots/admin-new-project.png" alt="New Project Form" width="100%" /> | <img src="docs/screenshots/admin-settings.png" alt="General Settings" width="100%" /> |

## Tech Stack

- PHP 8.3 (no Composer dependencies)
- MySQL / MariaDB with PDO
- Apache with `mod_rewrite` (or the PHP built-in web server for local work)
- Vanilla JavaScript and Tailwind CSS via CDN
- Docker for containerized deployment

## Requirements

- PHP 8.3+ with `pdo_mysql`, `gd`, and `mbstring` extensions
- MySQL 5.7+ or MariaDB 10.3+
- Apache 2.4+ with `mod_rewrite` (production), or the PHP built-in server (local)

## Local Installation

1. Clone the repository:

   ```bash
   git clone https://github.com/Ali2ii/folio-php.git
   cd folio-php
   ```

2. Create your local environment file:

   ```bash
   cp .env.example .env
   ```

   Edit `.env` and set the database credentials, `APP_URL`, a `JWT_SECRET` of at
   least 32 characters, a strong `MOBILE_APP_KEY`, and the trusted
   `CORS_ALLOWED_ORIGINS`. The installer reads the database settings from this
   file as the single source of truth.

3. Create an empty MySQL database, for example:

   ```sql
   CREATE DATABASE portfolio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

4. Start the application locally:

   ```bash
   php -S 127.0.0.1:8000 -t public
   ```

   Alternatively, point an Apache virtual host's `DocumentRoot` at the `public/`
   directory. The repository root also contains an `.htaccess` file that forwards
   requests to `public/` on shared hosting.

5. Open `http://127.0.0.1:8000/install.php` and follow the setup wizard. The
   installer reads the database settings from `.env`, creates the required
   tables, and creates the first admin account. It never writes `config.php` or
   displays `DB_PASS`. Once installation finishes, the `installed.lock` file
   prevents the installer from running again.

6. Make sure the web server can write to:

   ```bash
   chmod -R 775 storage public/uploads
   ```

## Docker Installation

The quickest way to start the full stack is Docker Compose:

```bash
docker compose up -d
```

This starts the application at `http://localhost:8080` and Adminer at
`http://localhost:8081`. If port `8080` is already in use, set `APP_PORT` in
`.env` (for example, `APP_PORT=8090`) before running the command.

To build and run the application image manually:

```bash
docker build -t folio-php .
docker run --rm -p 8080:80 \
  -v "$(pwd)/.env:/var/www/html/.env:ro" \
  folio-php
```

Then open `http://localhost:8080/install.php`.

Notes:

- The image deliberately does **not** copy `.env`; mount it at runtime or provide
  the variables through your platform's secret manager. The installer reads
  `.env` as the single source of truth and does not modify it.
- If MySQL runs on the Docker host, set `DB_HOST` to an address reachable from
  the container (`host.docker.internal` on Docker Desktop, or the host gateway
  address on Linux).
- For production, terminate TLS in front of the container and keep
  `APP_ENV=production` and `APP_DEBUG=false`.

## Environment Variables

| Variable | Required | Description | Example |
| --- | --- | --- | --- |
| `DB_HOST` | Yes | MySQL hostname | `127.0.0.1` |
| `DB_PORT` | Yes | MySQL port | `3306` |
| `DB_NAME` | Yes | Database name | `portfolio` |
| `DB_USER` | Yes | Database user | `portfolio_user` |
| `DB_PASS` | Yes | Database password | `a-long-random-password` |
| `APP_ENV` | Yes | `production` or `development` | `production` |
| `APP_DEBUG` | Yes | Enable verbose errors (development only) | `false` |
| `APP_URL` | Yes | Public base URL used in generated links | `https://example.com` |
| `JWT_SECRET` | Yes | HMAC secret for JWT signing; at least 32 characters | `change_me_to_a_long_random_string_at_least_32_chars` |
| `MOBILE_APP_KEY` | Yes | API key required by the mobile API | `change_me_mobile_app_key` |
| `CORS_ALLOWED_ORIGINS` | Yes | Comma-separated trusted browser origins | `http://localhost:3000` |

Optional database TLS settings:

| Variable | Required | Description |
| --- | --- | --- |
| `DB_SSL_CA` | No | Path to a CA certificate for MySQL TLS |
| `DB_SSL_MODE` | No | Set to `REQUIRED` to request TLS |

## Security Notes

- Never commit `.env`. It is ignored by Git; use `.env.example` as the template.
- Database credentials live only in `.env`; the installer never writes them to
  `config.php` or renders `DB_PASS`.
- `JWT_SECRET` must be at least 32 characters. The application refuses to sign or
  validate tokens otherwise.
- `MOBILE_APP_KEY` has no default. The mobile API returns HTTP 500 if it is not
  configured.
- Protected mobile endpoints require both the `X-API-KEY` header and a valid
  `Authorization: Bearer <token>` header.
- CORS responses are restricted to the origins listed in
  `CORS_ALLOWED_ORIGINS`; no wildcard origin is used.
- In production (`APP_ENV=production`), API exception responses do not expose
  file names, line numbers, or internal error messages.
- After installation, keep `installed.lock` in place and remove or block access
  to `public/install.php` on public deployments.
- Serve the site over HTTPS and use a database account with the minimum required
  privileges.
- If credentials were ever committed to Git history, rotate them. Rewriting
  history does not invalidate copies that may exist in forks, caches, or clones.

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md).

## Security Policy

Please report vulnerabilities according to [SECURITY.md](SECURITY.md).

## License

Released under the [GNU AGPL-3.0 License](LICENSE) — Copyright (c) 2026 Ali Asghar Yaqubi. Any modified or hosted versions must remain open-source under the same license.
