# Shift Sales Report

Shows how much each chatter shift sells, per model and overall, for the OnlyFans accounts connected to a [Fans API](https://fansapi.com) team.

Laravel 13, PostgreSQL, Redis + Horizon, React (Inertia, TypeScript).

## Run it

Requires PHP 8.3+ (`pdo_pgsql`, `redis`, `pcntl`), Composer, Node 22+ and Docker.

```bash
cp .env.example .env          # set FANSAPI_KEY
docker compose up -d          # PostgreSQL and Redis
composer install
npm install
php artisan key:generate
php artisan migrate --seed
composer run dev              # web server, Horizon, scheduler, Vite
```

Open http://localhost:8000 and sign in as the seeded `test@example.com` (password: the default in `database/factories/UserFactory.php`).

The first sync starts with the next 15-minute tick. To start it immediately run `php artisan sales:sync`. Horizon is at `/horizon`.

`composer run dev:web` starts the page without the scheduler and Horizon, so it makes no API calls.

## Design

**Backend: Domain-Driven Design.** The code is in `app/Domains`, one folder per business area: `Shift`, `Creator`, `Sale`, `ShiftReport`, `FansApi` and `Auth`. Inside a domain each kind of class has its own folder: `Actions` (one operation per class), `Jobs`, `Models` with their query conditions in `Models/Scopes`, `Data`, `Enums` and `Contracts`. Fans API sits behind two small interfaces and is called through a [Saloon](https://docs.saloon.dev) connector with one request class per endpoint, so the sync and the report do not depend on the API's details.

**Frontend: Feature-Sliced Design.** React with Inertia and Tailwind in `resources/js`, split into layers where each one imports only from the layers below it: `app`, `pages`, `widgets`, `features`, `entities`, `shared`.

## Main decisions

**Shifts.** The app runs in EST (the timezone in `config/app.php`), so every time in the database is stored in EST, and each sale is assigned to a shift by its time of day. A sale at 2am belongs to the 9pm shift that started the evening before. The shift configuration is rejected at boot if the shifts leave a gap or overlap.

**No lost or double-counted sales.** The API returns transactions newest first, one page per request. Each model has a cursor that moves only when a sync has walked all the way back to where the previous one ended. Every page is saved together with a checkpoint, so an interrupted sync resumes from the page it stopped at. Sales are upserted on the API's transaction ID, so seeing one twice updates it instead of adding it.

**Retries.** Three layers: the HTTP client retries connection errors, 429 and 5xx with backoff; Horizon retries the job after 30s, 2m and 5m; the next scheduled run continues from the same checkpoint. Errors that cannot fix themselves (bad key, no credits) are not retried.

**API cost.** The first sync of a model costs one request per 100 sales. After that each run costs one request per model, asking only for sales since the cursor. The model list is refreshed hourly with a single request.

**Report.** The page covers exactly the past 30 days. It reads pre-computed daily totals instead of scanning sales; those totals are rebuilt from the sales in the same transaction whenever sales change, so they cannot drift. Sales the API reports as refunded or charged back are left out. Amounts are stored as integer cents.
