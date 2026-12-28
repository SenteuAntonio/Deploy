# OxDes Deployment Manager

OxDes Deployment Manager is an independent application for registering software applications, connecting source-code repositories, managing authorized deployment targets, inspecting server environments, and coordinating controlled deployments.

- **GitHub repository:** `SenteuAntonio/Deploy`
- **Application URL:** `https://deploy.oxdes.com`
- **Framework:** Laravel 13
- **Runtime:** PHP 8.3
- **Primary branch:** `main`

## Application separation

OxDes Deployment Manager is a separate application from the OxNet ISP Billing System.

- `SenteuAntonio/Deploy` contains the deployment manager.
- `toysmedia/oxdest` contains the OxNet billing application.
- `toysmedia/oxdes-provisioning` is the separately planned repository for reusable provisioning workflows and scripts.

These repositories have independent source histories, configuration, release processes, and responsibilities. The deployment manager must not be added to the billing application repository.

## Core responsibilities

- Register applications for deployment.
- Connect GitHub repositories and retrieve repository information.
- Support repository and branch selection.
- Register authorized remote deployment targets.
- Inspect target server environments through SSH.
- Compare server inventory against deployment profiles.
- Identify missing, outdated, incompatible, and unverified requirements.
- Coordinate controlled deployment workflows with explicit approval for changes.

## Deployment architecture

The manager uses a hybrid architecture:

1. The deployment manager stores application registrations, deployment targets, operating-system profiles, validation rules, and deployment state.
2. Reusable provisioning workflows are maintained separately from application repositories.
3. Application-specific configuration defines build requirements, deployment paths, environment handling, permissions, and service restart requirements.
4. Target inspection is performed before proposing changes.
5. Existing server configuration is preserved unless a change is explicitly approved.

The initial deployment profile is:

`ubuntu-24.04-openlitespeed-php83`

It targets Ubuntu 24.04, OpenLiteSpeed, PHP 8.3 LSAPI, MariaDB, Redis, and Composer, with Laravel application support.

## SSH security

Remote server access must follow these principles:

- Use an authorized, restricted SSH account rather than unrestricted root access.
- Authenticate using private-key authentication.
- Encrypt private keys at rest.
- Verify the server's SSH host-key fingerprint before authentication.
- Resolve and validate target addresses before connecting.
- Reject prohibited addresses, including the manager's own protected addresses.
- Apply connection and command timeouts.
- Restrict remote commands to a fixed, reviewed inventory command allowlist.
- Limit collected command output.
- Do not accept arbitrary shell commands from application users.

Initial SSH inventory operations are read-only. No remote deployment or configuration changes should occur during connection testing.

## GitHub integration

GitHub is the first source-control provider.

The integration is designed to support public and private repositories, personal accounts and organizations, and multiple authorized connections.

The intended authentication architecture uses a GitHub App and short-lived installation tokens. Private credentials must remain server-side and must never be exposed in application responses or logs.

GitHub integration must validate callback state and authorization, and verify webhook signatures whenever webhooks are used.

## Server inventory and preflight

The inventory engine evaluates supplied server facts against a named deployment profile.

Checks include operating-system compatibility, web-server installation and health, PHP runtime and extensions, database availability, cache availability, and Composer.

Possible outcomes include:

- `compliant`
- `needs_update`
- `incompatible`
- `unknown`
- `optional`

An incomplete inventory must not be treated as a successful preflight. Missing evidence must remain distinguishable from a confirmed incompatibility.

## Development environment

The production manager is hosted using OpenLiteSpeed and PHP 8.3 LSAPI.

Use the hosting account's PHP runtime for Composer and Artisan operations:

```bash
/usr/local/lsws/lsphp83/bin/php -v
```

Example Composer invocation:

```bash
/usr/local/lsws/lsphp83/bin/php /usr/bin/composer install
```

Run Artisan using the same PHP runtime:

```bash
/usr/local/lsws/lsphp83/bin/php artisan about
```

Do not install or configure Nginx as part of this application. The hosting environment uses OpenLiteSpeed.

## Testing

Run focused tests before broader changes:

```bash
/usr/local/lsws/lsphp83/bin/php artisan test
```

SSH and deployment-target tests must use a separate authorized test server. Never use the production billing server as a connectivity test target.

Test security boundaries, including prohibited target addresses, invalid host fingerprints, authentication failures, command timeouts, output limits, and incomplete inventory results.

## Security and operational rules

- Keep `.env` and all production credentials out of source control.
- Do not commit private keys, tokens, passwords, session data, logs, or runtime cache files.
- Do not run arbitrary commands supplied by application users on remote servers.
- Do not automatically modify existing target services or global web-server configuration.
- Require explicit approval before applying changes to a registered target.
- Keep deployment-manager changes isolated from the billing application.
- Preserve production availability during development and testing.

## Project status

The application has its Laravel foundation, administrator authentication and two-factor authentication, deployment profile configuration, server inventory service, SSH connection foundation, target-address validation, and deployment-target database structure.

GitHub integration and application registration workflows are under development. Actual remote SSH connectivity and end-to-end repository registration must be verified against authorized test resources before being considered operational.

## License

Proprietary. All rights reserved unless a separate license is provided.
