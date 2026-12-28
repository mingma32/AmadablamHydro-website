# Content archive, restore, deletion and Company Notices update

Date: 27 December 2026. Local project only.

## Result

The dashboard lists now expose Edit, Archive and Delete permanently for saved monthly, quarterly and annual reports, Company Notices, News, Vacancies, Project progress, IPO information, Media highlights and Gallery albums. Archived views offer Restore from archive and Delete permanently. Appropriate ordinary pages use the same controls; core settings, homepage/managed section containers, leadership containers and complete slider containers remain protected.

Dedicated profile and village editors retain visibility controls and typed permanent deletion. Slider photo entries now also support permanent deletion with typed confirmation, while the last published slider image is protected. Reversible hide/remove-from-version controls remain available. New unsaved entries must first be saved before archive/delete actions are shown.

Archive preserves the published version, draft and revisions. Restore returns the prior published version without publishing pending draft edits; never-published items return to draft. Archived ordinary page links are hidden and reappear after restoration. Archive/restore requests require owner authentication, POST, CSRF validation and the current saved version.

Permanent deletion opens a review screen, requires the exact item name and confirmation checkbox, and removes the selected record or entry from applicable revisions. Original uploaded files and separate recovery archives remain retained, protecting shared uses. This is not physical deletion of original media.

## Procurement consolidation

The separate Procurement dashboard tile has been removed. Company Notices now manages both existing notice and procurement records, including archived entries. Existing IDs, attachments, versions and public URLs are preserved. Old section and creation links redirect to Company Notices; the old creation link preselects Tender/bidding documents. New procurement notices are company notices using that purpose. No content migration or deletion was needed. The owner browser showed all six existing current company/procurement notices together.

## Verification

- 20 new isolated lifecycle verification groups passed: archive/restore across all eleven managed content types, draft-only privacy, stale-version rejection, protected containers, ordinary-page navigation, combined Company Notices, slider history purging and last-photo protection.
- All 61 existing slideshow, permanent deletion, leadership and service-area regression groups passed. Tests verified the working records were unchanged.
- Seven affected public pages returned 200. Guest POST to the new restore endpoint was redirected to login.
- Signed-in browser checks verified list controls for gallery albums, Media highlights, Vacancies and Company Notices; archived notices displayed Restore from archive. Old Procurement links redirected correctly and preselected the tender purpose.
- Deletion review screens were opened for a gallery album and a slider entry, then canceled without submitting. No real saved content was archived, restored or deleted by this implementation.
- PHP syntax and whitespace checks passed.

Private source checkpoint: .local/checkpoints/content-lifecycle-before/. Updated source-only local export excludes private uploads, runtime, credentials and database backups. No Hostinger, DNS or remote GitHub changes occurred. See OWNER-GUIDE.md for the current owner workflow.
