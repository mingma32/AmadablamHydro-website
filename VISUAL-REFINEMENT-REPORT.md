# Amadablam Hydro — Visual Refinement Report

Date: 26 December 2026
Preview: http://127.0.0.1:17868/
Scope: focused presentation changes to the existing standalone website.

## Result

The original cyan design, company and partner artwork, existing Inter and Noto Sans Devanagari fonts, page sections, images, text and destinations are preserved. This pass corrects presentation within that design.

## Findings and changes

- The social buttons contained the text characters f, ◎ and in. They now use recognizable Facebook, Instagram and LinkedIn SVG symbols from Font Awesome Free Brands 7.3.1. The existing pink circles and destinations remain. SVGs scale sharply, have consistent alignment, and the links have platform names for assistive technology. Icon attribution and license notices are included locally; no third-party icon script is loaded.
- Page titles used several different sizes. Visible page titles now follow a shared responsive scale, keeping their existing alignment and colour.
- Leadership photographs and captions had different heights and font sizes. Portrait display frames now use consistent heights and contain the full image. Names and roles are separated visually, and the existing chairperson, manager, member and specialist rows remain.
- The large contact introduction clipped its email heading on phones. Its type size and wrapping now fit narrow screens, with the same text retained.
- The At a Glance text touched the panel border. A reading inset now separates the text from the existing border.
- Report cards, gallery heading space, filter controls and footer spacing received small consistency adjustments. Existing colours, hover styles, corners and section backgrounds continue to be inherited.

## Verification

- Inspected all 24 public routes at desktop and phone sizes, with representative screenshot reviews.
- Checked 16 additional combinations of the home, contact, board and projects pages at widths of 320, 768, 820 and 1024 pixels.
- No persistent horizontal overflow or visible heading/paragraph clipping remained in the checked layouts. An initial Projects measurement occurred before layout settled; a focused repeat and its additional breakpoint checks fitted correctly. Deliberately visually hidden home headings are excluded from clipping findings.
- Compared public main text, every image path and every anchor destination across all 24 routes before and after the changes: zero differences.
- PHP syntax checks passed for Presentation.php and PublicSite.php.
- Static build and existing project checks passed: 24 routes, 1,156 files, zero errors and zero warnings.
- Existing CMS public checks passed: 24 routes, 36 update pages and 176 local resources, with no failed responses.
- Confirmed that all four menu headings open dropdowns, contain no parent anchor, and do not repeat their overview heading as a child link. Following Monthly Report opened its correct page.
- Exercised slideshow pause/next, FAQ expansion, village selection and gallery opening/next/close. Opened the July 2026 report and advanced the existing read-only document viewer from page 1 to page 2 of 34.

## Files

Presentation changes: app/Presentation.php and app/PublicSite.php. Shared symbols: app/social-icons.json. Scoped styles: public/assets/visual-tidy.css. The reference builder scripts/build.mjs also uses the platform symbols and stylesheet. Package metadata and third-party notices record the icon source and license.

## Limits and remaining launch work

This is a local visual refinement and regression review, not a new security certification or production deployment. Existing hosting compatibility, production configuration, content approval and launch checks remain in the earlier recovery/CMS reports. No owner password, CMS record or uploaded original was changed. Live hosting and DNS were not accessed.

The existing Instagram destination is the generic Instagram URL supplied earlier; it was preserved. Replace it with the company's specific profile URL when available. External social accounts and the embedded Google Maps service were not authenticated or audited during this pass.

## Contact icon follow-up — 26 December 2026

The floating Call Now handset originally faced the opposite direction from the contact phone symbols. Its existing SVG is now mirrored to match those symbols, with an 18px icon beside the label in a single horizontal row. The button retains its cyan colour and original telephone destination. A 48px minimum height, modest rounded corners, clearer spacing and a keyboard focus outline improve its presentation. It sits above the existing back-to-top control with an 18px clear gap in the tested layouts. Contact information symbols use consistent 24px frames.

Verified desktop and narrow phone/tablet views, including 320px and 390px widths: the button remains inside the viewport. Static build and existing checks passed with zero errors and zero warnings. Only presentation CSS and this report changed; contact text, form handling and telephone links were preserved. No phone call was placed during testing.

## Distribution information follow-up — 26 December 2026

Reorganized the existing 1 kW, 1.5 kW, 2.5 kW and 4.0 kW allocation paragraphs into four compact blocks. Every original category, count and decorative symbol remains. Blocks use four columns on wide screens, two on tablets and compact stacked rows on phones, with the original colours and fonts.

Added a short exploration instruction above the original transmission map. All 18 village choices now have visible numbers matching the existing markers, consistent button spacing and a minimum height of 44px. Selecting a marker or village keeps both controls highlighted together. Machhermo's existing photograph and description are displayed initially so the details area is useful before the first interaction. Existing marker coordinates and map artwork are unchanged.

Verified all 18 village choices and Enter-key marker selection. Exactly one details panel is visible and the corresponding marker/list button both show their selected state. Layout checks at 320px, 390px, 768px and desktop width found no section text clipping or page overflow. A source comparison confirmed that every allocation figure/category, all 18 village descriptions and their image paths, and all marker positions/labels were preserved. No business figures or geographical claims were independently re-audited in this presentation pass.

JavaScript syntax, static build and project checks passed. CMS checks again passed for 24 public routes, 36 update pages and 176 resources. Only the homepage source/layout, shared map interaction, scoped CSS and reports changed. No owner account, content record, original upload or hosting setting was changed.

## Preview recovery and follow-ups — 27 December 2026

The local services have been restarted. RTI Coming soon is applied in the active CMS and templates. The old Pages directory is retired. Media Highlights directly opens images or image-only PDF display copies prepared from existing viewing pages, with the original recovered PDFs kept private. Monthly reports retain the existing custom viewer. The no-code service-area editor and remaining owner sign-in verification are documented in SERVICE-AREA-ADMIN-REPORT.md.
