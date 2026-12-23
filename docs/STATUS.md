# Status

> Snapshot, rewritten by every pull request as it should read after the merge.
> Last updated: 2026-12-23.

## Now

The 2026 refresh (`plans/backlog.md`) is complete: new interface, admin page, account
safety, tests against a real MySQL, and a README with demo accounts.

## Done

- `.git`, `.env` and `_mysql` stay out of the image (`.dockerignore`), `.htaccess` blocks
  hidden files and non-page folders, and `compose.yaml` passes the settings to the app.
- The unused 2021 database dump is gone from `_mysql/`.
- PHP 8.4 (supported until the end of 2028) and PHPStan 1.12.
- **Manage members** is sorted by any column and split into pages of 10.
- New members confirm their email before the first login, `_mysql/migrations/04_confirm_email.sql`.
- Demo members have free Unsplash portraits, credited in the README; new screenshots.
- Rounder shapes: `--radius` for controls, `--radius-large` for pictures and cards in `app.css`.

An existing database needs all four migrations, in order (`_mysql/migrations/README.md`).

## Next

Nothing planned. Before a public deployment, do the first parked item and change the
demo passwords.

## Parked

- HTTPS and the `Secure` cookie flag need the server the app will run on.

## Owner's setup

- Branch protection on `master` is off (GitHub → Settings → Branches).
