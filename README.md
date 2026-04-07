# Symfony Dashboard Demo

This project delivers a Symfony 7.4 solution built around DDD, CQRS, event-driven processing, asynchronous projection refresh, caching, and optimized read models for a dashboard with more than 100,000 records.

## Project structure

- `src/Dashboard/Domain`: domain entities, events, repository contracts, and read-model DTOs
- `src/Dashboard/Application`: commands, queries, event bus contract, and async message handlers
- `src/Dashboard/Infrastructure`: DBAL repositories, schema manager, synthetic data generator, projection refresher, event bus adapter, and monitoring
- `src/Controller/DashboardController.php`: dashboard delivery layer
- `templates/dashboard/index.html.twig`: table UI
- `tests/Dashboard`: unit tests

## Setup instructions

1. Install dependencies:

   ```bash
   composer install
   ```

2. Bootstrap the schema and seed 120,000 records:

   ```bash
   php bin/console app:dashboard:bootstrap --env=prod
   ```

3. Build the optimized read model asynchronously:

   ```bash
   php bin/console messenger:consume async --limit=1 --env=prod
   ```

4. Start the local Symfony application with PHP's built-in server:

   ```bash
   php -S 127.0.0.1:8000 -t public
   ```

5. Open [http://127.0.0.1:8000/dashboard](http://127.0.0.1:8000/dashboard)

## How to run the project

- The dashboard route is `/dashboard`.
- Pagination is controlled with the `page` query parameter, for example `/dashboard?page=3`.
- The SQLite database is stored at `var/dashboard.db`.

## How to execute unit tests

```bash
php vendor/bin/phpunit
```

## Notes

- The bootstrap command is idempotent unless `--force` is supplied.
- The large seed is documented with `--env=prod` to avoid dev-mode SQL debug overhead during bulk data generation.
- The dashboard page size defaults to 50 rows.
- The app uses only Symfony-compatible packages on PHP 8.2+.
