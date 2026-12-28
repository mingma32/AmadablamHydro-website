# Private staging and Hostinger preparation

Date: 28 December 2026, Nepal time. **Prepared locally; no hosting account, DNS, credentials or GitHub remote changed.**

The application now has production entry-point and server-rule templates. They are an unconfigured staging scaffold, not a finished deployable CMS installation. The Hostinger plan remains unknown, and no Apache/LiteSpeed or TLS environment has been tested in this work.

## Proposed directory layout

```text
website-account-directory/
  public_html/
    index.php
    .htaccess
    assets/                     reviewed static assets only
  amhl-private/                 outside the document root
    application/app/            application and approved layouts
    application/content/        application seed/configuration data
    application/src/            shared site metadata
    cms/wire/                   pinned official core
    cms/site/                   fresh private CMS configuration/schema support
    storage/originals/          private uploaded originals
    storage/previews/           controlled viewing copies
    storage/backups/            private recovery archives
    storage/restore-tests/      isolated recovery verification
    deployment.php             private environment settings
    secrets.json               independently provisioned credentials/salts
```

Do not put the entire package into `public_html`. Do not create symlinks exposing the private directories. Real paths are validated by the application. The staging package includes no actual `deployment.php`, `secrets.json`, active CMS `site/config.php`, initialized database or uploaded documents.

## What is prepared

- `deployment/public_html/index.php`: minimal front controller loading the private application. Unconfigured startup returns a generic maintenance response without paths or credentials.
- `.htaccess`: Apache/LiteSpeed rewrite rules, directory listing protection, sensitive-extension restrictions. PHP supplies the coordinated indexing headers and page metadata. These require an actual server compatibility test.
- `deployment/private/*.example.php`: configuration examples containing no passwords. They require independent production credentials and correct private paths.
- `app/Production.php`: allowed-host checking, HTTPS redirection without trusting forwarded headers, PHP/extension checks, public/private path separation and secure session/debug validation before CMS sessions are created. Owner web setup is blocked in deployment mode.
- `app/RequestGate.php`: shared request-path checks, static-file allowlist, protected media dispatch and rejection of unsupported methods. CMS/core/private files are never served directly.
- `scripts/build-production.mjs`: creates a fresh local scaffold, adds runtime assets from pinned dependencies and records file hashes. It never uploads or migrates current content.

HTTP-to-HTTPS redirection uses the configured approved host. Behind a TLS-terminating proxy, HTTPS detection must be deliberately verified and configured; do not start trusting arbitrary forwarded headers to bypass a redirect problem. HSTS is initially limited to one day without subdomain/preload settings. Indexing remains blocked by default through PHP headers, HTML metadata and robots. The private indexingApproved setting requires explicit launch approval and an approved production hostname; it is false in the example configuration. Do not add an unconditional hosting noindex header that would contradict a later approved launch. Verify CDN/server overrides on staging. Noindex/robots are not an access gate: private staging also requires hosting authentication.

## Provisioning steps still required

1. Confirm the actual plan's PHP 8.4 compatibility, PDO MySQL, GD, fileinfo, mbstring, DOM/XML, intl, ZIP, sodium, database access, rewrite support, private writable paths and disk space. Current local limits are 25 MB per original, 90 MB per POST and 200 uploaded files per request. Coordinate web/CLI PHP versions and hosting limits.
2. Prepare a clean isolated staging site and database. Do not reuse hacked executable files or the old WordPress database. Provision a fresh private CMS site/schema, templates and owner role. The private core alone is not an initialized installation.
3. Provision fresh production database credentials, salts and administrator access independently. Keep passwords out of chat and GitHub. Enroll two-factor authentication for every account that can administer the website; review the technical superuser and recovery procedure as well as the normal owner account. Do not reset the working local owner password to run tests.
4. From the current private recovery archive, validate checksums and migrate the latest main content records, drafts, revisions, original uploads and viewing copies through an authenticated/private procedure. Do not use the original import seed as a substitute for current edited content. Keep original files outside public storage. Rebuild the published-media permission index after migration. Do not migrate isolated QA stores as website content.
5. Install private configuration with suitable ownership and restrictive permissions. Configure PHP error logs outside `public_html`, HTTPS, secure session cookies, login throttling, request/resource limits and any available hosting firewall protections. Verify direct requests to private paths, native CMS paths, originals, drafts and backups are denied.
6. Test the actual owner's login/2FA, upload, save draft, preview, publish, archive, restore, confirmed deletion, date conversion, gallery/profile/slider changes and document policies on private staging. Test real TLS redirects, cookie flags, headers and rewrite behavior. Local PHP server tests do not verify Apache/LiteSpeed rules.
7. Set automatic database/content/media backups and a separate protected off-host copy. Verify an actual restore. The latest local archive was approximately 799 MB; budget space for current files, revisions, backups and temporary restore copies, and review retention limits against the plan.
8. Reconcile old hosting access, account activity, unknown jobs/files, email/FTP/SFTP accounts and credential rotation. Resolve the domain's reported Google security issues after the underlying issues are fixed. Do not bypass a browser security warning.
9. Review business content and remaining held documents. Recheck external government links. After owner approval and a passing staging report, perform the controlled production move and then approved indexing/Search Console work.

## Local verification

The shared runtime passed local access/resource checks. Twelve production-preparation groups validate host and path restrictions, configuration failures, HTTPS redirection and scaffold contents. The real server rules, TLS connection, database migration and deployment configuration are still unverified.

The most recent scaffold location is recorded privately in `.local/security-review/production-package.json`. Package folders are generated under ignored `.local/production-packages/`. Rebuild the scaffold when application files change; previous scaffolds are historical snapshots and should not be mistaken for the current application.

## Sources

Verify available configuration in [Hostinger PHP configuration](https://www.hostinger.com/support/1575755-how-to-change-the-php-version-of-your-hostinger-hosting-plan/) and [PHP information](https://www.hostinger.com/support/1583467-how-to-check-the-php-information-of-your-website-in-hostinger/). The selected plan's access must be checked; [Hostinger documents plan-dependent SSH access](https://www.hostinger.com/support/1583245-how-to-connect-to-a-hosting-plan-via-ssh-in-hostinger/). Use the [ProcessWire two-factor authentication documentation](https://processwire.com/docs/security/two-factor-authentication/) for administrator provisioning. Follow [Google Security Issues review guidance](https://support.google.com/webmasters/answer/9044101) after cleanup.


## Subsequent SEO/authenticator integration

The builder includes official pinned vendor/TfaTotp module source; it does not include active owner enrollment, credentials or initialized CMS configuration. Install/provision the native schema on the fresh private CMS, enable sodium and complete personal administrator MFA enrollment and recovery tests. Account security and Search appearance are in the owner dashboard. Production robots/sitemap are prepared but remain indexing-restricted until approval. See ADMIN-SECURITY-REPORT.md, SEO-AUDIT-AND-IMPLEMENTATION.md and LAUNCH-CHECKLIST.md.
