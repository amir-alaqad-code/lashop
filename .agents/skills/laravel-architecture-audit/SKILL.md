---
name: laravel-architecture-audit
description: Collect Laravel route, transaction, state-change and error-boundary evidence for a code review.
metadata:
  version: "1.0.0"
---

# laravel-architecture-audit

This project-local skill uses a deterministic collector adapted from Laravel Boost `laravel-best-practices` architecture, routing and error-handling rules. See `docs/SKILLS_MANIFEST.md` for pinned upstream references.

1. Read this file and inspect `.agents/audit/collect.php` before execution.
2. From the application root, after the local dependencies and environment are ready, run `php .agents/audit/collect.php architecture`.
3. Capture stdout and stderr, including the timestamp, versions, matched source lines, and exit code. During the initial scan, record those results verbatim. Leave source interpretation and code edits for independent verification.
4. Collect transactions and writes, fallbacks and validation, and route bindings. In independent verification trace one normal entry point and compare the persisted state or response with the adjacent application contract before proposing any extraction.

Requires project read access, PHP and ripgrep. Git metadata is used when available. Artisan may produce ignored local cache files; the testing skill uses the suite's in-memory SQLite configuration. No external service or credential is required by the collector.
