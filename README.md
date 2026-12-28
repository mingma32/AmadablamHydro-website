# Amadablam Hydro — original design with owner dashboard

This is the standalone rebuild of Amadablam Mini Hydro Limited's website. It preserves the approved original design and branding. WordPress is not used. The working website uses **PHP, ProcessWire and MariaDB/MySQL** for its no-code owner dashboard, content, authentication and private uploads.

**Current stage: local security verification and production staging preparation. Public launch has not been approved or performed.** Read [SEO-AUDIT-AND-IMPLEMENTATION.md](SEO-AUDIT-AND-IMPLEMENTATION.md), [ADMIN-SECURITY-REPORT.md](ADMIN-SECURITY-REPORT.md) and [LAUNCH-CHECKLIST.md](LAUNCH-CHECKLIST.md) for the latest work. The earlier [SECURITY-REVIEW.md](SECURITY-REVIEW.md) and [PRODUCTION-STAGING.md](PRODUCTION-STAGING.md) document core/recovery evidence and hosting boundaries.

## Open the existing local website

From this project folder run `npm run preview`. It starts missing local services without resetting the database or owner password.

- Website: http://127.0.0.1:17868/
- Owner dashboard: http://127.0.0.1:17868/admin/
- Owner instructions: [OWNER-GUIDE.md](OWNER-GUIDE.md)
- Private runtime/storage details: [LOCAL-CMS-OPERATIONS.md](LOCAL-CMS-OPERATIONS.md)

The local services use separately obtained fresh runtimes. The hacked WordPress installation and original recovery archives remain separate. Do not rerun the initialization or reference-import scripts to repair an existing installation.

Node 22.13 or later is used for development tools. Pinned dependencies can be installed with `npm ci --ignore-scripts`; this does not configure the private CMS/database. Existing content and media must be preserved separately when moving the application.

## Editing and source control

Use the owner dashboard to manage notices, reports, gallery albums, sliders, profiles and the service area without coding. Application code is in `app/`; shared assets are in `public/assets/`. Runtime credentials, the CMS database, uploaded originals, viewing copies, sessions, recovery archives and test results live under ignored `.local/` directories.

The latest website and owner-dashboard source are kept together in [AmadablamHydro-website](https://github.com/mingma32/AmadablamHydro-website). This repository is public at the owner's explicit request; private visibility remains recommended for future maintenance. It contains a fresh source-only snapshot, without the recovery checkout's Git history. See [GITHUB-SOURCE-STATUS.md](GITHUB-SOURCE-STATUS.md) for the publication scope.

**GitHub source alone is not a complete website recovery backup.** Current CMS records, uploaded originals and viewing copies, revision history, accounts and private configuration remain outside this repository. Keep a separate protected content/media backup and account-recovery information. A clone requires fresh runtime provisioning and an authorized content migration.

## Hosting boundary

**Do not upload `dist/`, this project folder or `.local/` into Hostinger's `public_html`.** `dist/` is an older static reference. It does not provide the working CMS and its private-original policy.

`node scripts/build-production.mjs` prepares a new **unconfigured local staging package** under `.local/production-packages/`. It separates the public front controller/assets from private application, CMS and storage directories. It deliberately excludes active credentials, initialized database/site configuration and current uploaded content. It remains offline until provisioning and migration are completed and verified on the selected plan.

See [PRODUCTION-STAGING.md](PRODUCTION-STAGING.md) before any hosting work. The plan, private-directory layout, database/schema provisioning, HTTPS, secure cookies, two-factor administrator authentication, content migration, recovery, original domain warning and owner publishing workflow all need staging verification before public launch.

## Known content/function limits

- The contact form prepares a draft in the visitor's email application; it does not automatically send email.
- Right to Information is Coming soon. Held/unreviewed documents remain private.
- Public viewing copies can be saved or captured. Hiding a download button cannot prevent copying.
- Public indexing remains blocked until launch approval.
- Local tests do not establish that the previously compromised hosting account or public domain is clean.

The original design direction remains in [DESIGN-DIRECTION.md](DESIGN-DIRECTION.md). Earlier static-build reports are historical; this README and the current security/staging reports supersede their hosting instructions.

## SEO and authentication preparation

Signed-in owners now have **Search appearance** and **Account security** controls. SEO defaults/schema are server-rendered; robots/sitemap are generated from current published content. Local indexing remains blocked; production needs explicit private configuration approval on the production hostname. Seven sourced article drafts remain in docs/seo/ for owner review, not publication.

Official pinned TfaTotp source is in vendor/TfaTotp and included in new offline production scaffolds. Owner authenticator enrollment is still required. PHP sodium is required for production. Use `npm run build:assets` to rebuild ordered common CSS bundles after stylesheet changes; the production builder also does this. No real-host Core Web Vitals or security-warning clearance is claimed.
