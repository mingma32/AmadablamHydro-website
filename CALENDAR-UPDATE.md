# Publication dates and simplified notices

Implemented locally on 28 December 2026 (Nepal time). No live hosting or external publishing changes.

## Owner workflow

- Open a new or existing Company Notice, news item, vacancy, IPO item, media highlight or project progress entry.
- Enter the English date (AD) or Nepali date (BS). Changing either date converts the other automatically.
- For BS, enter year-month-day using English or Nepali digits, or open **Choose a BS date** and select the year, month and day.
- Save a draft, preview it, then publish as usual. The AD value controls chronological order.
- New or changed dates show both calendars publicly. An existing supplied date label remains unchanged when its publication date is unchanged.
- Company Notices and other non-report sections no longer ask for report calendar, reporting year or reporting month. Existing stored period metadata is retained.
- Monthly, quarterly and annual reports keep their report-period fields, because a report's coverage period can differ from its publication date.
- Non-report listings now filter by **Publication year (BS)** automatically. Report listings continue to filter by their reporting year.

If an editor was already open, save its draft before reopening it to see the new controls. Older open forms remain compatible.

## Implementation and limits

Conversion uses the pinned MIT-licensed month-length table and anchor from [@sbmdkl/nepali-date-converter 2.0.5](https://github.com/sbmdkl/nepali-date-converter). The browser and PHP server use identical local data and date-only arithmetic. Dates are not sent to an external conversion service. No installation scripts were run.

The supplied table covers **BS 1978-01-01 through 2099-12-31**, corresponding to **AD 1921-04-13 through 2043-04-14**. The upstream AD converter documents a narrower limit through 2040; this website's own arithmetic uses all complete BS rows supplied in the package. All days through 2040 were also compared against both upstream conversion functions.

Invalid calendar days and new dates outside the table are rejected. An unchanged recovered date outside the conversion range remains preservable. Future calendar table revisions may require a reviewed data update; the tests establish implementation consistency, not independent government certification of every historical or future calendar entry.

The server validates and converts dates even when JavaScript is unavailable, rejects conflicting new dates, and retains existing authorization, CSRF protection, publication approval and revision controls. Original uploads and existing website content were not altered.

## Verification

- 44,562 BS dates round-tripped through AD in both PHP and JavaScript; matching digests across every pair.
- 43,728 days compared in both directions against the upstream converter within its documented AD range.
- 17 calendar test groups: known fixtures, range boundaries, leap day, invalid input, Nepali digits, preserved labels, changed labels, older forms, conversion without JavaScript, report-only fields, isolated persistence/revision recovery and unchanged working content.
- 20 existing content lifecycle test groups passed.
- Browser: AD-to-BS, BS-to-AD with Nepali digits, selecting a BS calendar day, invalid-day feedback, report-only field visibility, and a 375px-wide date picker without horizontal overflow.
- PHP syntax, JavaScript syntax and whitespace checks passed.

Private synthetic verification records remain in isolated unpublished test stores, separate from the working website. No real notice or report was published, archived or deleted by these checks.

Reproducible checks: `node scripts/check-calendar.mjs`. Regenerate data with `node scripts/build-calendar-data.mjs` after installing pinned dependencies without installation scripts. Browser runtime copies of changed assets must also be refreshed when updating a local preview.
