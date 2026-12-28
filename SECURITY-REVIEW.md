# Amadablam Hydro — local security review and hosting readiness

Date: **28 December 2026, Nepal time**. Scope: the current standalone rebuild in `C:\Users\Mingma\Amadablam-Hydro-Standalone`, its fresh local CMS, current main content, private storage and source-only export. Live hosting and the original hacked WordPress installation were not connected to or executed.

**Result: tested local protections passed; public deployment is not ready yet.** No confirmed web shell or backdoor was identified by the checks below. This is a scoped review, not a guarantee that every asset is malware-free or that future compromise is impossible.

## Executive summary

The current application runs without WordPress, using PHP 8.4.29 and ProcessWire 3.0.262. The installed core initially matched its official pinned source after Windows line-ending normalization. Five core files differed from the newer official stable commit under the same version number. The runtime was updated to that official stable commit and all **2,441 core files now match it byte for byte**, with no missing or extra core files.

The local review verified document access, protected private paths, administrator authorization boundaries, rich-text purification, local media storage, dependencies and content recovery. Production staging templates were added, but the actual hosting plan, TLS/rewrite configuration, migration and account recovery remain outside this completed local scope.

No existing business content was published, archived or deleted by the tests. Owner passwords and account roles were not changed. The website's design, images and branding were preserved. Original uploads and recovery archives remain separate and private.

## Findings and actions

| Finding | Risk | Evidence and status |
| --- | --- | --- |
| Newer official stable core changes available under the installed version number | Medium preventive maintenance | Updated from commit `d55d6db6dc11be2e65babcc0eabe2818878799c3` to `79f3ad8a3568e3dc8b4e6b196740e58655ad41f5`. Version remains 3.0.262. The official comparison found five substantive file differences; final comparison is exact for all 2,441 files. **Completed.** |
| Administrator two-factor authentication absent | High before public launch | Login throttling is installed, but neither TOTP/email 2FA nor owner 2FA is configured. The expected `owner` and technical `system-admin` accounts both have administrative capabilities. Both need a reviewed production access/recovery arrangement and 2FA where retained. **Open.** |
| Development HTTP/session configuration unsuitable for public use | High if deployed unchanged | The local preview uses HTTP and `sessionCookieSecure=false`; this is a local development setting. New production code requires HTTPS and rejects debug/insecure-session configuration before session creation. Actual hosting TLS/cookies remain unverified. **Local production safeguards prepared; staging verification open.** |
| Old README said to upload `dist/` and described a static site without an admin dashboard | High operational risk if followed | Instructions contradicted the current PHP/CMS/private-original architecture. Replaced with current local operations and staging instructions. `dist/` remains an older static reference. **Corrected.** |
| Real Hostinger environment, migration, account compromise history and domain warning not verified | High launch blockers | No hosting access, DNS, production credentials, server jobs, live files or Google account state were inspected or changed. **Open.** |
| Private path comparison needed to respect filesystem case rules | Defense in depth | Shared path checks now use case-sensitive comparisons on Linux and case-insensitive comparisons on Windows, plus real-path public/private separation checks. Local traversal-denial tests passed. **Completed.** |
| Document antivirus/content clearance is incomplete | Unverified, not a confirmed infection | Private/held documents were not executed or reparsed as part of this review. Antivirus status is enabled, but no new complete antivirus scan or cloud sample submission was performed. Zero prior detections does not establish safety. **Keep held originals private and review before any new release.** |

The five core files updated were `wire/core/PagesEditor.php`, `wire/modules/Fieldtype/FieldtypePage.module`, `wire/modules/Process/ProcessPageAdd/ProcessPageAdd.module`, `wire/modules/Process/ProcessPageEdit/ProcessPageEdit.module` and `wire/modules/Process/ProcessPageList/ProcessPageListActions.php`. These were official-source differences, not evidence that the local files were hacked.

## Verified local protections

- **Official CMS integrity:** all 2,441 runtime core files match the current pinned official stable archive exactly. No unknown site modules were found; the site/modules directory contained only its README. Forty public official advisory records were reviewed against fixed-version information. The core update uses current stable source; advisory checks are time-limited information, not proof against undisclosed vulnerabilities.
- **Dependencies:** npm audit reported zero known vulnerabilities for the installed pinned npm set. All 204 checked Trix/PDF.js runtime files matched the installed pinned packages. These results do not cover every PHP/server/browser component.
- **Application/static inspection:** no matches for the checked dynamic-evaluation, encoded-PHP execution or shell-execution call patterns in custom application PHP. No active SVG-script patterns or remote stylesheet references were found in the 119 inspected JavaScript/CSS/SVG source assets. Pattern checks can miss other malicious techniques.
- **Rendered output:** 59 current public pages and published update detail pages were inspected. No inline executable script, inline event-handler, active-content URL or external script/stylesheet dependency was identified by the inspection. Visible external destinations were company/social/government links, the owner-approved footer promotion and Google Maps. Canonical links to the company domain are metadata rather than a third-party script.
- **Private storage:** 6,079 files were inventoried after recovery testing, with no unexpected executable-extension files. The 185 main assets comprise 148 images, 36 PDFs and one presentation. Ninety-four assets have approved public viewing/download copies; 91 are non-public under current policy, including unused assets. Non-public does not mean malicious.
- **Document authorization:** 94 public manifests were checked for unnecessary original/private-storage information. All 91 non-public asset manifests were denied to guests. All 93 view-only assets were denied by the download endpoint. One approved vacancy viewing-copy PDF was downloadable as intended. Media-highlight extracted text remained absent from public manifests.
- **Access boundaries:** guest requests to originals, private configuration, backups, drafts and native CMS/core paths were denied or sent to login. Guest POSTs could not save/archive/delete content. Existing owner-only mutation handlers retain POST and native CSRF checks. Rich-text purification removed the tested script/event/unsafe-link inputs. A full independent penetration test was not performed.
- **Headers/routing:** 233 local security HTTP requests passed with no failures, covering the above denials, unsupported methods and relevant security headers. The shared gate now applies protections to cached media and static assets as well as normal pages.
- **Recovery:** a newly created private recovery archive restored **284 main content records** into a separate unpublished test store and verified **1,980 files**. The main records were unchanged. The archive is about 799 MB and remains private. Full disaster recovery still requires matching application/CMS source and separately held hosting credentials.
- **Source export:** no forbidden private documents, database/archive files, credentials-file paths or storage/runtime directories were found in the source-only export. Both local repositories have zero configured remotes. Current code/documentation are synchronized to the existing source-only export; no external upload or GitHub push occurred.

