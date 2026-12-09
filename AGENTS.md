# onlinetime repository guidance

## Meaning

Rules for working on `wolfsblvt/onlinetime`, a small phpBB 3.3 extension by Wolfsblvt in a public repository. This file owns the working boundaries, the branch declaration and the check commands. Purpose, layout and rationale are in [docs/VISION.md](docs/VISION.md), [docs/PROJECT-MAP.md](docs/PROJECT-MAP.md) and [docs/DECISIONS.md](docs/DECISIONS.md).

## Boundaries

- No edits to phpBB core; everything goes through events, services and templates.
- The extension must work on a stock board with prosilver. Nothing specific to any one forum belongs here.
- Code and comments are English. Language files exist for `en` and `de`; keep both complete.
- Tags and releases are the owner's decision.

## Branches

```text
main:
  maintainer integration: direct allowed
  external contributions: PR required
  required pre-integration evidence: none
  required approval/review: none
  resolved conversations: no
  automatic CI: none
  automatic retained branch effects: none
  other pre-update evidence: none
```

## Commands

There is no build step and no test suite. The check is: mount this folder as `ext/wolfsblvt/onlinetime` in a phpBB 3.3 board, then run from the board's root

```sh
php bin/phpbbcli.php extension:enable wolfsblvt/onlinetime
php bin/phpbbcli.php cache:purge
```

For a change in behaviour, also open a member profile as another member.
