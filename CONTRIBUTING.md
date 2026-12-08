# Contributing

Thanks for your interest in improving `folio-php`. This guide explains how to
prepare a change and submit a pull request.

If you fork and deploy `folio-php`, please share security fixes and improvements
back through pull requests. By contributing, you agree that your changes are
licensed under the GNU AGPL-3.0, the same license as this repository.

## Before You Start

- Search existing issues and pull requests to avoid duplicate work.
- For large changes, open an issue first to discuss the approach.
- Do not report security vulnerabilities in public issues. See
  [SECURITY.md](SECURITY.md).

## Fork and Branch

1. Fork the repository on GitHub.
2. Clone your fork:

   ```bash
   git clone https://github.com/<your-username>/folio-php.git
   cd folio-php
   ```

3. Create a feature branch from `main`:

   ```bash
   git checkout -b fix/short-description
   ```

   Use a descriptive prefix such as `fix/`, `feat/`, `docs/`, or `chore/`.

## Local Setup

```bash
cp .env.example .env
```

Set the values in `.env`, create a MySQL database, then start the development
server:

```bash
php -S 127.0.0.1:8000 -t public
```

If you use Docker:

```bash
docker build -t folio-php .
docker run --rm -p 8080:80 \
  -v "$(pwd)/.env:/var/www/html/.env:ro" \
  folio-php
```

## Tests and Checks

There is no Composer test suite yet, so run the checks below before opening a
pull request.

1. Lint every PHP file:

   ```bash
   find . -name "*.php" -not -path "./vendor/*" -print0 | xargs -0 -n1 php -l
   ```

2. Review exactly what you are about to commit:

   ```bash
   git status
   git diff
   git diff --cached
   ```

   Confirm `.env`, `installed.lock`, log files, uploads, and credentials are not
   staged. `git status` should show only the files you intend to submit.

3. Exercise the pages you changed in a browser, including error paths and form
   validation.

## Code Guidelines

- Match the existing plain-PHP structure and naming conventions.
- Keep changes focused; avoid unrelated refactors in the same pull request.
- Escape output with `App\Core\Security::e()` or an equivalent context-aware
  escaping function.
- Use prepared statements for all database access.
- Validate uploaded files through the existing `SecureFileUpload` trait.
- Do not add hardcoded credentials, API keys, personal contact details, or
  environment-specific host names.
- Keep `APP_ENV=production` and `APP_DEBUG=false` as the safe defaults.

## Commits

Write concise commit messages in the imperative mood, for example:

```text
fix: reject mobile API requests without a bearer token
```

Reference an issue number when applicable.

## Opening a Pull Request

1. Commit your changes and push the branch to your fork.
2. Open a pull request against `main`.
3. Describe the problem, the solution, and how you tested it.
4. Link any related issue.
5. Make sure the CI lint workflow passes.

A maintainer will review the change and may ask for adjustments. Please keep the
discussion in the pull request so decisions remain documented.
