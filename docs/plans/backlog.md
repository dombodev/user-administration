# 2026 refresh

Goal: an interface worth showing, on top of the original hand-written PHP. One
iteration, one branch, one pull request. Each branch builds on the previous one,
so the pull requests are merged in order.

| # | Iteration | What's in it | State |
|---|---|---|---|
| 0 | Setup | Check script, git hook, agent notes, this backlog | Done |
| 1 | Layout and home page | Shared header, menu and footer, user grid, sign-in and register forms, initials avatars | Done |
| 2 | Profile, edit and user page | Works on phones, no hover-only details, real form fields | Done |
| 3 | Password pages and cleanup | Forgot and reset pages, remove unused template files, compress images | Done |
| 4 | Votes | Show who you voted for; count votes by user id, not first name; store names in any alphabet | Done |
| 5 | Account safety | Expiring reset links, unique email, login attempt limit, PHPMailer update | Done |
| 6 | Uploads and tests | Keep uploads when the container is rebuilt; tests against a real database | Done |
| 7 | Admin page | User list with search, edit and delete | Done |
| 8 | Portfolio finish | README, screenshots, demo users | Next |

## Decisions

- Plain PHP, Bootstrap and jQuery stay. No framework, router or build step.
- The purchased template's CSS, fonts and plugins go; the PHP does not.
- Look: a portrait wall. Votes are red-pencil tally marks, and red is used for
  nothing else except errors. Bottle green carries the rest. One typeface, Cantarell,
  served from the repo.
- Messages after a redirect live in the session (`Classes\Flash`), not in the URL.
