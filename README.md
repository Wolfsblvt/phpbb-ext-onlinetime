# User Online Time for phpBB

Tracks how long each member has been online and shows the total and the daily average on their profile. Members who may hide their online status can also hide their online time; a permission controls who may see the totals at all.

This is `wolfsblvt/onlinetime`, rebuilt for phpBB 3.3. The `master` branch still holds the last release for phpBB 3.1; the rebuild lives on `feat/phpbb-3.3` until it replaces it.

## Requirements

phpBB 3.3 and the PHP version named in `composer.json`. Tested on phpBB 3.3.19 with PHP 8.3 and the prosilver style.

## Install

1. Copy this repository's contents to `ext/wolfsblvt/onlinetime` in your board.
2. In the administration panel open **Customise → Manage extensions** and enable **User Online Time**.

## Status

Version 2.0.0-dev. It does not need the old `wolfsblvt/core` extension. There is no upgrade path from the 3.1 version. If a board still has it, disable it and delete its data in **Manage extensions** before installing this one.

English and German are included.

## Licence

[GPL-2.0-only](license.txt), like phpBB itself.
