# Photo slideshow owner controls

Date: 27 December 2026. Local preview only.

## Result

Two no-code photo editors are available from **Dashboard → Photo sliders**:

- [Homepage slider](http://127.0.0.1:17868/admin/slideshows/home/): existing four project/event photographs, shared by / and /home/.
- [At a Glance photo slider](http://127.0.0.1:17868/admin/slideshows/at-a-glance/): existing three mountain photographs, shared by /at-a-glance/ and /world-highest-hydro-electricity/.

Owners can add or replace photographs, reorder entries, add captions and screen-reader descriptions, choose frame filling or whole-photo display, hide photos, remove entries from a version, save drafts, preview privately, publish and recover earlier versions. The existing colours, fonts, layout, slideshow controls and seven original photographs are preserved. Removal is reversible; original files are not deleted.

## Implementation and preservation

A private source/content checkpoint is held under .local/checkpoints/slideshow-admin-before/. Two slideshow records were initialized from the existing approved image metadata. The migration verified that all previously saved records remained unchanged and reads no original PDF or WordPress code. New photo uploads use the existing validated, re-encoded image pipeline.

Main files: app/Slideshow.php, app/SlideshowAdmin.php, app/PublicSite.php, app/Admin.php, app/http.php, app/Repository.php, app/DocumentAccess.php, content/slideshows-seed.json and public/assets/slideshow-admin.js. Small style additions are in admin.css and visual-tidy.css.

## Verification

- PHP syntax checks and the slideshow editor JavaScript syntax check passed.
- 21 isolated slideshow verification groups passed, covering original image preservation, private drafts, owner preview/editor markup, publication, hiding, reordering, safe asset binding, reversible removal, recovery, caption escaping, whole-photo fit, single-photo controls and invalid/empty publication rejection.
- All 40 existing isolated profile, service-area and permanent-deletion/year checks passed. Working content was unchanged by the tests.
- All four public route aliases returned 200 with the expected 4/4/3/3 photo counts. All 24 image references encountered on these pages returned an image response.
- Guest access to the slideshow index/editors and guest POST to the save route were redirected to login.
- Browser checks verified previous/next/pause controls and photo loading for both public sliders, including 375-pixel mobile views without horizontal overflow.

The browser owner session was logged out. A real owner upload/save/publish walkthrough remains an acceptance check after the owner signs in; isolated tests do not replace that walkthrough. The existing upload pipeline was reused and no real website photograph was replaced during verification.

## Owner instructions and deployment

See OWNER-GUIDE.md, “Update the homepage and At a Glance photo sliders.” Use the computer dashboard, not the visitor-only Wi-Fi link. No passwords were reset, and there were no Hostinger, DNS or remote GitHub changes. The earlier broader document-access final report and production HTTPS/security checks remain separate outstanding work; this report does not certify the website free of malware or ready for public hosting.
