# Audit skills

Codex discovers project skills in `.agents/skills/`. Each source link below points to the exact Git revision installed. The skill definitions, supporting rules, and source licenses are included. The `SKILL.md` files were read before use. The external skills were installed by copying the reviewed files, so the run used no upstream installer or script. [Install record and file hashes](evidence/final/upstream-skills-install.txt)

| Area | Installed skill and source | Work on Lashop |
| --- | --- | --- |
| Security | [laravel-owasp-security](https://github.com/AsyrafHussin/agent-skills/tree/6c9bfb8899adc4c00dd9fc37fcd7952079a944ee/skills/laravel-owasp-security) | Trace authorization and CSRF, check bound SQL and mass assignment, and review dependency advisories. |
| Performance | [frontend-performance-review](https://github.com/me-shaon/agent-skills/tree/1050eba66de1eb9fc136d3ba19323d163e3a4ffc/skills/frontend-performance-review) | Review Blade, Vite, and images. Check built assets and the storefront, brand filter, and cart in the browser. |
| Database | [laravel-database-optimization](https://github.com/AsyrafHussin/agent-skills/tree/6c9bfb8899adc4c00dd9fc37fcd7952079a944ee/skills/laravel-database-optimization) | Find product reads inside loops and compare query counts under SQLite. |
| Code review | [laravel-best-practices](https://github.com/laravel/boost/tree/1caa4f209ed16a0d0cee120813db9f9af078c522/.ai/laravel/skill/laravel-best-practices) | Review routing, validation, and transactions around the affected controllers and cart service. |
| Testing | [laravel-testing](https://github.com/AsyrafHussin/agent-skills/tree/6c9bfb8899adc4c00dd9fc37fcd7952079a944ee/skills/laravel-testing) | Use Pest feature tests to check redirects, stored order lines, and rejected writes. |

## Run the review

Open this repository in Codex and invoke the skill by its directory name. The first scan used five locally written workflows in the same directory: `laravel-security-audit`, `laravel-performance-audit`, `laravel-database-audit`, `laravel-architecture-audit`, and `laravel-testing-audit`. Each calls the project collector with its matching area. The exact commands are in the [README](../README.md#review-and-reproduce). The collector needs read access to this checkout and permission to run PHP, ripgrep, and the local Laravel commands. Package audits and dependency installation require registry access.

The [initial logs](evidence/initial/) are from before the fixes. The external skills were added later and applied to the unchanged upstream commit in a separate [read-only replay](evidence/final/upstream-skills-baseline-replay.txt). The [findings log](INITIAL_FINDINGS.md) ties the collector output to verification.

## Scope

The security review used local fixtures, code inspection, route checks, and registry advisories. React and Inertia guidance was outside this Blade project's scope. Public hosting and its access policies require separate review.
