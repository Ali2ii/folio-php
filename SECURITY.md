# Security Policy

## Supported Versions

The project is actively maintained on the latest release line. Security fixes are
provided for the versions listed below.

| Version | Supported |
| --- | --- |
| 1.x (latest) | Yes |
| < 1.0 | No |

## Reporting a Vulnerability

Please do **not** open a public GitHub issue for security vulnerabilities.

Preferred method: use GitHub's private vulnerability reporting feature
("Security" tab -> "Report a vulnerability") for this repository.

If private reporting is unavailable, contact the maintainers at
`security@example.com`. Replace this placeholder with a monitored address before
publishing a release.

Please include:

- A description of the issue and its potential impact
- Steps to reproduce the behavior
- The affected version or commit
- Any proof-of-concept code or logs (redact secrets)
- Suggested remediation, if you have one

## What to Expect

- We will acknowledge receipt within 3 business days.
- We will investigate and keep you informed of progress.
- We will credit reporters in the advisory unless you prefer to remain anonymous.
- Please allow us reasonable time to release a fix before public disclosure.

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
