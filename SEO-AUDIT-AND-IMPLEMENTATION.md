# Amadablam Hydro — SEO audit and implementation

Date: 28 December 2026, Nepal time. Scope: the current local PHP/ProcessWire rebuild. No live hosting, DNS, external account, remote repository or public indexing changes were made.

## Result and readiness

The local website now has page-specific metadata, social metadata, structured data, an owner SEO editor and automatically generated crawler endpoints. The existing visible content, original design, URLs and document-access rules are preserved. **Local use: passed the checks described below. Private staging: scaffold prepared, provisioning and owner tests pending. Public launch: not ready.**

The actual project is PHP/ProcessWire with MariaDB/MySQL. Hostinger is the intended provider; its plan is unverified. The older Vercel reference does not describe the present application. No provider migration was performed.

A private source checkpoint was taken before this work; its location is recorded in ignored `.local/seo-review/checkpoint.json`. The separate recovery archive and original hacked-site backup were not overwritten. No recovered WordPress code was executed.

## Audit findings

| Area | Initial result | Current result and limits |
| --- | --- | --- |
| Local indexing restrictions | Pass: blocked | Pass: remains blocked in HTML and headers; robots disallows crawling. No public indexing enabled. |
| Production crawlability | Not Verified | Prepared behind explicit private configuration approval and a production-host check. Real HTTPS/server behavior not verified. |
| Sitemap | Failed: `/sitemap.xml` returned 404 | Pass locally: valid empty XML while indexing is blocked. Offline approved-production preview contains 18 eligible canonical URLs from current content. |
| Titles/descriptions | Needs Improvement: generic descriptions; duplicated company name in homepage title | Pass for distinct main pages. Automatic metadata for updates; two historical Share Call Notice records retain identical short titles/descriptions and are automatically noindex. Owner should distinguish their real content before making richer pages. |
| Canonicals | Needs Improvement: progress canonical pointed to homepage | Pass: progress canonical corrected; homepage aliases and near-duplicate project-overview aliases consolidate without removing URLs. |
| Structured data | Failed: absent | Pass: parseable Organization, WebSite, WebPage and BreadcrumbList; conditional NewsArticle for qualifying company news. No fabricated ratings, record claims or capacities. External rich-result validation is still pending. |
| Server-rendered content | Pass | Pass: headings, copy and internal links remain available without client rendering. Interactive maps/viewers retain their existing JavaScript. |
| Heading hierarchy | Main H1 present | Pass for one H1 on each of 60 checked pages. Detailed editorial subheading/reading-order review remains Needs Improvement; a full assistive-technology audit was not performed. |
| Images | Needs Improvement: 73 missing width/height pairs across the 24-page baseline; no missing alt attributes in that sample | Pass for dimension/alt presence in final sample: zero missing. Existing alt text preserved; missing text can fall back to the stored title. Semantic quality still needs human editorial review. Originals were not recompressed or replaced. |
| CSS/font loading | Needs Improvement: up to 49 stylesheet links | Improved to 40 maximum: 11 common styles become two ordered bundles, nine fewer stylesheet requests per page. Existing local Inter font preloaded. Further route-specific CSS reduction remains a performance opportunity. |
| Mobile/design | Existing design retained | Pass for sampled home, projects and gallery at 1280px and 375px: six before/after comparisons showed unchanged geometry/fonts/colours and no horizontal overflow after fonts settled. This is a sample, not every device. |
| Accessibility | Existing controls retained | Sampled keyboard/control labels preserved. Full contrast, screen-reader and WCAG conformance review: Not Verified. |
| Internal links/resources | Existing local acceptance checks available | Pass: 23 original routes, eight discovered detail links and 167 local resources; zero errors in this acceptance run. See broader 60-page SEO and 239-request security checks below. |
| External links | Some unreliable government sites | Needs Improvement: Ministry and Department of Electricity Development returned HTTP 500; Janatako Jalavidhyut could not be verified. Other checked owner/social/government/map links responded successfully. Recheck at launch; transient failures do not prove permanent removal. |
| HTTPS/security headers | Local HTTP development environment | Local protections tested; actual TLS, Secure cookies, proxy detection and Apache/LiteSpeed rules: Not Verified on Hostinger. |
| Private content | Protected by server authorization | Pass in tested requests: private originals, drafts, backups and protected endpoints denied to guests. Sitemap/metadata do not change release policies. |
| Production performance/Search Console | Not Verified | No field Core Web Vitals, verified ownership, submitted sitemap, warning removal or rankings established. |

