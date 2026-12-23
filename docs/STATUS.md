# Status

> Snapshot, rewritten by every pull request as it should read after the merge.
> Last updated: 2026-12-23.

## Now

The 2026 refresh (`plans/backlog.md`) is complete: new interface, admin page, account
safety, tests against a real MySQL, and a README with demo accounts.

## Done

- Iteration 5: account safety, `_mysql/migrations/02_account_safety.sql`.
- Iteration 6: uploads in a Docker volume, database tests in the gate.
- Iteration 7: admin page, `_mysql/migrations/03_admin_role.sql`.
- Iteration 8: README, screenshots, demo accounts for new databases.

An existing database needs all three migrations, in order (`_mysql/migrations/README.md`).

## Next

Nothing planned. Before a public deployment, do the first two parked items.

## Parked

- There is no `.dockerignore`: the image contains `.git` and `.env`, and Apache serves the
  files in `.git`.
- HTTPS and the `Secure` cookie flag need the server the app will run on.
- `_mysql/users_administration.sql.backup` is an old dump that nothing uses.

## Owner's setup

- Branch protection on `master` is off (GitHub → Settings → Branches).