## Regression checks after the update

| Check | Result |
| --- | --- |
| Content lifecycle | 20 groups passed |
| Photo sliders | 21 groups passed |
| Board/management profiles | 15 groups passed |
| Service area/villages | 11 groups passed |
| Permanent deletion/year behavior | 14 groups passed |
| Calendar/editor preservation | 17 groups passed; PHP/JavaScript agree across 44,562 date pairs |
| Production preparation | 11 groups passed; 2,861 staging-package files verified |
| Public resources | 23 routes, 8 discovered detail pages and 176 resources; no failures |
| Complete rendered page inspection | 59 current public pages/details; no flagged active-content patterns |
| Guest/private-access HTTP checks | 233 requests; no failures |
| Owner browser smoke check | Existing signed-in dashboard, Company Notices editor, date controls and rich-text toolbar loaded; media-highlight viewer navigated from page 1 to page 2 without a Read page text control; no browser errors observed |
| Syntax and recovery | Application PHP syntax checks passed; complete private recovery test passed |

Browser smoke checks did not upload or publish business content. An actual owner upload/save/preview/publish exercise on the final staging environment is still required. The local test stores and restore copies are unpublished and separate from the main content; they are not part of the source export or staging scaffold.

## Production preparation completed

Added `app/Security.php`, `app/RequestGate.php`, `app/Production.php`, public front-controller/rewrite templates and private configuration examples under `deployment/`. Production mode rejects unapproved hosts, requires HTTPS, checks runtime requirements and private-directory separation, blocks owner web setup and preserves noindex. Its configuration checks run before session creation.

The local scaffold has only `index.php` as executable PHP in the public folder, reviewed static assets and a sibling private application/core structure. It contains no active credentials, current CMS database/configuration or uploaded originals. It intentionally remains unconfigured and returns maintenance status until properly provisioned. It is **not ready for upload**. See [PRODUCTION-STAGING.md](PRODUCTION-STAGING.md).

## Remaining launch requirements

1. **Confirm the Hostinger plan and clean staging environment.** Verify PHP/extensions, database, rewrite rules, private paths, disk space and upload limits. These cannot be certified from local development.
2. **Secure accounts from a clean device.** Review and replace credentials associated with the old incident; revoke unknown access/sessions and review scheduled jobs and file-transfer accounts. Enable Hostinger/email/GitHub 2FA and provision website-admin 2FA. The owner must control password and authenticator enrollment; do not send these secrets in chat.
3. **Provision and test private staging.** Use fresh production credentials and a clean CMS schema, migrate current content/media separately, verify real TLS/cookies/permissions/rewrites and exercise the owner's workflows. Do not reuse the old WordPress runtime or database.
4. **Resolve the previous domain warning.** Inspect Google Search Console Security Issues and follow the applicable review process after underlying cleanup. Rebuilding locally does not remove a live-domain warning.
5. **Complete document/content clearance.** Keep held/unreviewed originals private; review before changing access. Recheck business facts and unreliable external links. RTI and email-draft behavior remain intentional content/function limits.
6. **Establish ongoing operation.** Schedule updates, protected off-host backups, tested recovery, login/error/file-change monitoring and an incident response procedure. Security requires maintenance after launch.

Only after these requirements and the staging review pass should public deployment/indexing be considered. No claim of “hacker-proof,” comprehensive malware clearance, live account cleanup or live-host readiness is made.

## Evidence and sources

Detailed test outputs are private under `.local/security-review/` and the existing `.local/*-check.json` files. They are not web-accessible and are excluded from source control. Reproducible inspection scripts include `audit-local.php`, `verify-cms-core.php`, `check-security-http.mjs`, `inspect-rendered-security.mjs` and `check-production.php`; run them with the fresh local PHP configuration and current local preview. Do not run historical reference-import or original-document parsing scripts as a security repair.

Official references: [current pinned ProcessWire source](https://github.com/processwire/processwire/tree/79f3ad8a3568e3dc8b4e6b196740e58655ad41f5), [ProcessWire advisories](https://github.com/processwire/processwire/security/advisories), [two-factor authentication](https://processwire.com/docs/security/two-factor-authentication/), [OWASP upload guidance](https://cheatsheetseries.owasp.org/cheatsheets/File_Upload_Cheat_Sheet.html), [Hostinger incident recovery](https://www.hostinger.com/support/1583390-what-to-do-if-your-account-or-site-has-been-hacked-at-hostinger/) and [Google Security Issues guidance](https://support.google.com/webmasters/answer/9044101).


## Subsequent update — SEO and MFA preparation

See ADMIN-SECURITY-REPORT.md for the later official TfaTotp installation and protected enrollment workflow, and SEO-AUDIT-AND-IMPLEMENTATION.md for indexing/sitemap changes. The module is now prepared, but actual owner enrollment and staging verification remain pending. The earlier finding that no module was installed is historical; its owner-enrollment/public-launch blocker remains open. No password/role or live hosting change occurred.