## Homepage metadata

**Title:** Amadablam Mini Hydro Limited | Himalayan Hydropower

**Description:** Explore Amadablam Mini Hydro Limited’s high-altitude Himalayan hydropower project, renewable energy in Khumbu, Nepal, reports and company notices.

This distributes the company name, Himalayan hydropower, high altitude and renewable energy naturally. Other main pages have their own intent-specific metadata in `content/seo.json`. Tender/Bidding and Quotation/Procurement remain within Company Notices.

Owners can sign in, select **Search appearance**, choose a published page/update, and optionally enter a title, description or approved public social image. Empty fields retain automatic defaults. Save SEO draft, inspect the saved snippet, then publish settings. Metadata drafts do not change live metadata or sitemap modification dates. The noindex checkbox can exclude a page; it cannot expose private content or approve the site launch. Existing photograph editors retain alternative-text controls.

## Canonicals, robots and sitemap

- `/home/` continues to work and canonicalizes to `/`.
- `/world-highest-hydro-electricity/` continues to work and canonicalizes to `/at-a-glance/`, after comparison showed near-duplicate overview content.
- `/project-progress/` now canonicalizes to itself.
- Local endpoints are `http://127.0.0.1:17868/robots.txt` and `http://127.0.0.1:17868/sitemap.xml`. Local robots disallows all crawling and sitemap is intentionally empty.
- Prepared production endpoints are `https://amadablamhydro.com.np/robots.txt` and `https://amadablamhydro.com.np/sitemap.xml`. These have not been deployed or submitted.
- Production defaults to `indexingApproved => false`. Only explicit boolean approval on an allowed production hostname can enable public indexing. A URL/query parameter cannot enable it.
- Eligible published canonical pages enter the production sitemap automatically; archive/removal/exclusion removes them. Dates use saved creation/publication history rather than fabricated daily timestamps. No date is invented where unavailable.
- Drafts, previews, admin, private originals, backups, utilities, duplicate aliases, RTI Coming soon, empty listings and brief attachment detail pages are excluded. Brief detail pages remain viewable and their parent listings remain eligible when populated. The short-content threshold is this application's conservative editorial rule, not a Google ranking rule.

