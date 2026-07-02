# Contributing

## Quality gates

Every change must keep all four gates green:

```bash
composer lint            # ECS code style
composer stan            # PHPStan, level max (zero baseline)
composer test            # unit + mocked integration tests
composer validate --strict
```

PHPStan runs at `level: max` with no baseline file — do not introduce one.

## Conventions

- Branch off `main`, one topic per pull request.
- The package follows [Semantic Versioning](https://semver.org). Public API
  is everything under `Kount\` except `Kount\Http\Transport` and
  `Kount\Serialization\` (internal plumbing).
- Document user-facing changes in `CHANGELOG.md` under `[Unreleased]`.

## Release checklist

1. Move the `[Unreleased]` notes in `CHANGELOG.md` under a new
   `## [X.Y.Z] - YYYY-MM-DD` heading.
2. Bump `SDKConfiguration::SDK_VERSION` to the same `X.Y.Z` (it feeds the
   User-Agent header).
3. Commit, then tag `vX.Y.Z` and push the tag — Packagist derives installable
   versions from git tags.
