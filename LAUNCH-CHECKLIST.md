# Amadablam Hydro — launch checklist

Date: 28 December 2026, Nepal time. **Nothing has been deployed or enabled for public indexing.**

## Current stage

| Stage | Decision |
| --- | --- |
| Local website | Scoped public, SEO, access-control and content tests passed. Continue local editing. |
| Private staging | Unconfigured local package prepared and manifest checked. Actual server provisioning, migration, HTTPS and owner workflows pending. |
| Public launch | Not ready; complete the gates below and obtain explicit launch approval. |

## Owner actions first

- [ ] Sign in on this computer, open **Account security**, personally enroll an authenticator, protect its recovery and test a fresh login. Repeat for retained production administrators, including review of the technical superuser. Never share secrets in chat.
- [ ] Approve project facts: elevation reference/date, electrical versus mechanical capacity, household/connections and village totals. Review seven local article drafts before publishing any.
- [ ] Confirm current notices/documents, held originals, RTI Coming soon and the contact form's email-draft behavior are suitable for launch. Distinguish the two historical Share Call Notice titles if appropriate.

## Clean Hostinger staging

- [ ] Confirm the actual plan supports this PHP CMS: PHP 8.4+, PDO MySQL, GD, fileinfo, mbstring, DOM/XML, intl, ZIP and sodium; database/schema tools, rewrites, private writable directories, upload limits and enough disk/backup space. No Vercel configuration or provider move is assumed.
- [ ] Use a clean private staging hostname/database with HTTPS and a hosting access/password gate. Keep `indexingApproved` false. Noindex and robots alone do not make staging private.
- [ ] Provision fresh CMS configuration/schema and the pinned official core/module. Keep application, configuration, originals, logs, sessions and backups outside `public_html`; expose only the front controller and reviewed assets.
- [ ] Migrate the **current** CMS content, drafts, revisions, originals and viewing copies privately, separate from Git. Exclude QA stores. Verify checksums and regenerate permission indexes. Do not reimport obsolete reference seed or execute the hacked WordPress installation.
- [ ] Set fresh production credentials/salts and reviewed administrator access. Protect Hostinger, company email and GitHub accounts with MFA. Review old access, unknown accounts/jobs/files and revoke compromised credentials/sessions through authorized incident recovery.
- [ ] Verify real TLS redirects, approved-host handling, proxy configuration, Secure/HttpOnly/SameSite cookies, session expiry/logout, generic errors, CSP, rewrite rules and denial of private/direct/native CMS paths. The local PHP server cannot certify Apache/LiteSpeed or hosting-level headers.
- [ ] Personally test upload → draft → preview → publish, archive/restore, controlled deletion with disposable content, BS/AD conversion, reports, notices, profiles, galleries, sliders, map/villages, backup creation and isolated restore on staging. Confirm original/private and approved-view/download policies.
- [ ] Enable scheduled protected database/content/media backups and an off-host encrypted copy. Test full restore and separately protected account recovery. The earlier local content archive was about 799 MB; allow space for copies/revisions and enforce retention.
- [ ] Recheck Ministry, Department of Electricity Development and Janatako Jalavidhyut links; retest key public pages, mobile layout and production performance. Full WCAG and production Core Web Vitals remain unverified.

## Source repository

- [x] Source-only export pushed to [private GitHub](https://github.com/mingma32/amadablamhydro), with main commit verified remotely. Excluded originals, DB, runtime, credentials, sessions, backups and recovery-checkout Git history. See GITHUB-SOURCE-STATUS.md. Source alone is not a content/database backup.

## Domain warning and SEO launch — separate approval required

- [ ] In the correct Search Console property for `amadablamhydro.com.np`, have the owner verify ownership. DNS changes or account sign-in require the owner's participation/authorization.
- [ ] Review **Security Issues** and the previous dangerous-site warning. Fix the actual reported causes across hosting/domain first, then request review when appropriate. Local tests do not clear Google's warning. [Google Security Issues guidance](https://support.google.com/webmasters/answer/9044101).
- [ ] Obtain final approval for public deployment and indexing. Only then set private production `indexingApproved` to true on the approved production host, reconcile hosting/CDN/page/header rules and verify public routes can be crawled while private resources remain authenticated.
- [ ] Inspect `https://amadablamhydro.com.np/robots.txt` and `/sitemap.xml`, canonical URLs, eligible pages, HTTPS and structured data on the real host. Submit the sitemap through Search Console, inspect important URLs, then monitor indexing/security and queries, impressions, clicks and CTR. No verification, submission, review request or indexing has occurred in this task. [Google sitemap guidance](https://developers.google.com/search/docs/crawling-indexing/sitemaps/build-sitemap).

Read [SEO-AUDIT-AND-IMPLEMENTATION.md](SEO-AUDIT-AND-IMPLEMENTATION.md), [ADMIN-SECURITY-REPORT.md](ADMIN-SECURITY-REPORT.md) and [PRODUCTION-STAGING.md](PRODUCTION-STAGING.md). No first-page ranking, guaranteed indexing or hacker-proof result is promised.
