# User Administration

A member directory where everyone gets one vote. People register, build a profile, upload
a picture and vote for one other member; administrators manage the list.

It is written in plain PHP, without a framework: sessions, logins, database access and file
uploads are all in the code you see here. The core dates from 2020. A refresh in 2026 added
a new interface, an admin page and tests, and kept that core recognisable.

![Home page on a desktop](docs/screenshots/home-desktop.jpg)

| Phone | Manage members |
|---|---|
| <img src="docs/screenshots/home-phone.jpg" alt="Home page on a phone" width="260"> | <img src="docs/screenshots/admin-desktop.jpg" alt="Administrator's list of members" width="560"> |

## What it does

- **Accounts:** register, confirm your email, log in, change your name, delete your profile.
- **Votes:** one per member. Vote, move it or take it back without reloading the page.
- **Pictures:** uploads are resized and stripped of hidden data such as location. Members
  without a picture get their initials.
- **Password reset** by email, with a link that works once, for one hour.
- **Administration:** search, sort, edit and delete members, and choose who is an administrator.

## Run it

You need Docker with Compose.

```bash
git clone https://github.com/dombodev/user-administration.git
cd user-administration
cp .env.example .env
docker compose up -d --build
```

Give MySQL about 20 seconds on the first start, then open <http://localhost:8004>.

| Demo account | Email | Password |
|---|---|---|
| Administrator | `admin@example.com` | `demo1234` |
| Member | `anna@example.com` | `demo1234` |

These passwords are public. Change them, and the ones in `.env`, before putting a copy
online.

No mail server is needed to try registration or the password reset. The links are written to
the log:

```bash
docker logs user_administration_php_apache_container 2>&1 | grep "link for"
```

If you already have a database from an older version, bring it up to date with the steps
in [`_mysql/migrations`](_mysql/migrations/README.md).

## How it is built

PHP 8.4, MySQL 8.4 through PDO, Apache, Bootstrap 4 for the grid, jQuery, PHPMailer and
Docker Compose. Everything else is written here.

| Where | What |
|---|---|
| `*.php` in the root | One script per page or form |
| `Classes/` | Database queries, login and form protection, uploads, messages |
| `resources/views/` | The HTML of each page |
| `public/css/app.css`, `public/js/index.js` | The whole interface |
| `_mysql/` | The database with demo data, and its migrations |

Some of the details:

- Every query is a prepared statement, and every form that changes something carries a
  token against forged requests.
- Passwords are hashed, reset links are stored only as a hash, and five wrong passwords
  pause the login for 15 minutes.
- The database itself guarantees one vote per member and one account per email.
- An upload is accepted for what the file contains, not for its name.
- Pages are laid out for phones first and work with a keyboard.

## Checks

```bash
ops/gate.sh
```

It runs code style (PSR-12), static analysis (PHPStan), the tests and a check for packages
with known vulnerabilities. The tests run the real queries against a temporary MySQL.

## Before and after

| 2024 | 2026 |
|---|---|
| <img src="docs/screenshots/before-2024.jpg" alt="The old home page" width="420"> | <img src="docs/screenshots/home-desktop.jpg" alt="The new home page" width="420"> |

The step-by-step list is in [`docs/plans/backlog.md`](docs/plans/backlog.md), with one
pull request per step.

## Photos

The demo members' portraits are free photos from [Unsplash](https://unsplash.com/license), by
[Dwayne Joe](https://unsplash.com/photos/YGiy_bPfbtM),
[Joseph Gonzalez](https://unsplash.com/photos/iFgRcqHznqg),
[LinkedIn Sales Solutions](https://unsplash.com/photos/pAtA8xe_iVM),
[Lance Reis](https://unsplash.com/photos/TTdJV-K1IUg),
[Annika Palmari](https://unsplash.com/photos/RIt88XBR3G0) and
[Troy Spoelma](https://unsplash.com/photos/EV8PPQG6zxY). The people in them have nothing to
do with this project.

## Contact

Doychin Borisov, [LinkedIn](https://www.linkedin.com/in/doychin-borisov/)
