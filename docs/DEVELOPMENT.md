# Local development

PHP and Composer run inside Docker so that every machine uses the same PHP 8.3 toolchain.
Node.js (20+) runs on the host for the Vite asset pipeline.

```bash
cp .env.example .env
touch database/database.sqlite
docker compose build app
docker compose run --rm --no-deps app composer install
docker compose run --rm --no-deps app php artisan key:generate
docker compose run --rm --no-deps app php artisan migrate --seed
npm install
npm run build          # or: npm run dev
docker compose up app  # http://localhost:8000
```

Run the test suite:

```bash
docker compose run --rm --no-deps app php artisan test
```

`vendor/` is stored in the `vendor` Docker volume for fast I/O; it is not visible on the host.
To use MariaDB locally instead of SQLite, start `docker compose up mariadb` and set the
`DB_*` variables in `.env` (host `mariadb`, port 3306).
