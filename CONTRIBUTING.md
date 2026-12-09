# Contributing

## Meaning

How to propose a change to User Online Time, a small phpBB extension with one maintainer.

The [account-wide contribution guide](https://github.com/Wolfsblvt/.github/blob/main/CONTRIBUTING.md) also applies, including its terms on contribution licensing and its note on disclosing generative-AI assistance. This page adds what is specific to this repository.

## Pull requests

- Open a pull request against `main`. Keep it to one change, and say what you tried it on.
- Rebase onto `main` rather than merging it into your branch; the history stays linear.
- Do not edit phpBB core, and keep the change useful on any stock board with prosilver.
- Keep the `en` and `de` language files complete.

There is no test suite. Enable the extension on a phpBB 3.3 board and try what you changed; the commands are in [AGENTS.md](AGENTS.md).

Security problems go through [SECURITY.md](SECURITY.md), not a public issue or pull request.
