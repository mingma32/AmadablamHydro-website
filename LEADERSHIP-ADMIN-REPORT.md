# Board Members, Management Team and vacancy-label update

Date: 27 December 2026

The dashboard now includes Board Members and Management Team editors. Owners can add profiles, edit names and roles, replace images, add optional biographies, reorder people, choose a featured/main/specialist row, hide former members, preview saved drafts, publish and recover revisions. Existing six board and eight management profiles were imported from the current published pages, including their registered image references. A private content snapshot was saved before initialization. The public pages keep their centred portraits, original row arrangement, colours, fonts and complete photographs.

Authentication and CSRF checks guard both editors and their save/restore routes. Image submissions use the existing validated image upload and re-encoding pipeline. Generic page editors redirect to the appropriate profile editor. Profile images referenced only by drafts remain unavailable publicly. New member names, roles and biographies are escaped, and introduction HTML is purified. No owner credentials or permission settings were changed.

Fifteen isolated backend check groups passed: preservation of both teams, draft/privacy checks for each, owner preview/form markup, publish/hide/recovery checks, add/reorder checks, invalid input rejection, escaped profile content, ordinary-entry draft previews, export recovery and preservation of the working content. A related entry-preview selection error was corrected and covered by the regression check. Public board and management layouts were reviewed on desktop and at 390px width with no page overflow or clipped text. Existing build checks passed for 23 routes with no errors/warnings; public checks passed for 23 routes, 30 linked detail pages and 172 resources.

Signed-in browser submission of new profile photographs and the Add profile interaction remain pending owner sign-in. The generated editor markup and server-side lifecycle were checked in isolated owner-context tests; no login password was reset or exposed.

The generic PDF vacancy title was replaced with Vacancy Announcement for Civil Engineer and Hydromechanical Engineer, using the roles explicitly supplied in the existing vacancy source. Its action now reads View vacancy notice. The attachment, publication dates and notice content were preserved.

No hosting, DNS or GitHub deployment occurred.
