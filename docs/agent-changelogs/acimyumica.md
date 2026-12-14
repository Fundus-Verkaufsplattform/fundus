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
