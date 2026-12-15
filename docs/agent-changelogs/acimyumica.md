# Agent Changelog — acimyumica

Per-user coding-agent task log for `@acimyumica` in this repository.
Follow the recording rules and entry template in
[../AGENT_CHANGELOG.md](../AGENT_CHANGELOG.md).

## Entries

### 001

**Timestamp (Europe/Vienna):** `2026-12-14T12:00:31+01:00`

**Summary:** Add the profile, consent, and block tables with an upgrade step, and implement the privacy provider for them.

**Prompt (verbatim, with sensitive data redacted if needed):**

```text
Wie würdest du die PostgreSQL in Github aufsetzen? Lies dir vielleicht zuerst mal die Fundus und fundusdeploy dinger durhc

Follow-up: Ich bin zuständig für das Usermanagement, [REDACTED: teammate name] ist zuständig für Inseratverwaltung

Follow-up (approving the proposed three tables on a new branch): Ja, anlegen
```

**Files changed:**

- `classes/privacy/provider.php`
- `db/install.xml`
- `db/upgrade.php`
- `docs/agent-changelogs/acimyumica.md`
- `lang/de/local_fundus.php`
- `lang/en/local_fundus.php`
- `tests/privacy/provider_test.php`
- `version.php`

**Checks and results:**

- `php -l` on all PHP files: passed.
- Upgrade from `main` in an isolated Moodle 5.3 and PostgreSQL 17 stack: passed; `check_database_schema.php` reported no differences.
- PHPUnit `local_fundus_testsuite`: passed (5 tests, 29 assertions).
- `moodle-plugin-ci` `validate`, `phpcs`, `phpdoc`, and `savepoints`: no errors reported.
- `moodle-plugin-ci mustache`: not run (no template changes).
- `git diff --check`: passed.

### 002

**Timestamp (Europe/Vienna):** `2026-12-14T19:26:00+01:00`

**Summary:** Remove the pseudonym and the profile table added in entry 001, so that users are shown with their full name from Moodle. The plugin version stays unchanged because the upgrade step is not merged yet.

**Prompt (verbatim, with sensitive data redacted if needed):**

```text
bitte die plugin version nicht mit jedem commit ändern und brauchen wir überhaupt ein pseudonym für die user also es wird ja eh nur schulintern verkauft und daher würde man sich denke ich mit den pseudonymen nur weiter verwirren wer das jetzt tatsächlich anbietet

Das ist die Info von [REDACTED: teammate name] von GIthub

Follow-up (keeping the pseudonym for now): Ja, behalten

Follow-up: mach, dass man pseudonyme nicht mehr braucht, man soll die Klarnamen sehen. Es wird sowieso alles von moodle genommen also die Vollnamen
```

**Files changed:**

- `classes/privacy/provider.php`
- `db/install.xml`
- `db/upgrade.php`
- `docs/agent-changelogs/acimyumica.md`
- `lang/de/local_fundus.php`
- `lang/en/local_fundus.php`
- `tests/privacy/provider_test.php`

**Checks and results:**

- `php -l` on all PHP files: passed.
- Upgrade from `main` in an isolated Moodle 5.3 and PostgreSQL 17 stack: passed; `check_database_schema.php` reported no differences.
- PHPUnit `local_fundus_testsuite`: passed (5 tests, 22 assertions).
- `phpcs` with the `moodle` standard: no errors reported.
- English/German language-string parity: passed.
- `moodle-plugin-ci` `validate`, `phpdoc`, `savepoints`, and `mustache`: not run.
- `git diff --check`: passed.

### 003

**Timestamp (Europe/Vienna):** `2026-12-15T21:07:27+01:00`

**Summary:** Add the seller and buyer tables from the data model to the existing upgrade step, and extend the privacy provider to declare and delete them. The listing and report tables were drafted and then removed again, because they belong to the listing management of another team member. The plugin version stays unchanged because the upgrade step is not merged yet.

**Prompt (verbatim, with sensitive data redacted if needed):**

```text
ist nur consent und block drinnen? brauchen wir auch nicht buyer seller und die anderen Tabellen aus dem ER DIagramm?

Follow-up (choosing to add the tables in this session): Ich hier, jetzt

Follow-up: mach listing und report raus, das ist [REDACTED: teammate name] aufgabe
```

**Files changed:**

- `classes/privacy/provider.php`
- `db/install.xml`
- `db/upgrade.php`
- `docs/agent-changelogs/acimyumica.md`
- `lang/de/local_fundus.php`
- `lang/en/local_fundus.php`
- `tests/privacy/provider_test.php`

**Checks and results:**

- `php -l` on all changed PHP files: passed.
- Fresh install in an isolated Moodle 5.3 and PostgreSQL 17 stack: passed; `check_database_schema.php` reported no differences.
- Upgrade from `main` (version `2026111400`) in the same stack: passed; `check_database_schema.php` reported no differences.
- PHPUnit `local_fundus_testsuite`: passed (6 tests, 30 assertions).
- Moodle core privacy provider tests filtered to `local_fundus`: passed (19 tests).
- `phpcs` with the `moodle` standard on the changed PHP files: no errors reported.
- English/German language-string parity: passed.
- `moodle-plugin-ci` `validate`, `phpdoc`, `savepoints`, and `mustache`: not run.
- `git diff --check`: passed.
