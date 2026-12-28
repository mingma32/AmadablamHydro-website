# Amadablam Hydro — local CMS and design report

Date: 26 December 2026. Stage: local implementation and owner acceptance. **Not approved or ready for public deployment.**

## What is implemented

The original cyan design remains the public identity. The company name is smaller and stays on one line, partner logos are balanced with a wider UK mark, header sections share consistent alignment, dropdowns use clean chevrons and close on navigation, and Inter with a Nepali fallback provides consistent typography. The supplied office map is displayed separately above the pink contact cards. Mission/Vision keeps its existing hover colours with more readable text. Albums use a compact responsive grid.

The Home menu now links to `/`; `/home/` renders that same approved homepage with the slideshow, village map, services and FAQ. The historical alternate Home source remains preserved in the reference/history. About Us retains the owner-supplied introduction and five linked pages.

A working ProcessWire-based dashboard supports reports, notices, news, procurement, vacancies, project progress, approved IPO updates, gallery albums, selected page text and company details. Files and content persist in a new local database/private storage. Draft, live, archived and revision states are distinct. The dashboard supports attachment replacement, revision recovery, gallery captions/alternative text and position controls. Owner originals and backup archives are available only after login.

The migration imported 24 reviewed page records, 36 historical linked records, three albums and 14 album photographs. It prepared 133 photographs/images and 30 PDFs with 1,641 rendered viewing pages, plus one retained presentation awaiting a readable replacement. No publication dates were invented.

## Confirmed test results

| Check | Result and limits |
| --- | --- |
| Native owner authentication | Login, persistent session and logout passed HTTP tests using the private initial local credential |
| Publishing and revisions | PDF draft upload, owner preview, publish, subsequent draft edits, replacement, recovery and archive passed |
| Other sections | Notices, annual reports, progress, news, procurement, vacancies and IPO passed publication/archive tests |
| Albums | Upload, captions, alternative text, ordering fields and public visibility passed |
| Page/company editing | Ordinary text edits, revision restoration and company-details publication passed; About Us introduction and preserved links passed separate checks |
| Server protections | Guest draft/preview/view-copy denial, private-original denial, CSRF rejection, method restriction, MIME mismatch rejection and private/config-path denial passed |
| Public route/resources | 24 original routes, 36 detail pages and 175 local resource references passed with zero missing-resource failures |
| Static reference | 24 routes, 1,149 generated files; zero checker errors/warnings at the recorded run |
| Recovery | A 791,824,446-byte owner ZIP was extracted, all 1,944 files checked, and 240 records actually restored into a separate unpublished CMS store; working content remained unchanged |
| Browser interactions | Header/dropdown navigation, slideshow, village map including Dole placeholder, FAQ, album navigation, office map, and PDF navigation/zoom were exercised. The 432-page EIA viewer displayed pages 1 and 2 using protected viewing images |
| Dependencies | npm advisory audit returned zero reported vulnerabilities for the installed npm dependency set at the recorded check; this is not a general safety guarantee |

The full HTTP suite passed 18 acceptance groups, including rechecking draft/archive privacy after adding the published-media index. A separate editor check passed About Us draft privacy, publication, linked-page preservation and both homepage addresses.

Tests found and corrected session-directory setup, mismatched legacy image-size/font references, a different Home target, local preview logging delays, and transparency/size issues in viewing logos. A failed editor test briefly left local QA introduction text; it was restored, cleanup was fixed, and the editor test then passed. QA publications are archived and excluded from the normal dashboard list.

## Security assessment and boundaries

The new CMS public routes serve PDF page images and photograph viewing copies. Raw original PDF paths are denied; original uploads, credentials, sessions and backups remain outside the public CMS assets. The published-media index is private and invalidated during writes so archived/draft assets do not remain publicly authorized. No visitor editing endpoints are exposed.

