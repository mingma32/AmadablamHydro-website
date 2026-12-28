# Service-area editor and follow-up changes

Date: 27 December 2026
Local preview: http://127.0.0.1:17868/

The owner dashboard now includes Service area & villages. It supports editing the map introduction, allocation figures, optional information date, village names, rich descriptions, photos, display order, show/hide controls and visual marker positions. Changes use Save draft, Preview saved draft, Publish this version and revision recovery. The initial record preserves the reviewed map and all 18 village entries. A private content snapshot was saved before initialization. No original uploads or owner credentials were changed.

Eleven isolated backend check groups passed: seed validation, draft text/image privacy, owner preview/editor markup, publication and media references, village hiding and renumbering, revision recovery as a draft, invalid-input rejection, rich-text sanitizing, adding/reordering villages, content export recovery and preserving the working content. Map previews also preserve published homepage text instead of exposing unrelated homepage drafts. Unauthenticated access to the editor/save/restore routes leads to owner login; draft preview is unavailable publicly. Signed-in browser testing of marker dragging and actual image submission remains pending owner sign-in. No owner password has been reset or displayed.

The /pages/ directory was removed from routing and its record archived reversibly. Links lead to existing report pages or the homepage. Monthly, quarterly and annual reports still respond normally. The static reference build now has 23 routes and removes the retired generated directory index during builds.

Media Highlights cards and attachment links open directly, with no extra details/custom viewer screen. Four PDF display copies (5, 1, 4 and 1 pages) and two images returned successfully. PDF.js parsed the display PDFs and found no document JavaScript actions or attachments. Display PDFs contain the existing re-encoded JPEG pages; original recovered PDFs remain private. Monthly reports keep the existing read-only viewer. Browser-native Media Highlights viewing provides normal save/print controls.

Right to Information now displays Coming soon in both source templates and the active CMS record. The recovered departmental presentation is preserved separately and is no longer linked from that page.

The isolated database and PHP preview were restarted after both local services stopped. The homepage loaded successfully in the browser. No hosting, DNS or GitHub publication occurred. Existing production-readiness and hosting-plan checks remain outstanding.
