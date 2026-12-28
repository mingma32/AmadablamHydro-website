# Amadablam Hydro owner guide

This is the local website and dashboard, without WordPress. The approved cyan design is retained.

- Website: http://127.0.0.1:17868/
- Dashboard: http://127.0.0.1:17868/admin/
- First use only: http://127.0.0.1:17868/owner-setup/

Set your own unique password on the first-use screen. The login name is **owner**. Use at least 14 characters and save it in your password manager. Do not send the password in chat. This setup screen works only on this computer and closes permanently after the password is saved.

## Publish a report or notice

1. Log in and choose Monthly reports, Quarterly reports, Annual reports, Notices or another content section.
2. Select **Add**, enter the title, description and publication date. Enter the reporting month/year for a report. Enter the AD or BS publication date; changing either converts the other automatically within the supported range. Reports also keep their separate reporting period. See CALENDAR-UPDATE.md for limits.
3. Select an approved PDF or photograph. New uploads accept PDF, JPEG, PNG and WebP, up to 25 MB per file. New PDFs support up to 150 pages and 80 MB for the combined document and viewing pages. Split larger new documents into approved volumes. Existing historical documents can contain more pages.
4. Select **Save draft**. For PDFs, keep the tab open while viewing pages are prepared locally and saved. Encrypted PDFs are not accepted.
5. Open **Preview saved draft** and check the text, attachment and photographs.
6. Return to the editor and select **Publish this version**.

Only the published version appears publicly. Saving edits as a draft leaves the current published version unchanged. New publications need an AD ordering date. Previously published historical entries with unknown dates can retain their unknown dates; do not invent dates to fill gaps.

Published notices, reports and progress updates appear automatically in their appropriate sections. The homepage also shows recent published updates. Pin an important update using its checkbox.

## Replace an attachment or recover a revision

Open the existing item and choose a replacement file. Save, preview and publish it. The previous original remains private and is retained through revisions. Open **Revisions and recovery** and restore a previous version **as a draft**, check it, then publish when ready.

Use **Archive** beside a saved item, or inside its editor, to hide it from the public website. Archiving keeps its data, original files and revisions. Choose **View archived content**, then **Restore from archive** to bring it back. Previously published content returns as its last published version; unpublished draft changes stay drafts. An item that was never published returns as a draft.

## Manage gallery albums

Choose **Gallery albums**, add an album, enter its name and select photographs. Save a draft, then add captions and alternative text to the uploaded photographs. Change the position numbers to reorder them; check Remove to omit an image from that version. Set the album position to order albums. Preview and publish.

The public gallery uses compact album cards. Selecting an album opens its photographs with navigation, captions and expanded viewing. Visitors cannot replace or delete files.

## Update pages and contact details

Choose **Pages** to edit the available text sections within the existing layout. About Us has an introduction editor that keeps its linked pages. Fixed photographs and layout elements are preserved. Managed pages such as reports and galleries direct you to the matching dashboard section. The `/home/` address uses the main homepage layout.

Choose **Company details** to update office email, telephone, address and hours. Save a draft, review it and publish. The office map currently uses the location you supplied; moving the office map pin requires an implementation update so the pin and address stay consistent.

## Back up and verify recovery

Open **Backups** and select **Create recovery archive**. The archive includes content, drafts, revisions, originals and viewing copies. It excludes login credentials and hosting/database secrets. Download it using the owner-only link. Keep an encrypted offline copy in a separate safe location; the ZIP itself is not password encrypted.

Use **Verify and restore into an isolated store** to extract a saved archive, verify every file checksum and rebuild its content in a separate private CMS store. This does not replace the working website. A full disaster recovery also needs the application source, the pinned fresh CMS runtime and separately protected hosting credentials. Ask for a supervised recovery before replacing the working database.

## Viewing and delivery limits

The new public CMS serves PDF page images and photograph viewing copies. Originals are stored outside its public folder. Removing Download and Print controls cannot prevent screenshots, copying extracted text or saving viewing copies.

The contact form prepares an email draft. You must review and send it in your email application. Automatic email delivery has not been configured.

One historical presentation still needs an approved PDF replacement. Six excluded encrypted PDFs remain excluded. The unavailable Dole photograph retains its honest placeholder.

The old previews on ports 17865 and 17866 are reference builds. Use port **17868** for the current CMS website. On this computer, `npm run preview` in the project restarts its separate local services when needed. No hosting or coding commands are needed for normal content updates through the dashboard.

For accurate visual review, use normal browser zoom: **Ctrl+0**. The owner’s Chrome preview was observed at 25% zoom during review.

## Using the navigation

Click About Us, Notices, Project Progress or Law & Policy—or the arrow beside the heading—to open its dropdown. These four headings do not navigate to pages. Choose a link inside a dropdown to open a page. The same pattern works inside the phone’s Menu panel; Escape closes an open menu.

## Update the service-area map and villages

Open **Service area & villages** on the dashboard, or visit http://127.0.0.1:17868/admin/service-area/ after signing in.

