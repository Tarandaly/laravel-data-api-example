# Changelog

All notable changes to this example are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this example adheres to
[Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Fixed

- The README and the home page told users to choose "Add data → Web app (API)" and said Tarandaly adds the tables
  itself. They now give the real path: **Connections** → **Connect a database** → **Web app**, **Test connection**,
  save, then **Import a table…** for each table. Tarandaly never creates tables or columns in the application.

## [1.0.0] - 2026-12-06

First release: a small shop on Laravel 13 that publishes its tables to the Tarandaly desktop app with
[tarandaly/laravel-data-api](https://github.com/Tarandaly/laravel-data-api) 1.0.

### Added

- Four tables published as resources, each showing a part of the package: countries (read-only), customers
  (relation, select and multi-select fields, a decimal limit, Markdown notes, deletion refused while they have
  invoices), products (UUID keys, a unique SKU) and invoices (numbers given by the server, dates checked on the
  saved values, `paid_at` filled when paid, only drafts deleted).
- `InvoicePolicy` for tokens that act as a user, with a manager and a clerk in the seeders.
- Seeders with ten countries, ten customers (two with Arabic names), eight products and ten invoices, and
  factories for the tests.
- A home page, answering only in the local and testing environments, that shows how to connect Tarandaly, adds
  customers from the web side and follows the change feed.
- Feature and unit tests of the API and the page, and a workflow that runs them on PHP 8.3 to 8.5 with a Pint
  check.
- A README on running the example, creating a token, connecting Tarandaly and what to try.

[Unreleased]: https://github.com/Tarandaly/laravel-data-api-example/compare/v1.0.0...HEAD
[1.0.0]: https://github.com/Tarandaly/laravel-data-api-example/releases/tag/v1.0.0