Private staging must also have a password/access gate. Robots and noindex are crawler signals, not access controls. A crawl prohibition can prevent Google from seeing a noindex directive; neither is proof of removal of previously indexed content. [Google noindex documentation](https://developers.google.com/search/docs/crawling-indexing/block-indexing).

The production `.htaccess` does not add an unconditional noindex header that would contradict an approved launch. PHP remains responsible for coordinated header/HTML decisions. Real server, CDN and hosting-level overrides must be checked on staging. Sitemap inclusion does not guarantee indexing. [Google sitemap documentation](https://developers.google.com/search/docs/crawling-indexing/sitemaps/build-sitemap).

## Keyword and content plan

The sourced mapping and factual review are in [KEYWORD-AND-FACT-REVIEW.md](docs/seo/KEYWORD-AND-FACT-REVIEW.md). Seven original review drafts are in [CONTENT-DRAFTS.md](docs/seo/CONTENT-DRAFTS.md). They are local Markdown drafts, not published CMS records.

| Priority | Topic and intended use |
| --- | --- |
| 1 | World's highest-altitude hydropower projects: a sourced, non-ranked comparison/definition article in News after review. Do not make the homepage an unsupported world-record claim. |
| 2 | Hydropower plants in the Himalayas: contextual educational content linked to Projects and the project overview. |
| 3 | Mini hydropower, mountain engineering and rural renewable electricity: useful explanatory articles and project/report context. |
| 4 | Company-name variations: homepage, About Us, contact and genuine company news. |

Search intent and page choices are editorial inferences. No paid keyword dataset, search volume, competition score, ranking position or Search Console data was available. There is no dedicated Blog or Services route. Use the existing News section for approved articles; do not invent services or create empty keyword pages.

Owner factual approval is required before new business claims: AEPC sources describe different elevations (2021 ToR powerhouse approximately 3950m versus 2026 programme material above 4400m); existing copy also uses 4424m. The map contains 18 villages while other sources/copy mention 19 or more. Keep 911kW electrical capacity separate from two 485kW turbine ratings. Clarify households, connection/business counts, date and planned versus achieved status. Existing visible business figures were preserved, and new SEO defaults avoid asserting a world record. Primary citations and non-ranked NHPC comparison examples are in the factual-review file.

## Performance measurements and tests

The shared CSS compiler preserves source ordering and rebases asset URLs. Separate theoretical gzip totals for the common styles changed from 68,655 to 64,482 bytes; these are local compression estimates, not measured Hostinger transfer sizes. No image-format conversion was performed, to preserve original visuals and avoid reprocessing recovered originals. Existing lazy loading and slider priority behavior remain.

Local HTTP timing was variable: the earlier 24-page audit median was about 202ms and a later audit about 543ms. A quiet nine-request fetch/body timing sample had a 415ms median; an experimental lookup cache yielded 483ms and was reverted. Runs were not controlled lab equivalents and include local runtime/contention differences. **No measured latency or Core Web Vitals improvement is claimed.** Production field data and a controlled mobile load profile remain required.

Verified results:

- 60 public-page SEO checks: successful responses, one title/description/canonical/H1, parseable matching JSON-LD, no public admin links, staging noindex; zero failures.
- 17 isolated SEO groups: metadata drafts/publication/revisions, social-image approval/revocation, archive/sitemap lifecycle, aliases, private exclusions and unchanged working content.
- 239 HTTP security requests: private paths, mutations and document policies; all passed.
- 11 unsaved authenticator-fixture groups; absolute session expiry verified through a private API. Owner enrollment remains pending.
- 81 existing content lifecycle/slider/profile/service-area/deletion groups; 17 calendar groups and 44,562 date round trips; passed without changing working business content.
- 12 production-preparation groups and a 2,901-file manifest: unconfigured scaffold, private separation, host restrictions, indexing gate and HTTPS redirection checks passed locally.
- 59 rendered pages: no flagged executable inline events or external script/stylesheet dependencies in that inspection. This is not a complete malware certification.

Reproduce with `scripts/check-seo.php`, `scripts/check-seo-http.mjs`, `scripts/check-authenticator.php`, `scripts/check-session-expiry.php`, `scripts/check-security-http.mjs` and `scripts/check-production.php` using the established fresh local runtime. Tests/results stay in ignored `.local/` stores; do not rerun initialization or original-import scripts.

## Implementation and outstanding steps

New main components: `app/Seo.php`, `SeoAdmin.php`, `ImageHints.php`, `StyleBundles.php`, `AccountSecurity.php`, `content/seo.json`, `style-bundles.json`, official `vendor/TfaTotp`, CSS compiler and isolated verification scripts. Integrated through PublicSite/Admin/http/RequestGate/Security/Production; updated deployment examples and source export. Core framework and original content layout were retained.

Finish owner MFA enrollment, clean private Hostinger provisioning/migration and owner workflow tests before launch. Approve factual edits/articles and review held documents. After explicitly authorized launch, verify the correct Search Console property, resolve Security Issues, submit the sitemap, inspect important URLs and monitor indexing, queries, impressions, clicks and CTR. No Search Console sign-in, DNS verification, submission or review request occurred in this work. [Google Security Issues guidance](https://support.google.com/webmasters/answer/9044101).

See [ADMIN-SECURITY-REPORT.md](ADMIN-SECURITY-REPORT.md) and [LAUNCH-CHECKLIST.md](LAUNCH-CHECKLIST.md). Rankings, indexing and complete protection from compromise cannot be guaranteed.


## Subsequent private source publication

The checked source-only repository was later pushed to private GitHub. See GITHUB-SOURCE-STATUS.md for the verified repository and exclusions. Earlier no-push statements above describe this report's original review period. No Hostinger deployment, content migration or public indexing was performed by the GitHub publication.
