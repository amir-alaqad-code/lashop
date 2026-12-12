---
name: laravel-testing-audit
description: Run Laravel feature/unit tests and inventory test assertions and isolation before regression work.
metadata:
  version: "1.0.0"
---

# laravel-testing-audit

This project-local skill uses a deterministic collector adapted from Laravel Boost `testing-best-practices` and its endpoint and isolation rules. See `docs/SKILLS_MANIFEST.md` for pinned upstream references.

1. Read this file and inspect `.agents/audit/collect.php` before execution.
2. From the application root, after the local dependencies and environment are ready, run `php .agents/audit/collect.php testing`.
3. Capture stdout and stderr, including the timestamp, versions, matched source lines, and exit code. During the initial scan, record those results verbatim. Leave source interpretation and code edits for independent verification.
4. Run the existing Artisan test suite. Collect feature assertions and test environment selectors. Keep generated coverage hypotheses out of the collection stage; verify behavior using deterministic fixtures, observable responses and database state in the independent phase.

Requires project read access, PHP and ripgrep. Git metadata is used when available. Artisan may produce ignored local cache files; the testing skill uses the suite's in-memory SQLite configuration. No external service or credential is required by the collector.
