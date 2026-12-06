# Tarandaly Data API example for Laravel

[![Tests](https://github.com/Tarandaly/laravel-data-api-example/actions/workflows/tests.yml/badge.svg)](https://github.com/Tarandaly/laravel-data-api-example/actions/workflows/tests.yml)
[![License](https://img.shields.io/badge/license-Apache--2.0-blue.svg)](LICENSE)

A small Laravel 13 shop that publishes its customers, products and invoices to the
[Tarandaly](https://desktop.tarandaly.com) desktop app with
[tarandaly/laravel-data-api](https://github.com/Tarandaly/laravel-data-api). Use it to try the package in a few
minutes, or as a model for your own application.

People using Tarandaly browse, filter, create, edit and delete the shop's records in their workspace, also while
offline. This application stays the only place where data is validated, authorized and saved: Tarandaly only
sends HTTP requests.

## What it shows

| Table | What it shows |
|---|---|
| `countries` | A reference table that the API publishes read-only (`$actions = ['read']`). |
| `customers` | Text, a unique email, a phone, a relation, select and multi-select fields with colors, a decimal and Markdown notes; a hook that refuses to delete a customer who has invoices. |
| `products` | UUID keys, a unique SKU, numbers and a boolean. |
| `invoices` | A number the server gives, a rule across two fields, a value the server fills in (`paid_at`), a rule for deletions and a policy for tokens that act as a user. |

Where to look:

* [`app/Tarandaly`](app/Tarandaly): one resource per table, the list of what is published and the rules of each
  table.
* [`config/tarandaly-data-api.php`](config/tarandaly-data-api.php): the configuration of the package, with the four
  resources.
* [`app/Models/Invoice.php`](app/Models/Invoice.php): how the server numbers invoices, wherever they are created.
* [`app/Policies/InvoicePolicy.php`](app/Policies/InvoicePolicy.php): who may change paid invoices and delete
  invoices.
* [`tests/Feature/DataApiTest.php`](tests/Feature/DataApiTest.php): how to test what an application publishes.

## Requirements

* PHP 8.3 or newer, with the `pdo_sqlite` extension
* [Composer](https://getcomposer.org)

## Run it

```bash
git clone https://github.com/Tarandaly/laravel-data-api-example.git
cd laravel-data-api-example
composer setup      # installs, creates .env and the SQLite database, migrates and seeds
php artisan serve   # http://localhost:8000
```

Open <http://localhost:8000>. The page shows the shop, the latest positions of the change feed and a form that adds
a customer from the web side, and refreshes itself every 5 seconds. It has no login, so it only answers when
`APP_ENV` is `local`: do not deploy the example as it is.

The seeders fill the shop without recording changes: Tarandaly downloads the records of a table when you import it,
then follows the changes made afterwards.

## Connect Tarandaly

1. Create a token. It is shown once; only its SHA-256 hash is stored.

   ```bash
   php artisan tarandaly:token "Front desk PC" --ability="*"
   ```

2. In Tarandaly, open **Connections** (under the Data Manager), press **Connect a database** and choose **Web app**.
   Paste `http://localhost:8000/tarandaly` and the token, press **Test connection** (it shows the four tables and
   what the token may do with each), then save.

3. Bring each table in with **Import a table…**, countries and customers first so that their links become relation
   fields. Tarandaly keeps a copy of the records on the computer and sends every change to the application.

Tarandaly never creates tables or columns in the application: what it can see and change is what the resources in
[`app/Tarandaly`](app/Tarandaly) publish. The steps for Tarandaly users are in the
[user guide](https://desktop.tarandaly.com/en/docs/web-apps).

Plain HTTP is accepted from the computer itself only. To connect other computers, serve the application over HTTPS
(behind a proxy, configure
[trusted proxies](https://laravel.com/docs/requests#configuring-trusted-proxies)).

### Things to try

* Edit a customer in Tarandaly: the page shows the change within seconds.
* Add a customer with the form on the page: Tarandaly receives it at its next check for changes.
* Create an invoice in Tarandaly: the server gives it the next number, such as `INV-2026-0011`.
* Set a due date before the issue date, delete an invoice that was sent, or delete a customer who has invoices:
  the server refuses with a message, and Tarandaly shows it.
* Mark an invoice as paid: the server fills in `paid_at`.
* Stop `php artisan serve`, make changes in Tarandaly, then start it again: the changes made offline are sent in
  order.
* Give a token fewer abilities, for example `--ability="customers:read" --ability="invoices:*"`: with it,
  **Test connection** lists only the tables the token may read, and Tarandaly allows only the actions it may use.
* Make a token act as a user, so that [`InvoicePolicy`](app/Policies/InvoicePolicy.php) applies. The seeders create
  the users Manager (id 1) and Clerk (id 2):

  ```bash
  php artisan tarandaly:token "Clerk PC" --ability="*" --user=2
  ```

  With this token, paid invoices cannot be changed and invoices cannot be deleted.
* List and revoke tokens: `php artisan tarandaly:tokens`, `php artisan tarandaly:token-revoke <id>`.

## Use the package in your application

Install [tarandaly/laravel-data-api](https://github.com/Tarandaly/laravel-data-api) and follow its README. This
example was made with the same steps: `composer require tarandaly/laravel-data-api`,
`php artisan tarandaly:install`, `php artisan migrate`, one resource per model, and the resources listed in
`config/tarandaly-data-api.php`.

## Try a local checkout of the package

To try changes to the package with this example, put both repositories side by side and install the package from
your checkout through a local manifest, which Git ignores:

1. Copy `composer.json` to `composer.local.json` and add a path repository to the copy:

   ```json
   "repositories": [
       {
           "type": "path",
           "url": "../laravel-data-api",
           "options": {"symlink": true, "versions": {"tarandaly/laravel-data-api": "1.0.0"}}
       }
   ]
   ```

2. Install with that manifest:

   ```bash
   COMPOSER=composer.local.json composer update tarandaly/laravel-data-api
   ```

   In PowerShell: `$env:COMPOSER = "composer.local.json"; composer update tarandaly/laravel-data-api`.

## Tests

```bash
php artisan test
```

## License

Apache License 2.0, see [LICENSE](LICENSE). The application starts from the Laravel application skeleton, whose
MIT notice is kept in [NOTICE](NOTICE).
