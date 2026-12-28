# Local CMS operations and deployment boundary

Current project: `C:\Users\Mingma\Amadablam-Hydro-Standalone`.

The public application uses fresh ProcessWire 3.0.262 as its persistent content and authentication backend. The exact upstream commit is recorded in `app/cms-lock.json`. It uses native ProcessWire users, sessions, CSRF validation, upload handling and HTML purification. The business dashboard is application code in `app/`; Trix supplies its rich-text editor. No WordPress runtime is used.

## Local directories

| Location | Purpose | Source control |
| --- | --- | --- |
| `app/`, `content/`, `src/`, `scripts/`, `public/assets/` | Application, approved layouts and tooling | Source-only export |
| `.local/cms/` | Fresh CMS runtime and approved static assets | Excluded |
| `.local/database/` | New, separate MariaDB database | Excluded |
| `.local/secrets.json` | Local credentials and fresh salts | Excluded; never display |
| `.local/storage/originals/` | Private original uploads | Excluded |
| `.local/storage/previews/` | Re-encoded photographs and PDF viewing pages | Excluded |
| `.local/storage/backups/` | Owner recovery ZIPs | Excluded |
| `.local/storage/restore-tests/` | Isolated recovery verification files | Excluded |
| `.local/storage/published-media.json` | Private generated index of currently public viewing copies | Excluded |

The separate database binds to `127.0.0.1:13317`. The CMS preview binds to `127.0.0.1:17868`. The recovered database and original archives are not used or changed. Runtime executables come from the separately obtained fresh PHP/MariaDB runtime, not executable code from the hacked backup.

`npm run preview` starts missing local services with hidden processes and file-based logs. It does not initialize or overwrite an existing database. `scripts/setup-local-cms.mjs` and `install-local-cms.php` are developer setup tooling, not web installers. Do not rerun initialization as a repair procedure.

The public dispatcher permits only approved application routes and static asset types. Native CMS core/configuration paths are not served. Public media routes check the private published-media index, falling back to CMS permissions for private owner previews. Saving content invalidates the index before persistence and refreshes it afterward; a missing index falls back to permission checks. Owner originals and backup downloads require authentication. All content mutations require POST and native CSRF validation.

All CMS content records remain unpublished at the underlying Pages level. The application deliberately exposes only its `live` published snapshots. Drafts, history and originals are not returned in public responses. Owner uploads are immutable; replacing documents creates a new asset. Revisions retain previous references.

## Proposed Hostinger requirements — verify before deployment

- A plan supporting PHP 8.4 and MySQL/MariaDB, PDO MySQL, GD, fileinfo, mbstring, DOM/XML, intl and ZIP.
- Apache/LiteSpeed rewrite support or equivalent route configuration, HTTPS, secure cookies, private writable directories outside `public_html`, and sufficient document/backup storage.
- Upload and request limits compatible with the documented dashboard limits, or deliberately reduced dashboard limits matching the plan. Current local limits include 25 MB per original file, 90 MB per POST and 200 uploaded files per request.
- Production entry point, server rules and private CMS/storage paths still need to be packaged and verified on the actual plan. The development router and `.local` configuration are not a production deployment package.
- Disable local owner setup and developer initialization routes; provision production credentials independently, enable secure session settings, verify backup recovery and review login protection. The local development server is not a production web server.

Node is used for local tooling and migration. This PHP CMS proposal does not require a Node server on Hostinger. Compatibility remains unverified because the hosting plan is unknown.

Do not upload `dist/`, the recovered installation, `.local/`, original database exports or historical Git objects to public hosting. The old static reference builds include directly accessible released documents and do not meet the new private-original requirement.

## Private GitHub preparation

Use `scripts/export-private-source.mjs` to create a new source-only local folder. It excludes original media, runtime, storage, backups, credentials and the old Git history. The recovery checkout’s historical commits include released media; do not push that complete history as the private-original-free source repository. A fresh private repository must be created from the checked source-only export. The checked source-only copy is now on private GitHub at https://github.com/mingma32/amadablamhydro. See GITHUB-SOURCE-STATUS.md. The working recovery checkout remains separate and its historical objects must not be pushed.

## Checks

- `node scripts/check-cms.mjs`: local HTTP acceptance tests using the private initial test credential. This test is for initial setup; after the owner sets a password, do not reset it to run tests. Use an owner-approved test account/workflow instead.
- `node scripts/check-cms-pages.mjs`: all original public routes, published detail links and their local resource references.
- Fresh PHP with `.local/php.ini` running `scripts/check-cms-editor.php`: About Us draft/publication and homepage-alias checks, restoring the starting content afterward.
- Fresh PHP running `scripts/check-cms-backup.php`: private recovery archive, file checksum verification and actual restoration into a separate unpublished CMS store.
- `npm run build` and `npm run check`: static reference build checks; these do not certify the CMS deployment or make the static build suitable for private originals.

Test reports and detailed logs remain in `.local/`. Archived QA records are recoverable and hidden from the normal dashboard list.

