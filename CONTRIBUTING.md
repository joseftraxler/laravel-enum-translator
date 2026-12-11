# Contributing

Contributions are welcome.

## Testing

Run the test suite:

```bash
composer test
```

Run static analysis (PHPStan on level max):

```bash
composer stan
```

Check code style:

```bash
composer cs
```

Fix code style:

```bash
composer cs-fix
```

## Pull requests

Before opening a pull request, please ensure:

- tests pass: `composer test`
- code style passes: `composer cs`
- static analysis passes: `composer stan`
- commit messages follow [Conventional Commits](https://www.conventionalcommits.org/) (e.g. `feat: …`, `fix: …`,
  `feat!: …` for breaking changes), releases are generated from them
