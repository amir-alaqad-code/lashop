---
name: laravel-security-audit
description: Collect a Laravel authorization, CSRF, SQL, Blade escaping, and mass-assignment inventory for a read-only audit.
metadata:
  version: "1.0.0"
---

# laravel-security-audit

This project-local skill uses a deterministic collector adapted from Laravel Boost `laravel-best-practices` security rules. See `docs/SKILLS_MANIFEST.md` for pinned upstream references.

1. Read this file and inspect `.agents/audit/collect.php` before execution.
2. From the application root, after the local dependencies and environment are ready, run `php .agents/audit/collect.php security`.
3. Capture stdout and stderr, including the timestamp, versions, matched source lines, and exit code. During the initial scan, record those results verbatim. Leave source interpretation and code edits for independent verification.
4. Record the resolved middleware with Artisan. Collect raw/dynamic query calls, raw rendering, form tokens, authorization declarations and fill/validation sites. Treat a lexical match as a triage signal. Inspect resolved middleware and the origin of values only during independent verification.

Requires project read access, PHP and ripgrep. Git metadata is used when available. Artisan may produce ignored local cache files; the testing skill uses the suite's in-memory SQLite configuration. No external service or credential is required by the collector.