1. Edit the introduction, optional information date or power-allocation figures as needed. Put one beneficiary category on each line.
2. Choose a village in the map selector. Click the map to position its marker, drag the marker, or use arrow keys while the marker is focused. You can also enter percentage positions for precision.
3. Open a village's details to change its name, description, photograph or display position. Select **Add village** for a new place. Turn off **Show this village on the website** to hide it from the map and list without deleting its history.
4. To replace the map, upload a JPEG, PNG or WebP image and check every marker against the new image. Village photos use the same image formats. Each image must be under 25 MB and 30 megapixels; upload at most 80 MB in one saved version.
5. Select **Save draft**, then **Preview saved draft**. The public map continues showing its published version.
6. Select **Publish this version** when ready. Use **Revisions and recovery** to restore an earlier version as a draft.

You can update this section whenever information changes without editing code. It does not automatically fetch daily figures from another source.

## Media Highlights and retired pages

Media Highlights use **View Details** for PDFs and **View Photo** for images. PDFs open in the integrated page-image viewer with zoom and full-screen controls; Media Highlights do not show the extracted-text reading option. Progress reports use **Read Report**. Viewing-only files have no public download button, but public viewing copies can still be captured or saved. Original recovered PDFs remain private.

The old /pages/ directory is retired. Its CMS record is archived for recovery; monthly, quarterly and annual reports remain available. Right to Information now displays **Coming soon**.

## Update Board Members and Management Team

Sign in at http://127.0.0.1:17868/admin/ and choose **Board Members** or **Management Team**. Direct editor addresses are /admin/board-members/ and /admin/management-team/.

1. Open a profile to edit its name, role/job title, photograph, photo description or optional short biography.
2. Use **Placement** to keep someone in the top featured row, main member row, or management specialist row. Change **Display position** numbers to reorder people within their row.
3. Select **Add profile** to add a new person. Turn off **Show this person on the website** to hide a former member. Previous details and photos remain recoverable through revisions.
4. Profile photographs accept JPEG, PNG and WebP, under 25 MB and 30 megapixels per image, with no more than 80 MB per save. Use the photo description field for accessible alternative text. Public portraits preserve the complete image without stretching or cropping.
5. Choose **Save draft**, open **Preview saved draft**, then select **Publish this version** when ready. Draft edits do not replace the public profiles until published.
6. Open **Revisions and recovery** to restore an earlier version as a draft.

The previous Ordinary Pages entries for these two pages now lead to their matching profile editors. The existing six board profiles and eight management profiles were preserved when enabling these editors.

## Permanently delete saved content

Choose a dashboard section and use **Delete permanently** beside the saved report, company notice, news article, vacancy, IPO update, project progress update or gallery album. The same controls are available under **Archive or delete this item** in its editor. Archived items also offer permanent deletion through **View archived content**. New unsaved entries have no archive/delete action until first saved.

For a board/management profile, service village or slider photo, open that entry in its dedicated editor and choose its permanent-delete link. Saved gallery photographs, additional photographs and primary attachments have their own removal links. The last published slider photograph is protected: publish a replacement before permanently deleting it. Save newly added entries before deleting them.

The review screen names the item. Type that name, tick **I understand this is permanent**, then select **Delete permanently**. Use **Cancel and keep it** to return without changing anything. Deletion takes effect immediately, including the published version. It cannot be undone through dashboard revisions.

Deleting a profile, village, photo entry or attachment removes that entry from the section's earlier revisions too. Uploaded files are retained separately to protect shared uses; this does not erase the original files. Separate backups and previously downloaded copies remain unchanged. Core settings and shared page containers are protected. Ordinary page deletion makes that address unavailable and hides its navigation link.

Use **Archive**, or the profile/village/slider visibility checkbox, when you may need to recover content later. To delete a recovery ZIP, open **Backups** and use **Delete archive permanently** beside that archive; this keeps the working website.

## Footer year and website credit

The copyright uses the current year automatically in Nepal time, including when the website is opened without JavaScript. A page left open across New Year shows the new year after refresh. No annual code edit is needed.

The footer includes your supplied mountain/circuit logo and **Khumbu Nuru I. T. Services**, linked to https://www.khamsangtrek.in/. **Alternative Energy Promotion Centre** is first in Useful Links, linked to https://www.aepc.gov.np/.

## Consistent website typography

All public pages and the dashboard now use the same locally stored Inter font, with Noto Sans Devanagari for Nepali text. Headings, body text, report cards and captions have consistent sizes and spacing. New content entered in the dashboard inherits these styles automatically; you do not need to choose a font for each update. Text inside uploaded PDFs and photographs remains part of those files. Use Ctrl+R to refresh an already-open preview; Ctrl+0 restores normal browser zoom.


## Update the homepage and At a Glance photo sliders

