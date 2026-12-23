# User Administration

A hand-written PHP user directory: register, log in, edit a profile, upload a
picture, vote for one member. A public portfolio project: the core dates from
2020 and stays recognisably the original work.

> Source of truth for AI coding agents on this repo; `CLAUDE.md` only imports it.
>
> This repo is **public**. Keep private project names, personal notes and
> credentials out of every file, commit message and pull request.

## Documentation map

| File | What it holds |
|---|---|
| `docs/STATUS.md` | Where things stand — read first |
| `docs/plans/backlog.md` | The 2026 refresh, one iteration per pull request |
| `README.md` | What the project is and how to run it |

## Stack

PHP 8.4 with no framework, MySQL 8.4 through PDO, Apache, Bootstrap 4, jQuery,
PHPMailer, Docker Compose. PHP_CodeSniffer (PSR-12), PHPStan level 6, PHPUnit 11.

No router, DI container, templating engine or front-end build step: showing
hand-written code is the point.

## How a request flows

1. Each page is a script in the project root (`index.php`, `profile.php`, …). It
   loads `config/bootstrap.php`, uses `Classes\Database`, and includes views from
   `resources/views/`.
2. Forms post to their own script (`register.php`, `logged.php`, `upload.php`, …),
   which sets a `Classes\Flash` message and redirects.
3. Voting is the one AJAX flow: `public/js/index.js` posts to `ratings.php`.
4. `public/css/app.css` is the only stylesheet written here; Bootstrap 4 supplies the
   grid and reset. Bootstrap's JavaScript is not loaded.
5. `Classes\Auth` holds the login and administrator checks and the CSRF token. The admin
   pages are `admin.php`, `admin_edit.php` and `admin_delete.php`.

## Requirements

| Needs | Pin | Check | If missing |
|---|---|---|---|
| Docker with Compose | v2 | `docker compose version` | install or start Docker |
| PHP | 8.4 (`Dockerfile`) | in the app image | — |

## Commands

```bash
cp .env.example .env            # first time only, then set the passwords
docker compose up -d --build    # http://localhost:8004, MySQL on localhost:3304
ops/gate.sh                     # code style, static analysis, tests on a real MySQL, package audit
git config core.hooksPath .githooks   # once per clone
```

## Gotchas

- The app container has no source mount. A code change shows in the browser only
  after `docker compose up -d --build`.
- The image has no `.env`. `compose.yaml` passes each setting to the app by name, so a new
  setting goes in both `.env.example` and `compose.yaml`. After editing `.env`, run
  `docker compose up -d` again.
- Pictures live in the `user_administration_uploads` volume, mounted over
  `public/images/users`. A photo added to that folder in the repo reaches only new volumes.
- `tests/Integration` runs against `mysql_test`, which `ops/gate.sh` starts and removes;
  outside the gate the database tests are skipped.
- `_mysql/*.sql` seeds the database only when its volume is first created. An existing
  database is brought up to date with the files in `_mysql/migrations/`; its README has
  the commands. A schema change edits both the seed and adds a migration with an undo.
- `origin` fetches from GitLab and pushes to both GitHub and GitLab. Pull requests
  are merged on GitHub, so read the current `master` from there.
- `Validator::trim()` also HTML-escapes. Names are stored escaped, so views print
  them as they are; escaping again would double-encode them.

## Working rules

- `Classes/Database.php`, `User.php`, `Validator.php` and the page scripts are the
  original hand-written work: improve them in small steps, don't rewrite them.
- One backlog item, one branch (`type/short-slug`), one pull request.
- Never push to `master`, force-push or merge a pull request. `.githooks/pre-push`
  and `.claude/settings.json` enforce this.
- Ask before changing the database schema, Docker or Compose files, or adding a
  dependency. Never delete the database volume, and never run a migration on it:
  the owner does that.
- Run `ops/gate.sh` before every handover and report its result. Check a visible
  change in the browser at phone, tablet and desktop width.
- Each pull request updates `docs/STATUS.md` as it should read after the merge.
