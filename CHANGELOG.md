# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added
- `.github/workflows/story-docs.yml` builds Story Docs as HTML on each push to the default branch and uploads it as an artifact. Set `PUBLISH_TO: github-pages` in the file to deploy it to GitHub Pages instead

## [1.21.0] - 2026-12-17

### Changed
- Requires `bear/event-sourcing` ^0.5 and `bear/devtools` ^1.12, so a new project gets `bear/query-repository` 1.22. `DevModule` passes itself to `DevObservationModule`, as 0.5 requires

## [1.20.1] - 2026-12-17

### Changed
- `AppModule` loads `env.json` from `$this->appMeta->appDir`

## [1.20.0] - 2026-12-17

### Added
- A story row can upload files with `files` (field name => path), which `ResourceStoryTest` passes to `assertStory()`
- `src/Module/ProdModule.php` installs `ReadOnlyAppModule`, so a `prod-` context writes `var/tmp` and `var/log` under `sys_get_temp_dir()` and the project can be packed with `Compiler::phar()`. To write elsewhere, pass the directories to `ReadOnlyAppModule`

### Changed
- Requires `bear/devtools` ^1.11.1 and `bear/coding-standard` ^0.2

### Removed
- `composer metrics` and `phpmetrics.json`. PhpMetrics was not installed, so the script failed, and so did `composer build`, which ran it last

### Fixed
- A new project starts without the Skeleton's `CHANGELOG.md`
- `composer phpmd`, and with it `composer tests`, passes on PHP 8.6 without notices: PHPMD runs in one process (`--threads 1`) and hides PHP notices

## [1.19.0] - 2026-12-15

### Added
- Story tests in `tests/Story/`: each story in `Stories.php` is a URI that follows links. `ResourceStoryTest` runs it in process and compares the requests made with the approved snapshot in `tests/Story/golden/`; `HttpStoryTest` runs it over HTTP and logs the exchange in `tests/Http/log/http/`
- `composer story:accept` approves a changed snapshot, and `composer story:docs` generates Story Docs in `docs/stories/`
- `composer cache get /` requests a page in `dev-cache-cli-hal-app`, with a local cache store for development, so a CLI request shows hits as `composer serve` does
- `composer-require-checker.json` lists `DevObservationModule`: `DevModule` uses it from bear/event-sourcing, a development dependency, and only development contexts load `DevModule`
- `AGENTS.md` (imported by `CLAUDE.md`) points coding agents at the README, `composer tests`, the BEAR.Sunday manual for LLMs, and BEAR.Kata

### Changed
- `tests/Hypermedia/WorkflowTest` and `tests/Http/WorkflowTest` are replaced by the story tests
- The `dev-` context records each request's resource requests together with their cache decisions (bear/event-sourcing `DevObservationModule`, added to `require-dev`) in `var/log/{context}/events`, instead of the cache decisions alone in `var/log/{context}/query-repository`
- Requires PHP 8.3
- Every other dependency now names the newest version it can resolve to instead of a range: `bear/*`, `ray/*`, `symfony/cache` 7.4 or 8 and PHPUnit 12 or 13 (8 and 13 on PHP 8.4.1 and later), Psalm 7 with `bear/security` 0.4, PHPStan and PHPMD. `composer tests`'s `phpmd` script moved to PHPMD 3's `analyze` CLI
- Requires bear/devtools 1.9 and bear/event-sourcing 0.4
- Code is checked with bear/coding-standard (`<rule ref="BearSunday">`): the Doctrine standard plus the BEAR.Sunday rules, including the excludes `phpcs.xml` used to list itself
- `roave/security-advisories` removed from `require-dev`
- The README of a new project has five sections (Description, Setup, Usage, Documentation, Links), and links to BEAR.EventSourcing for what each request records

### Fixed
- `.gitignore` ignores `var/build/`, where bear/package writes each context's compiled DI scripts when the app or its tests run

## [1.18.0] - 2026-11-11

