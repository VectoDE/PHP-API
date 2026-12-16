# Security Policy

## Supported versions

This project is developed on the `main` branch. Security fixes are applied to
`main` and included in the next release. Older releases do not receive
backported security fixes unless explicitly announced.

| Version | Supported |
| ------- | --------- |
| `main` / latest release | ✅ |
| Older releases | ❌ |

## Reporting a vulnerability

Please do **not** open a public issue for security vulnerabilities and do not
include exploit details, credentials, tokens, or personal data in public
reports.

Report vulnerabilities privately via GitHub: open the repository's
**Security** tab and use **Report a vulnerability** (private vulnerability
reporting / GitHub Security Advisories) if available. If that option is not
available, open a minimal public issue asking the maintainer for a private
contact channel, without disclosing any details of the vulnerability.

Please include, where possible:

- Affected version or commit and PHP version
- A description of the issue and its impact
- Steps to reproduce (without real credentials or personal data)
- Any suggested fix

You can expect an acknowledgement within a few days. Please give the
maintainer a reasonable amount of time to fix the issue before disclosing it
publicly (coordinated disclosure).

## Security notes for operators

- `JWT_SECRET` is required, has no default, and must be a random value of at
  least 32 bytes (for example generated with `openssl rand -base64 48`).
  Startup aborts if it is missing, too short, or set to the old example value.
- Never commit `.env` files, secrets, tokens, or database dumps.
- Rotate the JWT secret and database credentials regularly and immediately
  after any suspected exposure.
- Run the API behind HTTPS in production and keep PHP and Composer
  dependencies up to date (Dependabot is enabled for this repository).
