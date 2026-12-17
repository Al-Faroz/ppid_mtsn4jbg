# Agent Instructions — PPID MTsN 4 Jombang

1. Before any task, read `docs/00-ringkasan-ai.md` and `docs/STATUS.md`, then the documents relevant to the active stage.
2. The Master Documents are the source of truth. Follow `docs/09-yang-tidak-boleh-dilakukan-ai.md`; conflict priority is `09 > 11/12 > other docs > old Excel`.
3. Work linearly. One branch per stage; do not create parallel implementation branches for the same stage and do not commit stage work directly to `main`.
4. Do not create custom CodeIgniter migrations. Application schema belongs in `database/schema.sql` plus immutable patch SQL. Shield/Settings tables come only from official package migrations exported to `database/vendor-shield.sql`.
5. Keep SQL compatible with the versions and rules in `docs/12-skema-database.md`. JSON payload columns use LONGTEXT.
6. Local development uses PHP 8.2.12 / XAMPP and PowerShell. Verify hosting PHP and database separately before deployment; never assume the hosting runtime matches local.
7. Use the isolated `ppid_test` database for PHPUnit. Never point tests at the application database.
8. Do not hardcode database-managed menus, pages, categories, years, or metrics. Pages reference reusable objects; do not duplicate object content into pages.
9. Do not add an internal News module or internal public-service forms. WordPress news is only a homepage grid; external service links come from Settings.
10. Do not commit `.env`, credentials, `vendor/`, runtime data, or user uploads. Do not expose secrets in logs.
11. Every implementation change needs tests and a manual verification note. Update `docs/STATUS.md` at the end of the work session.
12. Keep terminology consistent with the Master Documents. When unclear, use the approved default in `docs/OPEN-QUESTIONS.md` and record the decision rather than inventing new scope.
