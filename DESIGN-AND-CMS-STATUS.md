# Amadablam Hydro — design and content-management status

**Date:** 26 December 2026  
**Overall status: incomplete — public design and viewer work progressed; owner dashboard awaits hosting confirmation.**

This is the current status report. `STANDALONE-REBUILD-REPORT.md` records the earlier first reconstruction and should not be treated as acceptance of the later administrator-dashboard requirements.

## Changes completed locally

- Redesigned all 24 original routes with compact branding/navigation, a navy/white/cyan palette, consistent typography, page banners and responsive layouts.
- Reworked the homepage around supplied Himalayan photography, project information, report/news navigation, the original village map, FAQ and services. Preserved original company-event photographs in an additional gallery.
- Created consistent leadership cards, document cards and report-year filters. Monthly reports sort by the reporting month/year stated in their titles, newest first. Unspecified dates are not invented.
- Added a locally hosted [Mozilla PDF.js](https://mozilla.github.io/pdf.js/examples/) viewer with page navigation, zoom, mobile fit-width display and an optional page-text panel. Download and print controls are absent from the website viewer.
- Routed image notices through the image viewer, with navigation and expanded viewing. Replaced image links with buttons to provide the correct interaction semantics.
- Kept the contact form's explicit email-draft behaviour. No automatic delivery has been configured or claimed.
- Preserved the recovered WordPress installation and original archives separately. No WordPress code was executed or installed during these changes. No live hosting, DNS or production files were changed.

## Checks performed

| Check | Observed result |
| --- | --- |
| Static output checks | Passed: all 24 routes; no missing route/asset links, unexpected scripts, unsafe inline event attributes or prohibited executable/private-file patterns detected by the configured checks |
| Desktop browser layout | All 24 routes checked at 1440 × 960; no observed page-width overflow or failures among loaded images |
| Mobile browser layout | All 24 routes checked at 390 × 844; no observed page-width overflow or failures among loaded images |
| Monthly reports | All 14 supplied entries preserved; 2025 year filter showed seven reports; ordering starts with July 2026 before filtering |
| PDF browser testing | August 2025 report: 40 pages detected, page 1 and page 2 rendered, zoom tested; July 2026 report: 34 pages detected, page 1 and page 2 rendered on mobile with no page-width overflow |
| PDF structural compatibility | All 30 approved PDFs opened and their first/last page text was parsed by the viewer library; this is not a visual review of every page or a malware certificate |
| Gallery/notice interactions | Album opening, next image, close, notice-image viewing and expanded viewer tested |
| Navigation/contact | Mobile submenu navigation and honest email-draft result tested; no email sent |
| Dependency audit | npm reported zero known vulnerabilities at this check |

The PDF parser emitted nonfatal font warnings for some legacy font instructions. Browser testing did not show errors for the sampled reports. More document-by-document visual review remains appropriate before publication.

## Important limits

**There is no real owner dashboard yet.** Login/logout, report uploads, draft publication, archiving, content revisions, gallery editing and automated homepage updates cannot be accepted or demonstrated until a CMS is implemented.

The owner answered that the Hostinger plan is not yet known. Their instructions require checking hosting compatibility before selecting the backend. [CMS-IMPLEMENTATION-PLAN.md](CMS-IMPLEMENTATION-PLAN.md) records the proposed model and decision needed. It recommends evaluating an established CMS instead of inventing an authentication system, but does not claim that one is installed.

**The viewing interface does not enforce private originals.** Approved source PDFs and images are still served by the static preview. Removing download/print controls does not make those files impossible to retrieve or copy. The CMS phase must implement private-original storage and separate public viewing derivatives where required and supported. Do not publish this static output as though that requirement were complete.

One PowerPoint presentation lacks a browser-readable derivative. Its viewer clearly says that the preview is unavailable and directs visitors to the company; no external conversion service was used. The six held encrypted PDFs remain excluded, and the Dole image remains unavailable.

The generic Instagram link is omitted from the redesigned public footer pending the company's actual profile URL. Supplied business information and original image/name pairings still require owner review.

The public design no longer loads inherited Elementor/plugin stylesheets or fonts, but their provenance copies remain in the source/public asset collection and generated output. Final release packaging should omit unused inherited resources and finish the applicable license review. The PDF.js distribution and its notices are included locally.

GitHub is not connected and no private remote repository has been created or pushed. The new work is saved locally on `codex/design-and-content-management`. The old hosting security state and Google/Chrome warning were not assessed or cleared by this work. No fresh antivirus scan was performed.

## Next required input and remaining work

Provide the actual Hostinger plan name and intended website type, or ask Hostinger support whether that account supports PHP/MySQL and/or a persistent Node.js application. No password or API key should be pasted into chat.

Then select and implement the compatible CMS, migrate content and private/public media storage, configure contact delivery, test the required owner workflows and a real backup restore, produce the final owner guide, connect private GitHub and prepare clean staging. Public deployment remains subject to explicit owner approval.
