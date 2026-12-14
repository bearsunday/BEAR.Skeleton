# BEAR.Skeleton

## Description

Write what this app does in one or two sentences.

## Setup

Requires PHP {php} or later and Composer.

```bash
composer install
```

## Usage

```bash
composer page get /
composer tests
```

```bash
composer serve
```

Open http://127.0.0.1:8080/ in a browser. `composer run-script --list` shows the other commands.

| Command | Context | Cache store |
|---|---|---|
| `composer page`, `composer app` | `dev-cli-hal-app`, `dev-cli-hal-api-app` | none |
| `composer cache` | `dev-cache-cli-hal-app` | local (APCu or files) |
| `composer serve` | `dev-cache-hal-app` | local (APCu or files) |

`dev-` contexts record each request as a tree in `var/log/{context}/events`: `vendor/bin/stree var/log/dev-cli-hal-app/events/latest.json`.

With a cache store, an edited resource shows after you restart the server (APCu) or delete `var/tmp/{context}/cache`.

## Documentation

- [Observing requests](https://github.com/bearsunday/BEAR.EventSourcing#what-dev-observation-produces) — what each request records in the `dev-` contexts
- API docs — `composer doc` generates them in `docs/`; start at `docs/index.html` (generated)
- Story Docs — `composer story:docs` generates them in `docs/stories/`. On each push to the default branch, `.github/workflows/story-docs.yml` builds them as HTML and uploads the run's `story-docs` artifact; read it with `gh run download <run-id> --name story-docs --dir story-docs` and `php -S 127.0.0.1:8080 -t story-docs`. Set `PUBLISH_TO: github-pages` in the workflow to deploy them to GitHub Pages instead (Settings > Pages > Source: GitHub Actions). A deploy replaces the whole site, including one published by `alps.yml` or `apidoc.yml`, and in a private repository it fails unless the site is private, which GitHub Enterprise Cloud offers

## Links

- [BEAR.Sunday](https://bearsunday.github.io/)
- [BEAR.Kata](https://github.com/bearsunday/BEAR.Kata) — implementation patterns with source and tests, also installable as a Claude Code plugin
