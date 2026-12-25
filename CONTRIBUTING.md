# Contributing

Contributions are welcome. Please open an issue to discuss substantial changes before submitting a pull request.

## Development

- Use PHP 8.3 or a compatible version and install dependencies with `composer install`.
- Write code, comments, documentation, issues, and pull requests in English.
- Follow PSR-12 at a minimum and use PSR-4 namespaces.
- Use LF line endings for source code; Git normalizes text files to LF.
- Add tests for behavior changes and run the relevant tests before submitting a pull request.
- Use PHPUnit for tests, PHPStan for static analysis, and PHP_CodeSniffer for coding standards.

When `src/` contains PHP files, run the same checks as GitHub Actions locally:

```bash
vendor/bin/phpstan analyse
vendor/bin/phpcs --standard=PSR12 src
```

## Pull requests

Keep changes focused, describe their purpose, and include relevant test results. Contributions are licensed under the project's [MIT License](LICENSE).
