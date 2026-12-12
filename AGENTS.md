# Lashop audit workflow

Use the five repo-local `.agents/skills/*/SKILL.md` workflows when asked to repeat the audit. Read the selected skill and `.agents/audit/collect.php` first. During an initial scan, run the specified collector, record the command and output, and leave interpretation and source edits for the separate verification phase.

Run commands from the application root. Use the testing configuration supplied in `phpunit.xml` for feature tests. Treat committed evidence as a historical record and write fresh runs to new files.
