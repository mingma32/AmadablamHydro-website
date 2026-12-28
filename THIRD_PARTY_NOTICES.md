# Third-party design resources

The company-supplied images, public documents, business text, branding and original page arrangement were recovered from the owner's local website reference. Ownership and permission to publish should be confirmed by the owner before launch.

Selected static CSS and font files retain compatibility with the original design. They originated in the recovered installation's Astra, Elementor, Royal Elementor Addons, Essential Addons, Photo Gallery, Draw Attention, Smart Slider, WPForms and related frontend assets. This project does not distribute or execute their PHP or JavaScript. Original copyright/license comments are retained where present. The corresponding upstream project licenses remain applicable to copied resources; see WordPress.org project pages and original package license files for their terms. `docs/asset-manifest.json` records the original relative path and hash of every imported resource for provenance.

Icon fonts include Font Awesome resources, generally subject to SIL OFL 1.1 for fonts and CC BY 4.0 for icons. Font families copied from the reference may have separate OFL/Apache licenses. Complete matching font and CSS license notices must be reviewed before redistribution; upstream license verification is pending. No claim is made that the company's content or third-party resources are newly authored here.

The standalone interaction code and component styles in `public/assets/app.js` and `main.css`, and the local build tooling, were authored for this reconstruction.

## Current viewer and design

The approved cyan public pages use focused component refinements, locally hosted Inter and Noto Sans Devanagari fonts. Mozilla PDF.js 6.5.438 is included from its official npm distribution under Apache-2.0; its license and bundled font notices are copied with the local viewer assets. Earlier recovered styles/fonts remain as provenance resources and should be omitted from final release packaging when unused.

## Current CMS and editor

The local runtime uses fresh ProcessWire 3.0.262 from the official upstream commit recorded in app/cms-lock.json (MPL-2.0); its runtime and credentials are excluded from source export. Trix 2.1.21 is installed from its official npm distribution (MIT). Inter and Noto Sans Devanagari are distributed under SIL OFL-1.1. Their package licence notices are copied into docs/licenses. Legacy text-font declarations are removed from the active styles; inherited icon-font/CSS notices remain applicable. HTMLPurifier and other runtime dependency notices are included with the fresh ProcessWire distribution.

## Social platform symbols

The Facebook, Instagram and LinkedIn SVG paths come from Font Awesome Free Brands 7.3.1 by Fonticons, Inc. (https://fontawesome.com), licensed under CC BY 4.0 (https://creativecommons.org/licenses/by/4.0/). Paths are unmodified; display size and colour follow the existing site. Attribution is also included beside the rendered SVGs. The package notice is preserved in docs/licenses/font-awesome-free-brands-LICENSE.txt. Platform trademarks belong to their respective owners.


## Authenticator module and common CSS bundles

Official TfaTotp by Ryan Cramer is included in vendor/TfaTotp at the commit recorded in app/tfa-lock.json. Its upstream README states MIT or MPL 2 licensing; bundled RobThree TwoFactorAuth and Kazuhiko Arase QR Code Generator credit MIT licensing. Upstream source/notices are preserved. No user secrets or generated QR codes are included.

Generated public/assets/bundles styles combine existing licensed stylesheet resources in their original cascade order; applicable source comments/notices remain and this bundling does not replace those licenses.