## Service-area content and preview restart

The map and village data are stored as the singleton service-area record, using the same draft/live/history envelope as other content. Run scripts/install-service-area.php once when upgrading an existing local installation; it saves a private content snapshot and does not overwrite an existing map record. Fresh content imports include the record automatically. Existing owner authentication, CSRF and image-upload validation also protect the new editor. Image references in live service-area content are included in the published-media index and normal recovery exports.

npm run preview restarts the isolated local database and PHP preview if they have stopped. It does not initialize a new database, reset the owner password, deploy files or change DNS.

Media Highlights inline PDFs are generated lazily from existing JPEG viewing pages by app/ImagePdf.php and cached privately as previews/<asset-id>/media-highlight-view.pdf. Access remains limited to currently published Media Highlights attachments. Raw recovered PDF originals are not served by that public endpoint. Newly uploaded replacement attachments have distinct asset IDs and display copies. Other report/document viewer paths remain unchanged.

## Board and management profile content

Leadership.php and LeadershipAdmin.php manage the board-members and management-team content records. Existing installations can initialize them once with scripts/install-leadership.php; the migration saves a private content snapshot and does not overwrite existing profile records. Fresh content imports initialize both records. The data uses the existing draft/live/history envelope, and current profile images are included in published-media references and recovery exports. Ordinary page editors redirect to the dedicated profile editor to avoid conflicting content sources.

scripts/check-leadership.php exercises isolated draft/publication, photo visibility, revisions, validation and recovery without changing working content or resetting owner credentials. It leaves unpublished verification stores, matching the existing recovery-test workflow.

## Permanent deletion and footer update — 27 December 2026

Owner-only GET /admin/delete/ displays a review form; deletion requires POST, native CSRF validation, the current saved version, the typed item name and an explicit acknowledgement. Record and nested-entry changes are transactional. Record deletion removes its content/history and stores a minimal deletion marker; markers prevent source-page fallback and seed reimport. Profile, village, photo and attachment removals purge matching entries from draft/live/history snapshots. Original uploads remain separate; no recursive media deletion is performed. An individual validated backup ZIP can be removed through a separate confirmed action.

The copyright is rendered server-side with Asia/Kathmandu time and refreshed client-side on page load. Footer branding is configured in src/site.json; the static reference builder uses the same fields. The approved user logo is copied unchanged into public/assets/branding/.

Validation: 14 isolated deletion/year groups, 15 leadership groups and 11 service-area groups passed with working content unchanged. Public checks passed 23 routes, 30 detail pages and 173 resources. Static build/check passed 23 routes and 1,158 files with zero errors/warnings. Desktop/mobile footer and real-item review/cancel were checked in the browser; no real item was deleted.


## Current security and production preparation — 28 December 2026

The official stable CMS core has been repinned to commit 79f3ad8a3568e3dc8b4e6b196740e58655ad41f5 (version 3.0.262). Shared request protection is in app/RequestGate.php and app/Security.php. The original development entry point delegates to this gate; it remains local-only. Production entry-point/configuration templates and a local scaffold builder are now available; they are unconfigured and have not been tested on Hostinger. See SECURITY-REVIEW.md and PRODUCTION-STAGING.md. These supersede earlier statements that production entry points were wholly absent, but actual private staging/provisioning/migration remains outstanding.

At that earlier review, administrator 2FA was not configured; login throttling was active. The subsequent preparation below supersedes the module-installation status. No account credential, role, hosting, DNS or remote-repository change was performed. The latest recovery test restored 284 records and verified 1,980 files with the main content unchanged.


## SEO and authenticator preparation — 28 December 2026

Seo.php/SeoAdmin.php provide optional owner metadata drafts/live settings in separate settings records, keyed by canonical route. Default metadata is source-controlled in content/seo.json; current owner overrides belong to the private content recovery/migration, not a source export. Sitemap eligibility tracks published, indexable canonical content; draft-only SEO records do not alter lastmod. Local sitemap is empty and production indexing remains false by default.

AccountSecurity.php integrates the official TfaTotp module with native login, owner authorization, CSRF, recent password confirmation and an eight-hour global owner-session maximum. Remembered-browser bypass is disabled. Native idle timeout remains two hours. Module/schema installation preserved account passwords/roles and main content; enrollment has not been performed for the actual owner. PHP sodium is enabled locally and required in production. A fresh private CMS needs the pinned module/schema installer run by an authorized administrator; installation does not enroll users. Do not use initialization scripts on this working site.

Reproducible checks: check-seo.php (17 groups), check-seo-http.mjs (60 pages), check-authenticator.php (11 unsaved fixture groups), check-session-expiry.php (separate CLI session), check-security-http.mjs (239 requests), and check-production.php (12 preparation groups). These run with the established runtime and private test stores; no owner password reset or real business publishing/deletion is needed. Private results are under .local/seo-review and .local/security-review.

The owner must personally enroll and test a real fresh MFA login/recovery on staging. Read the three current SEO/security/launch reports before any hosting work.
