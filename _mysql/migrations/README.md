# Migrations

For a database that already exists. A new one gets the current schema from the seed
file and needs none of these.

Run from the project root, in this order: back up, then apply each file you don't have
yet, once, in number order.

```bash
docker exec user_administration_mysql sh -c 'mysqldump --no-tablespaces --single-transaction -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"' > ~/user-administration-before-migration.sql
```

```bash
docker exec -i user_administration_mysql sh -c 'mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"' < _mysql/migrations/01_votes_by_member.sql
```

```bash
docker exec -i user_administration_mysql sh -c 'mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"' < _mysql/migrations/02_account_safety.sql
```

```bash
docker exec -i user_administration_mysql sh -c 'mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"' < _mysql/migrations/03_admin_role.sql
```

```bash
docker exec -i user_administration_mysql sh -c 'mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"' < _mysql/migrations/04_confirm_email.sql
```

Each migration has an `_undo.sql` file, applied the same way.

| File | What it does |
|---|---|
| `01_votes_by_member.sql` | Votes point to a member id, one vote per member, names in any alphabet |
| `02_account_safety.sql` | One account per email, expiring reset links, failed-attempt record |
| `03_admin_role.sql` | Administrators; the original `Admin` account becomes the first |
| `04_confirm_email.sql` | New members confirm their email; existing ones count as confirmed |
