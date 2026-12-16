# Contributing

Thanks for your interest in contributing to PHP-API.

## Getting started

Requirements: PHP 8.1 or newer (with `pdo_mysql`, `json`, and `openssl`
extensions; `pdo_sqlite` optional for local testing) and Composer 2.

```bash
composer install
cp .env.example .env
# Set a random JWT_SECRET of at least 32 bytes in .env, e.g.:
#   openssl rand -base64 48
# The application refuses to start without a usable JWT_SECRET.
php -S localhost:8000 -t public
```

## Before opening a pull request

Run the same checks as CI:

```bash
composer validate --strict
find . -path ./vendor -prune -o -name '*.php' -print0 | xargs -0 -n1 php -l
php tests/smoke.php
```

- Keep changes focused: one topic per pull request, and reference the related
  issue (for example `Closes #123`).
- Add or extend tests in `tests/smoke.php` for behaviour changes, especially
  around authentication, JWT handling, and middleware.
- Update the README and `.env.example` when configuration changes.
- Never commit secrets, `.env` files, tokens, or personal data. Use obviously
  fake values in examples and tests.
- Follow the existing code style: `declare(strict_types=1);`, PSR-4
  autoloading under `App\`, and typed signatures where practical.

## Security issues

Do not report vulnerabilities in public issues or pull requests. See
[SECURITY.md](SECURITY.md) for the private reporting process.

## Code of conduct

Participation in this project is governed by our
[Code of Conduct](CODE_OF_CONDUCT.md).
