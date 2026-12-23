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

## Next

- **Step:** iteration 4, votes by user id.
- **Read:** `docs/plans/backlog.md`
- **Model:** Opus, medium effort.
- **Opening line:** "Do iteration 4 of docs/plans/backlog.md."

## Owner's setup

- Branch protection on `master` is off (GitHub → Settings → Branches).
