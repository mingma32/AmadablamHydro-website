# Amadablam Hydro — standalone rebuild review

**Date:** 26 December 2026  
**Stage:** First standalone build complete; local review and release preparation.  
**Chosen approach:** B — reproduce the recovered appearance without WordPress.  
**Preview:** http://127.0.0.1:17866/  
**Project:** `C:\Users\Mingma\Amadablam-Hydro-Standalone`

## Completed

The new project serves ordinary HTML, CSS, images, fonts and newly authored JavaScript. It needs no WordPress installation, PHP, plugins or MySQL database. The original recovered WordPress folder and original archives were preserved separately. No live hosting, DNS or production account was modified.

All 24 original published routes were recreated, including the original `/goverment-policies/` spelling and separate `/home/` route. The cyan branding, partner images, company information, page layout, director/team images, documents and gallery photographs were carried forward from the reviewed reference. Static layout CSS retains compatibility selectors from the original design, but loads no WordPress executable code.

New standalone components implement navigation, mobile menus, the four-photo slideshow, three photo albums, image viewing, 18 village map locations, service cards, FAQs and a contact form. News disclosures use native browser controls; obsolete keyboard and ARIA settings from the plugin implementation were removed. Countdown functionality is absent.

Only referenced, previously released media was imported: **30 PDFs and one PowerPoint presentation**, plus images and local fonts. Six encrypted documents awaiting owner review were not imported. A supporting document-review page and a 404 page were added.

## Verification evidence

| Check | Result |
| --- | --- |
| Production build | Completed successfully |
| Static route/asset/link checks | 24 routes; zero errors and zero warnings |
| Desktop browser checks | All 24 routes opened; no observed horizontal overflow or loaded-image failures |
| Mobile browser checks | All 24 routes checked at 390 × 844; no observed horizontal overflow |
| Interaction checks | Slideshow next/pause, map location selection, FAQ expansion, gallery next/close, mobile submenu navigation, news expansion and contact draft preparation passed |
| Runtime content checks | No PHP/SQL/private-key files, copied plugin scripts, inline event handlers, WordPress API calls or old local-server asset links found in generated output |
| SVG inspection | Six imported SVG resources checked; no script elements, event attributes or external resource links found |
| Dependency audit | Final npm audit reported zero known vulnerabilities after the build tooling was simplified and updated |
| Publication | No upload or deployment performed |

Checks are targeted static and functional checks. They are not a guarantee that every file is harmless or that the public hosting account is clean. No fresh antivirus scan was performed during this rebuild. Documents inherit the earlier recovery review; no encrypted document was bypassed or reconstructed.

The initial development dependency audit flagged parser/CSS-tool advisories. The final project removed the problematic selector dependency chain and uses direct `parse5 8.1.1` and `postcss 8.5.35` development dependencies. Neither is distributed to Hostinger. Package-lock records exact installed versions. See the [PostCSS maintainer advisory](https://github.com/postcss/postcss/security/advisories/GHSA-fxqj-rqcc-2cmp) and [domutils maintainer advisory](https://github.com/fb55/domutils/security/advisories/GHSA-42h4-gpjh-8xhf) for the earlier affected dependency families.

The original import encountered 13 references to unavailable optional gallery/form icons inside inherited CSS. Those URLs were removed; the new gallery and contact form use standalone controls and do not depend on those icons. The generated-site checks found no remaining missing asset URLs.

## Remaining review items

1. **Owner review of visual fidelity and business content.** This is a first working reconstruction, not a claim of pixel-for-pixel equivalence. Confirm phone numbers, address, names, project statistics and the supplied report/IPO wording before publication.
2. **Contact delivery choice.** The current form prepares an email draft and explicitly states that it has not sent a message. A visitor must send it using their email application. Add a separately reviewed mail service/backend if automatic delivery is wanted.
3. **Missing and excluded material.** The Dole village image remains unavailable. Six encrypted PDFs need approved readable replacements or owner review. The Instagram link needs the company's real profile URL.
4. **Resource licenses.** Available original license notices are preserved under `docs/licenses/` and included in the generated output. Complete attribution/license matching for imported fonts and styles remains pending before public redistribution.
5. **Private GitHub.** The local repository is prepared on `codex/standalone-rebuild`. GitHub is not yet connected, and nothing has been pushed. The repository must be private. Original archives, database files, node_modules, generated output and one-time inspection/import scripts are excluded.
6. **Hostinger and domain recovery.** Existing hosting access, old executable content, credentials, redirects, HTTPS and Google Search Console Security Issues have not been assessed or changed by this build. The previously reported Chrome warning must be investigated through the domain owner's recovery process.

## Safe path to launch

Review this local version first. Connect GitHub and save the reviewed source in a private repository. Finish the remaining document, content and resource-license checks. Then prepare a clean Hostinger staging location and upload only the contents of `dist/`; keep the old compromised installation outside the new document root through a separately approved recovery step. Verify pages, downloads, email behavior, HTTPS, 404 handling and response headers on staging before changing the public site. The generated output deliberately remains **noindex** and robots-blocked until launch is approved. Request the applicable Google security review after all issues in Search Console are resolved.

The local source and media remain available for further edits. No approval to publish is assumed from completion of this report.
