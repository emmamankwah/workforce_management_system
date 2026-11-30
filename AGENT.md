# Agent Guidance

## Project overview

This repository is an EN.AR workforce management web application built with Laravel 12 and PHP 8.2+. It uses Blade views, Vite, and MySQL in the documented deployment setup. The project is under development; check the current implementation rather than assuming every feature described in the README is complete.

## Project conventions

- Keep changes focused and follow existing Laravel naming, formatting, and folder conventions.
- Put HTTP routes in `routes/web.php`, request handling in `app/Http/Controllers`, shared views in `resources/views`, and frontend assets in `resources/css` and `resources/js`.
- The README specifies raw SQL through Laravel's `DB` facade for workforce data and an existing manually managed schema. Follow that approach for those tables unless the task explicitly changes the architecture. Use parameter binding for all values; never interpolate user input into SQL.
- The repository also contains Laravel's default Eloquent `User` model and scaffold migrations. Do not assume these match the workforce database schema; inspect the actual schema and related code before changing database access.
- Enforce authentication and authorization on the server for protected routes. Hiding UI actions alone is not access control.
- Treat demo behavior and hard-coded dashboard data as placeholders, not as production implementations.
- Preserve existing UI patterns in Blade and CSS; avoid unrelated visual or architectural rewrites.
- Never add credentials or other secrets to source control. The repository currently has `.env.example`; configure a local `.env` from it as needed and keep it untracked.

## Validation

- Run the narrowest relevant tests, then `php artisan test` for backend changes when PHP dependencies are installed.
- Run `npm run build` for frontend asset changes when Node dependencies are installed.
- Database-dependent tests should use the test configuration in `phpunit.xml` (SQLite in memory), unless the change specifically requires validating the documented MySQL schema.
- If a command cannot run because PHP, Composer, Node, or dependencies are unavailable, report that limitation rather than claiming the change passed.

## Useful commands

```text
php artisan test
npm run build
```
