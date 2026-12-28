# Typography and visual consistency refinement

Date: 27 December 2026. Local website: http://127.0.0.1:17868/. This change is not deployed to Hostinger.

## Findings

The public pages mixed Inter with an old Signika Negative heading declaration, especially on managed reports, the gallery and leadership pages. Main headings varied between weights 400 and 900. Homepage section headings ranged from 26 to 45 pixels. The phone header tagline was 9 pixels. Project information panels had minimal inner spacing and heavy grey borders. Generated page titles added a second trailing gap. The contact form section retained 100-pixel top and bottom margins at phone widths.

## Changes

A shared typography sheet now applies locally hosted Inter to headings, body text, navigation, labels, buttons, report cards, leadership names, document controls, footer and owner dashboard. The existing Noto Sans Devanagari font supplies Nepali characters. No font service or new package dependency was added.

Reusable variables define responsive title/section/card/body sizes, regular/medium/heading weights, line heights, spacing and panel styling. Context-specific rules preserve smaller report labels, map controls, profile captions and footer credits. Existing heading font declarations and font-face duplicates were consolidated where safe. Legacy source styles remain for the approved layouts and recovered reference material.

Improved the phone header's tagline/contact text, paragraph rhythm, project-panel padding, report-card title hierarchy, subtle existing card borders/shadows, form/control consistency, repeated title gaps and contact-section whitespace. The original cyan/navy/pink palette, layout order, logos, photographs, business wording, map, hover colours, routes and dashboard actions remain.

## Verification

- Inspected all 23 main pages before editing.
- Browser checks across all 23 main pages at 375, 430, 768, 1024 and 1440 pixels: 115 page/width checks; heading/paragraph font checks consistent, no horizontal document overflow. Final contact/title spacing was reviewed again at phone and desktop widths.
- Owner dashboard typography checked after login, including 375-pixel layout. No content was saved, published or deleted during this visual work.
- Exercised phone Menu and About Us dropdown navigation, gallery open/next/close, monthly-report year filtering, a report detail page and PDF next-page navigation.
- Static build/check: 23 routes, 1,159 files, zero errors/warnings.
- Local public-route check: 23 routes, 30 detail pages and 174 resources, zero failures.
- PHP and JavaScript syntax checks and CSS parsing passed. No errors were observed in the browser console during the exercised pages.

These checks cover presentation and representative existing interactions. PDF page images and photographs retain their original embedded lettering; CSS cannot change text inside those images.