On your computer, sign in at http://127.0.0.1:17868/admin/ and choose **Photo sliders**. Choose **Homepage slider** for the four project/event photos or **At a Glance photo slider** for the three mountain photos. The latter also updates the existing /world-highest-hydro-electricity/ page; /home/ shares the main homepage slider.

1. Open a photo entry. Use **Upload or replace photograph** to replace its image, or choose **Add photograph** to add another.
2. Enter a useful screen-reader description. A caption is optional. Set **Display position** to control order. Choose **Show the whole photograph** if you prefer to avoid cropping; **Fill the slider frame** preserves the existing appearance.
3. Uncheck **Show this photograph** to hide an entry, or check **Remove this photo entry from this version** to remove its association reversibly.
4. Click **Save draft**, then **Preview saved draft**. Visitors continue seeing the published version.
5. When satisfied, return to the editor and click **Publish this version**. Refresh the public page.

Use **Revisions and recovery** to restore an earlier version as a draft, preview it, then publish. Original files and earlier versions are preserved. Previously published images may still be used elsewhere; removing a slider entry is not permanent file deletion.

Use JPEG, PNG or WebP. Up to 24 entries per slider, 25 MB and 30 megapixels per image, and 80 MB of new images per save. Save fewer photos if your hosting upload limit is lower. At least one visible uploaded photo is required to publish. The temporary visitor-only Wi-Fi preview deliberately cannot open these admin tools; use your computer’s localhost dashboard.


## Company Notices includes procurement

Manage company, AGM and shareholder notices together with tenders, quotations and supplier/contractor notices under **Company Notices**. There is no separate Procurement dashboard tile. Existing procurement entries are included in this list without changing their stored content or public addresses; old Procurement links redirect to Company Notices.

For a new tender, select **Add company notice**, enter the title/date/details, and choose **Tender / Bidding** in the **Category** dropdown. Leave Document purpose as **Use category default** to use tender document actions, or choose a specific approved purpose if needed. Select the approved visitor access, confirm publication approval, save a draft, preview, then publish. Choose public download only when the company approves a downloadable viewing copy. Published entries appear in **Notices → Company Notices**.

All managed update categories and gallery albums show **Edit**, **Archive**, and **Delete permanently** beside saved items. In archived views, **Restore from archive** replaces Archive. Team members, villages and slider entries have dedicated visibility and deletion controls. Core settings, complete slider containers and shared section pages remain protected.


## Company Notices category dropdown

Choose one of: General Company Notice; AGM / General Meeting; Tender / Bidding; Quotation / Procurement; Share Call Notice. All remain under Company Notices.

Use Tender / Bidding for invitations to bid for an EOT crane, transformer, equipment supply or contract work. Use Quotation / Procurement when requesting supplier prices or quotations. Use AGM for meeting notices and Share Call Notice for notices requesting shareholder payments. These examples describe notice purposes; do not classify an equipment progress photograph as a tender.

The broader Shareholder Notice and Other options have been removed from new choices; use General Company Notice for other shareholder announcements. Existing saved categories and already-open older forms remain compatible. Existing custom categories remain available as an existing-category option. Selecting a category does not approve public file access or make a file downloadable. Save a draft, preview, then publish as usual. If an older open form still has a text box, save its work as a draft and reopen it to see the dropdown; the older form remains compatible.


## Publication dates (AD and BS)

Enter either English (AD) or Nepali (BS) publication date to convert the other automatically. The BS field accepts English or Nepali digits in YYYY-MM-DD format; Choose a BS date opens a calendar. New and changed publication dates display both calendars. Existing supplied labels stay unchanged unless you change their date. Save a draft and preview before publishing.

Company Notices, news, vacancies, IPO, media highlights and project progress do not need reporting-year or month fields. These remain only in monthly, quarterly and annual reports, where the reporting period may differ from the publication date. Non-report listing year filters use the BS publication year automatically.

The supplied conversion table covers BS 1978–2099. See CALENDAR-UPDATE.md for exact limits and validation. If an editor is already open, save its draft before reopening it to see the new fields.


## Search appearance and account security — 28 December 2026

Choose **Search appearance** in the signed-in dashboard to select a published page, optionally set its search title/description and approved public sharing image, then save an SEO draft, review its snippet and publish settings. Blank fields use automatic defaults. This changes metadata, not the visible design. Existing photo editors provide alternative-text controls. Local/staging indexing stays blocked.

Choose **Account security** to see your authenticator status. Support is prepared, but the owner has not enrolled yet. Enter your own current password, scan the private QR code yourself and confirm a code. Protect your authenticator app recovery and test a fresh login in a separate private window before ending your existing session. Never share passwords, QR codes or secrets in chat. This module does not provide separate backup codes. Verified hosting-administrator recovery is required if the authenticator is lost; the content backup excludes authentication credentials.

Read ADMIN-SECURITY-REPORT.md for the full enrollment/recovery procedure, SEO-AUDIT-AND-IMPLEMENTATION.md for results and LAUNCH-CHECKLIST.md for hosting steps. No deployment, external sign-in or public indexing was performed.
