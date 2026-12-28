# Owner dashboard — implementation status and decision

**Status: not implemented. No administrator login or publishing dashboard is available yet.**

The owner confirmed on 26 December 2026 that the Hostinger plan is not known. The project instructions require confirming hosting capabilities before choosing the backend. Public page design and the document viewing interface are independent of that decision and have been developed locally. Nothing is deployed.

## Recommended direction to verify

For a confirmed PHP/MySQL hosting environment, evaluate **ProcessWire** as the first option: its core supplies established content administration, custom fields, files/images and publication controls without WordPress. Its [official requirements](https://processwire.com/docs/start/install/new/) include PHP, MySQL/MariaDB and suitable web-server rewrite support. It is [free and open source](https://processwire.com/about/license/); no paid extension or subscription has been purchased or selected. This is a recommendation, not a completed installation or a claim that the owner's actual account meets the requirements.

If the actual plan is intended for a Node.js application, evaluate an appropriate maintained CMS instead of adding a PHP dependency without confirmation. Hostinger publishes [Node.js deployment guidance](https://www.hostinger.com/support/how-to-deploy-a-nodejs-website-in-hostinger/) and [runtime limits](https://www.hostinger.com/support/hostinger-node-js-limits-for-web-and-cloud-plans/), but public documentation does not establish what is enabled in this particular account.

No hosting management connector is currently available in this session. The directory search found Hostinger Mail only, which does not supply hosting-plan information. The next input needed is the actual hosting plan name and whether its intended website type is PHP/HTML or Node.js. No credentials need to be pasted into chat.

## Required data model

| Content type | Required fields |
| --- | --- |
| Reports | Title, category: monthly/quarterly/annual, report month/year, publication date, description, approved attachment, status, revision history |
| Notices/news | Title, category, exact supplied date, body, optional attachments, pin flag, status, revision history |
| Project progress | Title, date, description, project reference, photos, optional supporting documents, status |
| Gallery | Album title, description, ordered images, individual captions/alt text, status |
| Ordinary pages | Existing route, title, editable sections, metadata, status and revisions |
| Company settings | Existing logo, contacts, hours, social profiles and navigation labels |

Dates supplied in the Nepali calendar must retain their original text and calendar designation. Store a separate machine-sortable Gregorian date only when known and verified; do not silently convert or infer dates from upload folders.

## Required publishing workflow

Owner signs in, creates or edits content, uploads approved files, saves a draft, previews it privately and publishes it. Public report/year filters and homepage updates read only published records. Archived, draft and deleted records must not appear through direct URLs, APIs, search or attachment endpoints. Keep recoverable revisions and an archive workflow instead of irreversible deletion as the default.

The administrator must be able to complete this workflow without editing files, configuration or Git commands. All acceptance workflows still need to be implemented and tested against the selected CMS.

## Private originals and public previews

The current static preview uses approved PDFs as the source for a custom browser viewer. It removes download and print controls from that interface, but the source PDF and image files remain retrievable by visitors. **This is not private-original enforcement.**

The completed CMS must store originals and unpublished attachments outside the public document root or behind enforced access checks. Where originals should remain private, generate separate public viewing derivatives using maintained tooling supported by the confirmed hosting plan. Never send documents to an outside conversion service without approval. Verify PDF/image processing capability and resource limits before promising automatic conversion. Keep owner backups and originals out of the public site and Git source repository.

Screenshots and copying of published visible content cannot be completely prevented. Do not label the viewer as DRM or absolute copy protection. Existing six held encrypted documents remain excluded. The one PowerPoint presentation still needs an approved browser-readable derivative; no external conversion has been performed.

## Authentication, uploads and maintenance

Use the selected CMS's established administrator authentication, session and CSRF mechanisms, appropriate owner/editor roles and maintained validation/sanitization features. Validate actual file types, sizes and dimensions; disallow executable uploads. Enforce draft/private access on the server rather than hiding links. Include dependency updates, activity review and recovery procedures in owner documentation. Do not implement a custom password or cryptographic scheme.

## Backup and restore acceptance

Back up content records/database, private originals, public derivatives and the application configuration separately from source code. Keep secrets in protected backup storage. Before launch, perform a restore into an isolated local/staging instance and verify content counts, document access, image captions and administrator access. The owner guide must describe the actual backup/restore controls, not hypothetical buttons.

## Remaining acceptance work

- Install and configure the compatible CMS locally after the hosting decision.
- Migrate historical content and media with provenance and explicit publication status.
- Test login/logout, report upload/preview/publication/edit/archive and revision recovery.
- Test notices, progress, gallery and ordinary-page editing.
- Test access denial for visitors, drafts and private originals.
- Configure and test real contact delivery; the present form prepares an email draft only.
- Complete owner instructions using the real dashboard labels.
- Confirm private GitHub access and hosting staging details; publish only after explicit approval.
