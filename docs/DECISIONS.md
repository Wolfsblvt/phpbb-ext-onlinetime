# User Online Time: decisions

## Meaning

The durable choices behind `wolfsblvt/onlinetime` that someone could otherwise undo by accident. Where a reason or a rejected alternative was not recorded, the entry says so or leaves it out.

## Rebuilt for phpBB 3.3 without `wolfsblvt/core`

**Date:** 2026-12-09 · **Status:** Current

The extension targets phpBB 3.3, stands on its own and ships templates for prosilver only. The phpBB 3.1 code, which needed `wolfsblvt/core`, remains in Git history up to commit `2fb3033`.

**Why.** The reason for dropping the dependency is not recorded.

## No upgrade path from the 3.1 version

**Date:** 2026-12-09 · **Status:** Current

A board that ran the 3.1 version disables it and deletes its data before installing this one. The migrations were replaced, not extended.

**Why.** Not recorded.

The table and column names are the same as before, and the schema migration treats a complete existing set as already installed. That is not a supported or tested upgrade.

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
