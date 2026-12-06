# Style Guide

Apply this guide to new and changed code. Follow framework rules and configured
tools; preserve local patterns only when they do not conflict with project
requirements below. These repositories currently contain PHP, shell, and YAML;
the Python guidance is included as a shared reference for any Python added later.

## Ubiquitous language and documentation

- Use English for identifiers, comments, docblocks/docstrings, and technical
  documentation. All product-owned interface text, including labels, help text,
  and notifications, must be German. User-generated content remains in the
  language entered.
- Keep logs, exceptions, and diagnostic output in English. Do not expose raw
  technical errors to users. Any error intentionally shown in the interface
  must use a German Moodle string.
- Use Moodle's language-string API (see the "Language strings" section of the
  [Moodle coding-style guide](https://moodledev.io/general/development/policies/codingstyle));
  do not hard-code copy. Keep English source strings in `lang/en` and provide a
  German translation in `lang/de` for every user-facing string.
- When changing deployment or site configuration, ensure Moodle's default site
  language is German.
- Use these domain terms consistently in new code and documentation:
  **listing** (an offer for used learning material), **buyer** (the user
  acquiring it), **seller** (the user offering it), **handover** (the in-person
  exchange), and **rating** (feedback about a buyer or seller). Use **review**
  only for written feedback where that feature exists.
- Do not imply built-in online checkout or payments; the current concept is an
  in-person exchange. Preserve established identifiers when editing existing
  code, even if they use older terminology.
- Preserve public names exactly, including `local_fundus`, language-string
  keys, URLs, environment variables, database identifiers, and image tags.
- Prefer precise names: nouns for data and verb-led names for actions. Use
  language-appropriate `is`/`has`/`can` prefixes for boolean predicates
  (for example, `is_active` in Python and `isActive` in JavaScript). Avoid
  unclear abbreviations.
- Write concise, grammatical English comments. Explain why a decision or
  constraint exists, not what obvious code does; keep comments accurate and
  remove stale ones.
- Document public contracts and non-obvious behavior, including relevant
  parameters, return values, exceptions, and side effects. Keep documentation
  concise; do not repeat the implementation.

## Python

As of 2026-11-29, the official pages list [PEP 8](https://peps.python.org/pep-0008/)
and [PEP 257](https://peps.python.org/pep-0257/) as active. PEP 8 has no
versioned editions.

- Use four-space indentation. Follow the repository formatter if configured;
  otherwise use PEP 8's 79-character code and 72-character comment/docstring
  limits.
- Use `snake_case` for modules, functions, and variables; `CapWords` for
  classes; and `UPPER_SNAKE_CASE` for constants.
- Group imports as standard library, third-party, then local imports.
- Add type hints where they clarify public interfaces and are supported by the
  project's Python version.
- Write concise PEP 257 docstrings for public modules and APIs. Explain purpose
  and behavior, not the signature verbatim.
- Use comments sparingly for rationale, constraints, or non-obvious behavior.

## PHP (Moodle)

- Follow the [Moodle coding style](https://moodledev.io/general/development/policies/codingstyle)
  and Moodle APIs first. Where Moodle has no specific rule, its guide defers to
  [PSR-12](https://www.php-fig.org/psr/psr-12/) and [PSR-1](https://www.php-fig.org/psr/psr-1/).
- Use Moodle naming: lowercase English filenames; lowercase,
  underscore-separated class, function, and method names; and lowercase PHP
  variables, normally without underscores. Prefix legacy global functions with
  `local_fundus_`.
- Put new autoloaded classes under `classes/` using Moodle namespaces. Preserve
  the Frankenstyle component `local_fundus`; do not substitute generic PHP
  naming rules.
- Use native parameter and return types for new PHP code when compatible with
  the supported Moodle and PHP versions.
- Use complete Moodle-style PHPDoc for classes, functions, and methods. Omit
  the closing `?>` tag in PHP-only files.

## JavaScript

- Follow [Moodle's development policies](https://moodledev.io/general/development/policies)
  and the [Moodle 5.3 module guide](https://moodledev.io/docs/5.3/guides/javascript/modules).
  Prefer vanilla ES modules for new code.
- Use `camelCase` for variables and functions, and `PascalCase` for classes.
  Document exported behavior only when its contract is not clear from the code.

## Shell and YAML

- Follow the existing shell interpreter and safety conventions; quote variable
  expansions and fail clearly on errors.
- Use two-space YAML indentation. Preserve valid Compose/workflow structure and
  keep secrets out of tracked files.

## Commit messages

- Follow [Conventional Commits 1.0.0](https://www.conventionalcommits.org/en/v1.0.0/):
  `type(scope): imperative summary`. The scope is optional.
- Use lowercase types: `feat`, `fix`, `docs`, `test`, `refactor`, `build`, or
  `ci`. Do not use `chore`; select the closest applicable type.
- Use `feat` for new behavior, `fix` for bug fixes, `docs` for documentation,
  `test` for tests, `refactor` for behavior-preserving restructuring, `build`
  for packaging, container, or build setup, and `ci` for CI automation.
- Keep the subject concise, ideally 50 characters or fewer, in the imperative
  mood, with no final period. Keep each commit to one logical change.
- Add a body only when useful to explain why. Wrap body text near 72 characters.
  Mark breaking changes with `!` or a `BREAKING CHANGE:` footer.
- Use this for consistent history only. Do not imply automated releases unless
  the repository has release tooling configured.

See Git's [contribution guidance](https://git-scm.com/docs/MyFirstContribution)
for subject and body writing practices.
