# Amadablam Hydro — administrator security report

Date: 28 December 2026, Nepal time. Local rebuild only; no hosting, DNS, external account or production credential changes.

## Decision

**The local protections passed the scoped tests. Public launch remains blocked by owner authenticator enrollment, clean hosting provisioning, secure migration, real staging tests and the previous domain warning review.** No newly confirmed backdoor was identified by this work. This is not a guarantee of complete malware clearance or future immunity.

The website remains PHP/ProcessWire, without a WordPress runtime. Existing dashboard features, document restrictions, design and business content were preserved. A private source checkpoint preceded changes. No real business item was published, archived or deleted for testing. No user password or role was changed.

## Findings and changes

| Finding | Risk | Current status |
| --- | --- | --- |
| Owner two-factor authentication absent | High before launch | Official TfaTotp installed and secure enrollment prepared. **Not enrolled or active for the owner yet.** |
| Technical administrative account also exists | High before launch | Expected `owner` and `system-admin` accounts were identified in the earlier local review. No account was removed or role changed. Review retention, independently protected credentials and MFA for every retained privileged account on staging. |
| Development HTTP preview | High if exposed as production | Kept working locally. Production template requires HTTPS, secure session configuration and private roots; actual hosting behavior unverified. Do not enter production secrets over the phone's HTTP preview. |
| Session duration | Defense in depth | Added eight-hour absolute owner-session maximum, in addition to configured two-hour idle expiry. Limit applies before protected API and page dispatch. |
| Authenticator enrollment is a sensitive change | High if unprotected | Requires owner authorization, POST, native CSRF and recent current-password confirmation. Enrollment window is five minutes; repeated confirmation failures are bounded. |
| Public/private boundaries | High | Existing server-side checks retained; 239 HTTP requests passed. Private originals, drafts, backups, source and native CMS routes are not made public by SEO. |
| Hosting incident and browser warning | High, unresolved | Actual hosting account and Google Security Issues state not accessed. A local clean rebuild does not clear the old domain's warning. |

## Authenticator implementation

Uses the official first-party [TfaTotp module](https://processwire.com/modules/tfa-totp/), pinned at commit `60cdb1db8ffc1e5cf153ef467ea5ae4b15e6ee35`, module version 5. Source is in `vendor/TfaTotp`; provenance is in `app/tfa-lock.json`. Native ProcessWire login and the module handle code generation, verification and encrypted settings. No new cryptographic algorithm was implemented. The QR provider runs locally; secrets are not sent to an external QR service. The local sodium extension was enabled and is required by the production preparation.

The normal login uses native ProcessLogin/2FA handling. Remembered-browser bypass is disabled (`tfaRememberDays=0`). Enrollment remains opt-in to avoid locking out the actual owner during preparation. The account-status screen does not generate a secret. No real owner QR code, authenticator secret, recovery code or password was captured or placed in reports/GitHub. Installation preserved passwords, roles and working content; it added the native module/schema only. [ProcessWire two-factor documentation](https://processwire.com/docs/security/two-factor-authentication/).

The confirmation form requires the current password; five failed confirmations trigger a fifteen-minute session-level limit, with a minimum interval between attempts. This complements native login throttling; it is not a substitute for hosting-wide rate limits. There is no public authenticator-reset, registration or deployment-time owner-setup endpoint. Existing local first-use setup remains closed once configured, and is disabled in deployment mode.

## Owner steps — complete personally

1. Open `http://127.0.0.1:17868/admin/` on this computer and sign in using your saved owner password. Do not send it in chat.
2. Choose **Account security** (`/admin/security/`). It should say **Prepared — enrollment still required**.
3. Enter your current password yourself. Scan the private QR code using your authenticator app and enter the current code within the setup window.
4. Confirm the status changes to **Enabled for your account**. Protect the authenticator app's own recovery/backup process before ending the session.
5. In a separate private browser window, test a fresh sign-in with your password and authenticator code while keeping the existing session available. Confirm logout and another fresh login. Complete the same real workflow on private HTTPS staging before launch.

This module does not issue a separate set of backup codes. Do not assume codes exist. If you lose your authenticator, use the established company/hosting administrator recovery procedure after identity verification. Recovery should use protected server access and the module's documented administration procedure, revoke affected sessions and re-enroll securely. No public password-only or emailed-secret bypass has been added. The content recovery ZIP excludes authentication credentials and cannot by itself restore administrator access; protect those separately.

## Retained protections and limitations

- Dashboard and editing routes, APIs, uploads, publication, archive, restoration, deletion, backups, revisions and private originals require server-side owner authorization. A visitor may see a sign-in screen; that does not grant dashboard access. Admin links remain absent from public navigation.
- State changes retain native CSRF checks, POST requirements, stale-version checks and existing typed deletion confirmations. No real permanent deletion was performed.
- Image/PDF validation, size/type limits, rich-text purification and private upload storage remain in place. Public viewing copies can still be saved or captured. Held originals were not released or reparsed for this task.
- Production safeguards require approved hosts, private paths outside `public_html`, disabled debug/setup behavior and HTTPS. HttpOnly/SameSite/secure-cookie settings must be confirmed on the actual server; local HTTP deliberately cannot use Secure cookies.
- Native login/session renewal, CSRF and login throttling remain the established implementation. Real owner fresh-login/MFA/recovery and production session revocation workflows are still pending; isolated tests do not certify the owner's final hosting account.
- Earlier core verification found all 2,441 files matching the official pinned ProcessWire core. Earlier npm advisory checks reported zero known vulnerabilities for that dependency set. Neither establishes the safety of all PHP, uploaded documents, hosting accounts or future updates. See [SECURITY-REVIEW.md](SECURITY-REVIEW.md) for that review's scope and dated evidence.

## Verification

Eleven authenticator groups used unsaved in-memory fixtures: native enabled-state behavior, valid/invalid/reused codes, no remembered-browser bypass, status without secret generation, recent-password requirement, guest/insufficient-permission rejection, CSRF denial and unchanged owner/content. A separate CLI session simulated nine hours of age and verified logout/redirect before a protected document API; real browser sessions were not changed.

The 239-request guest security run passed, including 91 nonpublic manifest denials, 93 view-only download denials and the one approved derived vacancy-PDF download. Seventeen SEO lifecycle groups proved drafts/private images cannot leak via metadata or sitemap. Existing 81 content groups and calendar verification passed. Twelve offline production groups passed, including explicit indexing approval and host restrictions. These are scoped functional/security checks, not an independent penetration test.

New security files are `app/AccountSecurity.php`, `app/tfa-lock.json`, `vendor/TfaTotp`, installer and fixture tests; integration changes are in `app/http.php`, `Admin.php`, `Production.php`, setup/build scripts and deployment examples. SEO implementation is described separately in [SEO-AUDIT-AND-IMPLEMENTATION.md](SEO-AUDIT-AND-IMPLEMENTATION.md).

Do not deploy the old static `dist/`, recovery checkout history or `.local/` directory. Follow [LAUNCH-CHECKLIST.md](LAUNCH-CHECKLIST.md) for the remaining real-hosting and owner actions.


## Subsequent private source publication

The checked source-only repository was later pushed to private GitHub. See GITHUB-SOURCE-STATUS.md for the verified repository and exclusions. Earlier no-push statements above describe this report's original review period. No Hostinger deployment, content migration or public indexing was performed by the GitHub publication.
