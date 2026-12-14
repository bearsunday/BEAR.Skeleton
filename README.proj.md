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

## Documentation

- [Observing requests and the cache](docs/observe.md) — what each request records, and how to read it
- API docs — `composer doc` generates them in `docs/`; start at `docs/index.html` (generated)

## Links

- [BEAR.Sunday](https://bearsunday.github.io/)
- [BEAR.Kata](https://github.com/bearsunday/BEAR.Kata) — implementation patterns with source and tests, also installable as a Claude Code plugin
