---
name: laravel-database-audit
description: Collect Laravel Eloquent relationship and index review signals for N+1, hydration and query-plan follow-up.
metadata:
  version: "1.0.0"
---

# laravel-database-audit

This project-local skill uses a deterministic collector adapted from Laravel Boost database performance rules and me-shaon `migration-index-reviewer`. See `docs/SKILLS_MANIFEST.md` for pinned upstream references.

1. Read this file and inspect `.agents/audit/collect.php` before execution.
2. From the application root, after the local dependencies and environment are ready, run `php .agents/audit/collect.php database`.
3. Capture stdout and stderr, including the timestamp, versions, matched source lines, and exit code. During the initial scan, record those results verbatim. Leave source interpretation and code edits for independent verification.
4. Collect relationship declarations, eager loads, iteration/access sites and schema indexes. In independent verification use SQLite query capture on a fixed fixture; require an observed query pattern and an EXPLAIN plan before claiming an index deficiency.

Requires project read access, PHP and ripgrep. Git metadata is used when available. Artisan may produce ignored local cache files; the testing skill uses the suite's in-memory SQLite configuration. No external service or credential is required by the collector.