### Added
- `dev-` context (`DevModule`) records the cache log to `var/log/{context}/query-repository`, keeping the latest 10; `cache-` (`CacheModule`) stores cacheable resources in the store production uses

### Changed
- `composer page` and `composer app` run in `dev-cli-hal-app` / `dev-cli-hal-api-app`, or in the context `BEAR_CONTEXT` names
- `composer serve` runs in `dev-cache-hal-app`: responses are cached as in production and the cache log is recorded

## [1.17.0] - 2026-08-27

### Changed
- `bin/compile.php` builds the compiler directly: `new Compiler('BEAR\Skeleton', $context, dirname(__DIR__))`. `Compiler::fromInjector()` is gone in `bear/package` 1.24

### Removed
- `APP_WRITE_DIR`, and the write directory the entries took: an application declares where it writes in its own `ProdModule`, with `BEAR\Package\Module\ReadOnlyAppModule`

## [1.16.0] - 2026-08-17

An application directory can be read-only - a container image, a Phar archive - so the entries take a
write directory. Without `APP_WRITE_DIR` nothing changes: the application writes under its own `var/`.

### Added
- `APP_WRITE_DIR` on the entries: `public/index.php`, `bin/app.php`, `bin/page.php` and `bin/compile.php` read it and pass it on (#146)

### Changed
- `Injector::getInstance($context, $writeDir)` delegates to `BEAR\Package\Injector`; the `$tmpDir` and `$logDir` arguments are gone (#146)
- `Bootstrap::__invoke()` takes the write directory as a fourth argument (#146)
- Requires PHP `^8.2`, the floor `bear/package` already had, and `bear/package` `^1.22` (#146)
- `bin/compile.php` loads `.compile.php` when it is present (#141)

### Fixed
- `src/Install.php` injects `php bin/compile.php prod-app` as the `compile` script into created projects, instead of the deprecated `vendor/bin/bear.compile`
- `Bootstrap` calls `router->match()` inside its `try`, so a malformed request answers through the error handler instead of an uncaught fatal (bearsunday/BEAR.Package#493)

## [1.15.0] - 2026-07-10

### Added
- `bin/compile.php`: `Compiler::fromInjector(Injector::getInstance($context), $context)()`

### Changed
- `Injector::getInstance` builds `Meta` (optional `$tmpDir` / `$logDir` pass-through)
- Require `bear/app-meta` `^1.11` and `bear/package` `^1.21`
- `composer compile` uses `php bin/compile.php` instead of `bear.compile`

## [1.14.0] - 2026-01-11

### Added
- security.yml, apidoc.yml, alps.yml workflows
- Continuous integration triggers for push/PR

### Changed
- Workflows on PHP 8.5
- Keep `.github` on project installation
- psalm.xml taint analysis configuration

[Unreleased]: https://github.com/bearsunday/BEAR.Skeleton/compare/1.21.0...1.x
[1.21.0]: https://github.com/bearsunday/BEAR.Skeleton/compare/1.20.1...1.21.0
[1.20.1]: https://github.com/bearsunday/BEAR.Skeleton/compare/1.20.0...1.20.1
[1.20.0]: https://github.com/bearsunday/BEAR.Skeleton/compare/1.19.0...1.20.0
[1.19.0]: https://github.com/bearsunday/BEAR.Skeleton/compare/1.18.0...1.19.0
[1.18.0]: https://github.com/bearsunday/BEAR.Skeleton/compare/1.17.0...1.18.0
[1.17.0]: https://github.com/bearsunday/BEAR.Skeleton/compare/1.16.0...1.17.0
[1.16.0]: https://github.com/bearsunday/BEAR.Skeleton/compare/1.15.0...1.16.0
[1.15.0]: https://github.com/bearsunday/BEAR.Skeleton/compare/1.14.0...1.15.0
[1.14.0]: https://github.com/bearsunday/BEAR.Skeleton/compare/1.13.0...1.14.0
