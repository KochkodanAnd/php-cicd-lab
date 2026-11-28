# PHP CI/CD Laboratory Work

[![PHP CI Application](https://github.com/KochkodanAnd/php-cicd-lab/actions/workflows/php-ci.yml/badge.svg?branch=main)](https://github.com/KochkodanAnd/php-cicd-lab/actions/workflows/php-ci.yml)

## Description

PHP Calculator with automated testing and CI pipeline.

## Features

- Addition and subtraction
- PHPUnit automated testing
- Laravel Pint code quality checks
- GitHub Secrets
- Branch protection
- GitHub Actions

## Running tests

```bash
composer install
./vendor/bin/pint --test
./vendor/bin/phpunit tests/Unit
```

## Author

Andrii Kochkodan

Group: KN-41
