# Security Policy

## Maintenance Status

folio-php is community-maintained on a best-effort basis. This is a reference
open-source release, and security-fix pull requests are welcome.

| Version | Supported |
| --- | --- |
| 1.x (latest) | Best-effort |
| < 1.0 | No |

## Reporting a Vulnerability

Please do **not** open a public GitHub issue for security vulnerabilities.

Preferred method: use GitHub's private vulnerability reporting feature
("Security" tab -> "Report a vulnerability") for this repository. Public
GitHub issues are not appropriate for security reports.

Please include:

- A description of the issue and its potential impact
- Steps to reproduce the behavior
- The affected version or commit
- Any proof-of-concept code or logs (redact secrets)
- Suggested remediation, if you have one

## What to Expect

- We will review reports on a best-effort basis.
- We will investigate and keep you informed of progress when possible.
- We will credit reporters in the advisory unless you prefer to remain anonymous.
- Please allow the community reasonable time to release a fix before public
  disclosure.

## Scope

In scope:

- Authentication and authorization flaws
- Injection vulnerabilities (SQL, PHP code, command, header)
- Sensitive information disclosure
- Cross-site scripting, CSRF, and open CORS misconfiguration
- Insecure file upload handling
- Dependency or configuration issues in this repository

Out of scope:

- Vulnerabilities in third-party CDNs, hosting providers, or services
- Reports that require a compromised administrator account
- Denial-of-service reports based on unsupported traffic volumes
- Missing security headers on non-production demonstration deployments

## Safe Harbor

We support good-faith security research. Do not access, modify, or exfiltrate data
that is not yours, and do not degrade service availability while testing.