PDF.js is pinned to 6.5.438 for local/admin rendering with evaluation disabled. Trix is pinned to 2.1.21 and content is also purified on the server. The CMS core is pinned to the official upstream commit in `app/cms-lock.json`. The official master version is documented on the [ProcessWire download page](https://processwire.com/download/core/); authentication/security design follows its [security documentation](https://processwire.com/docs/security/). Current editor release information is available in the [Trix release notes](https://github.com/basecamp/trix/releases/tag/v2.1.21). The historical PDF.js issue and its configuration relevance are documented in the [Mozilla advisory](https://github.com/mozilla/pdf.js/security/advisories/GHSA-wgrm-67xf-hhpq).

These are functional/local protection checks, not a fresh antivirus scan, independent penetration test or guarantee against unknown vulnerabilities. The live domain’s earlier Chrome warning has not been cleared or independently reverified. No live hosting was connected or changed. The recovered WordPress code was not executed by this implementation.

No Download or Print controls appear in the public document viewer. Visitors can still save viewing images, copy extracted text or take screenshots. Absolute copy prevention is not claimed. New owner uploads support 25 MB originals and up to 150 PDF pages; historical larger PDFs remain readable. Browser-generated viewing pages should be reviewed by the owner before publication.

## Still outstanding

1. The owner has saved a personal password through the loopback-only setup page. Revisiting completed local setup redirects to sign-in. A full owner-operated browser upload/publish walkthrough remains pending; programmatic acceptance tests are already complete.
2. Finish the complete visual pass across every page at desktop and mobile sizes. Selected desktop pages and a 390-pixel homepage were inspected; HTTP/resource success does not substitute for every visual check. Browser responsive-override behaviour was inconsistent, so an isolated native Chrome device preview was used for the small-screen inspection and its settings were restored.
3. Provide an approved PDF replacement for the legacy PPTX if it must be readable online; six encrypted PDFs remain excluded and the unavailable Dole photograph remains a placeholder.
4. Verify actual Hostinger plan compatibility, prepare production server/private-storage settings, enable HTTPS/secure sessions and complete staging acceptance before deployment. Local PHP development settings are not production settings.
5. Connect a private GitHub repository and upload only the checked source-only export. Existing historical Git objects contain released media and must not be pushed as the new source-only history.
6. Configure and verify automatic contact email delivery only if requested; the current form honestly prepares a draft for the visitor’s email application.
7. Complete final publication/asset permission and inherited third-party licence review, independent security review as appropriate, and the live-domain security-warning review after verified cleanup/deployment.

No DNS change, Hostinger deployment, public publication or GitHub upload was performed. Original archives and the recovered database were preserved separately.

Current preview: http://127.0.0.1:17868/. Routine update instructions are in `OWNER-GUIDE.md`; implementation and hosting requirements are in `LOCAL-CMS-OPERATIONS.md`.

## Dropdown navigation clarification

The owner clarified that About Us, Notices, Project Progress and Law & Policy must be dropdown-only headings. They are now native disclosure controls with no parent-page links. Clicking either the heading text or its arrow expands the child links without navigating. Browser checks verified all four controls on desktop and at 390-pixel phone width, plus navigation to Monthly reports from inside a dropdown. The page-show cleanup now applies only when returning from browser history, so it does not close a menu opened while a new page is loading. No content records or uploads were changed.

The duplicate About Us overview link inside its dropdown was removed following the owner’s clarification. The dropdown now contains only Mission and Vision, At a Glance, Management Team and Board Director. Browser verification confirmed zero About Us links in that navigation group; the heading remains a dropdown-only control.

All remaining repeated heading links were removed from the Notices, Project Progress and Law & Policy dropdowns as requested. The browser confirmed no option duplicates its own heading in any of the four menus, and the three updated dropdowns still open normally. The 24-route static check passed without errors or warnings.

## Supplied UK partner logo and spacing

The UK International Development header mark was replaced with the owner-supplied 572×190 PNG, copied unchanged as approved public branding. All four partner logos use proportionate, evenly spaced white display slots with contain sizing, preserving the complete artwork. Browser checks confirmed all four loaded at 1440, 390 and 320-pixel widths, with aligned heights, 18-pixel desktop gaps and 10-pixel phone gaps; the logo rows stayed inside the viewport. The 24-route static check passed without errors or warnings. No original recovered media, uploaded documents or CMS content records were changed.

## Hydro company logo placement

The existing hydro symbol now has one dedicated home link on the left of the header, separated from the company-name text. At the intermediate desktop layout it spans the company-title and partner-logo rows and renders at 136×136 pixels, filling the previously empty left area. Wide desktop uses a 104-pixel symbol; phones keep a compact 48–56-pixel symbol beside the name. The artwork itself was not edited or duplicated. Browser checks at 1440, 1110, 390 and 320 pixels confirmed a single header symbol, aligned partner logos and no page-width overflow. The updated 24-route static checks passed without errors or warnings.

## Visual refinement — 26 December 2026

Completed the original-design visual pass and proper Facebook, Instagram and LinkedIn SVG icons. Shared title sizing, leadership portrait/caption alignment, narrow contact heading wrapping, information panel padding and card/filter/footer spacing are refined. All 24 routes retain identical public text, image paths and link destinations. Build/PHP checks and 24-route, 36-detail, 176-resource checks passed. Responsive and interaction review is recorded in VISUAL-REFINEMENT-REPORT.md. Existing launch/security limitations remain; no hosting deployment or owner-account change occurred.

## Distribution presentation — 26 December 2026

The homepage allocation figures now appear in four responsive blocks. The 18 village choices are numbered to match the original map, and existing Machhermo details display initially. All village choices and keyboard marker selection passed; figures, category labels, description/photo content and marker coordinates compare unchanged. Public route/detail/resource checks passed again. See VISUAL-REFINEMENT-REPORT.md for details.

## Service-area editor, direct Media Highlights and retired directory — 27 December 2026

Added the no-code map/village editor and migrated the existing map data into one revisioned content record. Eleven isolated backend check groups passed. Signed-in browser testing of marker dragging and actual image submission remains pending owner sign-in. Media Highlights now opens direct image/PDF display copies; monthly reports retain their existing viewer. The old /pages/ route is retired and its content record archived. RTI now displays Coming soon. The local preview/database have been restarted and homepage verified in the browser. See SERVICE-AREA-ADMIN-REPORT.md and the updated owner guide for details. No deployment occurred.

## Board/management editors and vacancy label — 27 December 2026

Added dedicated Board Members and Management Team editors, preserving six board and eight management profiles and their existing row arrangement. Fifteen isolated backend check groups and desktop/phone public layout checks passed. Signed-in browser submissions remain pending owner login. The generic PDF vacancy title now uses the original Civil Engineer and Hydromechanical Engineer announcement title, with a View vacancy notice action. See LEADERSHIP-ADMIN-REPORT.md and OWNER-GUIDE.md. No deployment or credential change occurred.

## Permanent deletion and footer update — 27 December 2026

Owner-only GET /admin/delete/ displays a review form; deletion requires POST, native CSRF validation, the current saved version, the typed item name and an explicit acknowledgement. Record and nested-entry changes are transactional. Record deletion removes its content/history and stores a minimal deletion marker; markers prevent source-page fallback and seed reimport. Profile, village, photo and attachment removals purge matching entries from draft/live/history snapshots. Original uploads remain separate; no recursive media deletion is performed. An individual validated backup ZIP can be removed through a separate confirmed action.

The copyright is rendered server-side with Asia/Kathmandu time and refreshed client-side on page load. Footer branding is configured in src/site.json; the static reference builder uses the same fields. The approved user logo is copied unchanged into public/assets/branding/.

Validation: 14 isolated deletion/year groups, 15 leadership groups and 11 service-area groups passed with working content unchanged. Public checks passed 23 routes, 30 detail pages and 173 resources. Static build/check passed 23 routes and 1,158 files with zero errors/warnings. Desktop/mobile footer and real-item review/cancel were checked in the browser; no real item was deleted.

## Typography refinement — 27 December 2026

A shared locally hosted Inter/Noto Sans Devanagari system now covers public pages and the owner dashboard, including headings previously inheriting Signika Negative. Responsive sizes, weights, line heights and spacing are consistent. Project-panel padding, phone header readability, report-card hierarchy and contact/title whitespace were refined within the existing design.

Browser review covered 23 main pages at five widths (375/430/768/1024/1440), with no horizontal overflow or inconsistent heading/paragraph font families in those checks. Navigation, gallery browsing, report filtering and PDF page navigation passed representative interaction checks. Final static check: 23 routes/1,159 files with zero errors/warnings. HTTP check: 23 main routes/30 detail pages/174 resources, zero failures. See TYPOGRAPHY-REFINEMENT-REPORT.md for details and limits.

## Full page alignment review — 27 December 2026

Shared reading bounds now align managed pages, office/map cards and document viewers. Fixed policy-page offsets, Mission/Vision panel margins, document-link alignment and the homepage service-area gutter. Reviewed 24 main routes at five widths, 30 detail pages at two widths and 26 document viewers at two widths. The detected laptop homepage margin was corrected and rechecked. Final build and resource checks passed. See ALIGNMENT-REVIEW-REPORT.md for scope and results.
