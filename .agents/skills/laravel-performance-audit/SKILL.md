---
name: laravel-performance-audit
description: Inventory Laravel cache use, unbounded hydration and rendered asset size when establishing a performance baseline.
metadata:
  version: "1.0.0"
---

# laravel-performance-audit

This project-local skill uses a deterministic collector adapted from Laravel Boost caching rules and me-shaon `frontend-performance-review`. See `docs/SKILLS_MANIFEST.md` for pinned upstream references.

1. Read this file and inspect `.agents/audit/collect.php` before execution.
2. From the application root, after the local dependencies and environment are ready, run `php .agents/audit/collect.php performance`.
3. Capture stdout and stderr, including the timestamp, versions, matched source lines, and exit code. During the initial scan, record those results verbatim. Leave source interpretation and code edits for independent verification.
4. Collect cache access, result materialization and asset references. Record local built asset bytes if available. In the independent phase use the same route, fixture, warm-up and repetition count when measuring elapsed time; record query count separately from response time.

Requires project read access, PHP and ripgrep. Git metadata is used when available. Artisan may produce ignored local cache files; the testing skill uses the suite's in-memory SQLite configuration. No external service or credential is required by the collector.
