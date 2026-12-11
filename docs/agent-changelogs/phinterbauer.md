# Agent Changelog — phinterbauer

Per-user coding-agent task log for `@phinterbauer` in this repository.
Follow the recording rules and entry template in
[../AGENT_CHANGELOG.md](../AGENT_CHANGELOG.md).

## Entries

### 001

*(Migrated from `docs/AGENT_CHANGELOG.md` entry `002`, commit `1818845`.)*

**Timestamp (Europe/Vienna):** `2026-12-11T22:25:20+01:00`

**Summary:** Add branching, branch-naming, pull request, verification, and merge guidelines to the style guide.

**Prompt (verbatim, with sensitive data redacted if needed):**

```text
füge in dem style guide passende professionelle guidelines für das arbeiten mit branches hinzu direkt unter die guidelines für die commits. darin gehört zb das bennen von branches (schau nach wie man das professionell macht), das mergen, pull requests usw. und auch wann man branches überhaupt machen soll - featuere branches - nur docs und infrastrukture direkt auf main sonst alles auf branches und danach mergen mit main wenn alles doppelt getestet wurde. füge das passend ein achte auf alle bereits bestehenden guidelines, commite und pushe unter meinem namen
```

**Files changed:**

- `docs/STYLE_GUIDE.md`
- `docs/AGENT_CHANGELOG.md`

**Checks and results:**

- `git diff --check`: passed.
- PHP syntax checks: not run (documentation-only changes).

### 002

**Timestamp (Europe/Vienna):** `2026-12-11T23:09:34+01:00`

**Summary:** Split the agent changelog into per-GitHub-user files under `docs/agent-changelogs/`, migrate existing entries, and update `AGENTS.md` and `docs/AGENT_CHANGELOG.md`.

**Prompt (verbatim, with sensitive data redacted if needed):**

```text
splitte den agent changelog genau so wie der normale changelog in die einzelnen github user sodass es keine probleme mit der nummerierung der einträge beim mergen gibt. also ändere das für die zukunft in den agent.md files und teile die bereits geschriebenen entries passend in die dann neu zu erstellenden agent changelog files auf. nimm dir dazu die jeweiligen commits zur hilfe um zu wissen mit welchem user die gemacht wurden. achte auf alle anderen guidelines, commite und pushe unter meinen namen
```

**Files changed:**

- `AGENTS.md`
- `docs/AGENT_CHANGELOG.md`
- `docs/agent-changelogs/kontaktgrill.md`
- `docs/agent-changelogs/phinterbauer.md`

**Checks and results:**

- `git diff --check`: passed.
- PHP syntax checks: not run (documentation-only changes).
