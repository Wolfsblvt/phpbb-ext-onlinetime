# onlinetime repository guidance

## Meaning

Rules for working on `wolfsblvt/onlinetime`, a small phpBB 3.3 extension by Wolfsblvt. Public repository.

## Boundaries

- No edits to phpBB core; everything goes through events, services and templates.
- The extension must work on a stock board with prosilver. Nothing specific to any one forum belongs here.
- Code and comments are English. Language files exist for `en` and `de`; keep both complete.
- `master` is the last 3.1 release. New work goes to `feat/phpbb-3.3`. Tags and releases are the owner's decision.

## Commands

There is no test suite. The check is: mount this folder as `ext/wolfsblvt/onlinetime` in a phpBB 3.3 board, then

```sh
php bin/phpbbcli.php extension:enable wolfsblvt/onlinetime
php bin/phpbbcli.php cache:purge
```
