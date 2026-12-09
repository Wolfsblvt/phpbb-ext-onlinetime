# User Online Time for phpBB

![Licence: GPL-2.0-only](https://img.shields.io/badge/licence-GPL--2.0--only-blue)
![phpBB 3.3](https://img.shields.io/badge/phpBB-3.3-536482)
![PHP 7.1.3 or newer](https://img.shields.io/badge/PHP-%E2%89%A5%207.1.3-777bb4)

**See how long members have been on your board.** This extension (`wolfsblvt/onlinetime`) adds each member's total online time and daily average to their profile.

It is not released yet (version 2.0.0-dev): you install it from this repository's `main` branch.

## What members see

- **Total and average.** The average covers only the days on which time was recorded, not every day since the member joined.
- **A say over their own time.** Members with the permission to hide their online status get a "Hide my online time on my profile" setting. Hiding their online status hides the time too.
- **Who can look.** The permission **Can view members' online time** controls it; registered users get it by default. Members who can view hidden users also see hidden times.

Time is counted for signed-in members. The gap between two page requests is added when it is shorter than the board's "View online time span" setting. Hiding the time only hides it; it is still recorded.

English and German are included.

## Install

You need phpBB 3.3 and the PHP version named in [`composer.json`](composer.json). It has been tried on phpBB 3.3.19 with PHP 8.3 and the prosilver style; other versions are untested.

> **Coming from the phpBB 3.1 version?** There is no upgrade path. Disable the old extension and delete its data in **Manage extensions** first. This removes the recorded times.

1. From your board's root folder:

   ```sh
   git clone https://github.com/Wolfsblvt/phpbb-ext-onlinetime.git ext/wolfsblvt/onlinetime
   ```

2. In the administration panel open **Customise → Manage extensions** and enable **User Online Time**.

A member profile now shows **Time spent online**. It starts at zero, because only time after enabling is counted.

## Known limits

- Deleting a member does not delete their recorded online time from the database.
- Disabling the extension keeps the data. **Delete data** in **Manage extensions** removes it.
- Days are split by the web server's time zone.

## More

[What it is for](docs/VISION.md) · [Where things live](docs/PROJECT-MAP.md) · [Why it is built this way](docs/DECISIONS.md) · [Contributing](CONTRIBUTING.md) · [Reporting a vulnerability](SECURITY.md)

## License

Licensed under [GPL-2.0-only](license.txt), like phpBB itself, so you may use, change and share it as long as shared versions stay under the same terms.
