# Status

> Snapshot, rewritten by every pull request as it should read after the merge.
> Last updated: 2026-12-23.

## Now

The app works end to end. The 2026 refresh (`plans/backlog.md`) is under way.

## Done

- Broken register, profile edit, reset, vote and delete flows fixed.
- Environment and tooling config cleaned up; `.env` is no longer tracked.
- Iteration 0: check script, git hook, agent notes and backlog.
- Iteration 1: shared layout, home page and user page redesigned.
- Iteration 2: profile and edit pages redesigned; names with an apostrophe survive an edit.
- Iteration 3: password pages redesigned; unused template files removed, photos compressed
  (`public/` went from 39 MB to about 1.5 MB).
- Iteration 4: votes point to a member, not a first name; names in any alphabet. An
  existing database needs `_mysql/migrations/01_votes_by_member.sql`.
- Iteration 5: one account per email, reset links expire after an hour, five login or
  reset attempts per 15 minutes, PHPMailer 7. An existing database needs
  `_mysql/migrations/02_account_safety.sql`.
- Iteration 6: uploads live in a Docker volume, are shrunk and lose their hidden data (such
  as location); queries are tested against a real MySQL.
- Iteration 7: administrators can search, edit and delete members. An existing database needs
  `_mysql/migrations/03_admin_role.sql`.

## Next

- **Step:** iteration 8, portfolio finish.
- **Read:** `docs/plans/backlog.md`
- **Model:** Opus, medium effort.
- **Opening line:** "Do iteration 8 of docs/plans/backlog.md."

## Owner's setup

- Branch protection on `master` is off (GitHub → Settings → Branches).
