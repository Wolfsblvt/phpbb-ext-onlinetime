# User Online Time: decisions

## Meaning

The durable choices behind `wolfsblvt/onlinetime` that someone could otherwise undo by accident. Where a reason or a rejected alternative was not recorded, the entry says so or leaves it out.

## Rebuilt for phpBB 3.3 without `wolfsblvt/core`

**Date:** 2026-12-09 · **Status:** Current

The extension targets phpBB 3.3, stands on its own and ships templates for prosilver only. The phpBB 3.1 code, which needed `wolfsblvt/core`, remains in Git history up to commit `2fb3033`.

**Why.** The reason for dropping the dependency is not recorded.

## Data from the 3.1 version is adopted, not migrated

**Date:** 2026-12-09 · **Status:** Current · **Supersedes:** "No upgrade path from the 3.1 version"

A board that ran the 3.1 version (1.0.0 or 1.1.x) disables it without deleting its data, replaces the files and enables this one. The recorded times stay where they are.

**Why.** The owner wants years of recorded times kept. The 1.x tables already have the names, columns and keys this version uses, so nothing needs converting. `v2_0_0_schema` counts as installed when both tables and the hide column exist (1.1.x); for 1.0.0 it runs, phpBB skips creating tables that exist, and only the hide column is added. `v2_0_1_permissions` adds the view permission only where it is missing. Both routes were rehearsed with tables built by the 1.x migrations from this repository's history.

The 1.x migration names stay in phpBB's migrations table. They do no harm; nothing removes them.

## No upgrade path from the 3.1 version

**Date:** 2026-12-09 · **Status:** Superseded the same day by "Data from the 3.1 version is adopted, not migrated"

A board that ran the 3.1 version was to disable it and delete its data before installing this one. The migrations were replaced, not extended. Why was not recorded.

## Simultaneous requests are settled with compare-and-set, not locks

**Date:** 2026-12-09 · **Status:** Current

Adding an interval updates the member's row only if `user_last_action` still holds the value that was read; a request that loses adds nothing. Inserts that can collide with the same insert from a parallel request are tolerated and fall back to an update.

**Why.** Several requests from one member at once are ordinary (tabs, prefetching), and without this a gap was counted once per request and first visits could end on an SQL error page. Row locks (`SELECT … FOR UPDATE`) are not portable across the databases phpBB supports.

## Hidden members are judged by their setting, not their session

**Date:** 2026-12-09 · **Status:** Current

Whether a member's time is hidden follows their own "hide my online status" setting and their hide-online-time setting.

**Why.** The first rebuild read a session value that the profile event does not provide, so every member counted as hidden. A member who is merely offline is not hiding.

## GPL-2.0-only

**Date:** 2026-12-09 · **Status:** Current

The extension is licensed GPL-2.0-only.

**Why.** phpBB is.

## The repository is named `phpbb-ext-onlinetime`

**Date:** 2026-12-09 · **Status:** Current

The GitHub repository is `phpbb-ext-onlinetime`; the extension stays `wolfsblvt/onlinetime` and installs to `ext/wolfsblvt/onlinetime`.

**Why.** The `phpbb-ext-<name>` form is the owner's naming for these repositories.
