# Shopify Product Sync

Mono-repo: **backend** (Laravel 10+ GraphQL API) and **frontend** (Vue 3 SPA with Vite). The backend syncs products from Shopify into a local database. Built with **Clean Architecture** (Domain, Application, Infrastructure). Exposes a **GraphQL API** (Lighthouse) and uses **queued jobs** for sync.

---

## TL;DR

- **Shopify is the source of truth** — local DB is a read replica; all product data comes from Shopify.
- **Sync is pull-based** — you run a command (`make sync` / `products:sync`); no webhooks or push.
- **One job per product** — each product is synced in its own queued job for isolation, retries, and observability.
- **Idempotency** — enforced by a unique constraint on `shopify_id`; repeated syncs create or update safely.
- **Stack:** Clean Architecture, GraphQL (Lighthouse), Docker. Run: `make setup` → `make sync` → process queue (`make queue` or `make queue-worker`). See [docs/SYSTEM_DESIGN.md](docs/SYSTEM_DESIGN.md) for flows and diagrams.

---

## How to run

Everything runs via **Docker**. From the project root:

**1. Environment and services**

```bash
cp .env.example .env
docker-compose up -d --build
```

**2. App setup** (once per clone)

```bash
make setup
```

This runs `composer install`, `php artisan key:generate`, and `php artisan migrate` inside the app container.

**3. Sync products and process the queue**

```bash
make clear    # clear config cache so new config (e.g. shopify.php) is loaded
make sync     # dispatches 10 jobs (Faker mock)
# Process jobs (choose one):
make queue    # run 10 times to process 10 jobs, or
make queue-worker   # run worker in foreground (see logs; Ctrl+C to stop)
```

**4. Open the app**

- **Frontend (SPA):** http://localhost:5173 — Vue 3 app that consumes the GraphQL API  
- **Backend HTTP:** http://localhost:8000  
- **GraphQL:** http://localhost:8000/api/graphql (POST, JSON body)

The frontend runs as a separate Docker service and talks to the backend; CORS is configured for `http://localhost:5173`.

### Frontend (simple by design)

The frontend is a **minimal Vue 3 SPA**: it lists products from the GraphQL API and refetches the list every 10 seconds so new or updated products appear after a sync. This keeps the demo simple and avoids extra infrastructure. **To scale**, we would replace this polling with a push or stream-based approach (e.g. **GraphQL subscriptions**, **Server-Sent Events**, or **WebSockets**) so the UI updates in real time when sync jobs complete, without reloading the whole list on a timer.

---

## How to test

### Automated tests (Pest)

From the project root:

```bash
make test
```

Ensure dependencies and DB are ready: `make setup` first if needed. Tests use MySQL from `.env`.

### Manual test of the GraphQL API (e.g. Insomnia)

1. **Request**
   - **Method:** POST  
   - **URL:** `http://localhost:8000/api/graphql`  
   - **Header:** `Content-Type: application/json`  
   - **Body (JSON):**

   ```json
   {
     "query": "query { products { id shopifyId title price active } }"
   }
   ```

2. **Expected**
   - Status **200**, body like: `{ "data": { "products": [ ... ] } }`.

3. **If `products` is empty**
   - Run `make clear` then `make sync`, then process jobs: run `make queue`. Call the query again.

---

## Make commands

| Command           | Description                          |
|-------------------|--------------------------------------|
| `make setup`      | install deps + key + migrate         |
| `make install`    | composer install                     |
| `make key`        | generate APP_KEY                     |
| `make migrate`    | run migrations                       |
| `make test`       | run Pest tests                       |
| `make sync`       | dispatch sync jobs (3 products)      |
| `make queue`      | process one queue job (run N times for N jobs) |
| `make queue-worker` | run queue worker in foreground (see logs)   |
| `make clear`      | clear config/cache/bootstrap cache   |
| `make fix-resolve`| clear + autoload (if binding errors) |

**Running on Windows:** `make` is a Unix tool. On **Windows (native)** it is not available unless you install it (e.g. via [Chocolatey](https://chocolatey.org/) or Git for Windows). The usual options are: **(1)** use **WSL** (Ubuntu in WSL has `make` — run the same commands from the project root in WSL), or **(2)** run the equivalent commands yourself, e.g. `docker-compose run --rm app composer install` for `make install`, `docker-compose run --rm app php artisan test` for `make test`, etc. On **macOS** and **Linux** (and WSL), `make` works as documented.

---

## Troubleshooting

- **"Target class [...] does not exist" / "is not instantiable"**  
  Run from the **project root**, then: `make fix-resolve` and `make install`. Try again.

- **GraphQL returns empty `products`**  
  Sync and process the queue: `make sync` then `make queue` or `docker-compose up -d queue`.

- **Port 8000 not reachable**  
  Ensure `docker-compose up -d` is running and `ports: - "8000:8000"` is set for the `app` service.

- **Frontend can't reach GraphQL (CORS or network)**  
  Backend must be up and CORS must allow the frontend origin. Check `config/cors.php` includes `http://localhost:5173`. Run `make clear` after changing config.

---

## Architecture (summary)

See **[docs/SYSTEM_DESIGN.md](docs/SYSTEM_DESIGN.md)** for diagrams (Mermaid) and flow descriptions.

- **Domain** (`src/Domain/`): Product entity, invariants, no framework.
- **Application** (`src/Application/`): Use cases (sync, list), DTOs, ports (repository, Shopify gateway).
- **Infrastructure** (`src/Infrastructure/`): Eloquent repository, mock Shopify gateway, queue jobs.
- **GraphQL**: Lighthouse; resolvers call Application only (`ListProductsQuery`). No Eloquent in resolvers.

Sync flow: `products:sync` → fetch from gateway → dispatch one job per product → each job runs `SyncSingleProductUseCase` in a transaction (create or update by `shopify_id`). Idempotent; unique constraint on `shopify_id`.

---

## Mono-repo layout

```
/                  # project root
├── docker-compose.yml   # app, frontend, queue, mysql, redis
├── frontend/            # Vue 3 SPA (Vite)
│   ├── src/
│   │   ├── api/         # GraphQL client, product queries
│   │   ├── components/  # AppHeader, AppFooter, ProductCard, ProductGrid, etc.
│   │   ├── composables/ # useProducts
│   │   ├── router/
│   │   ├── styles/
│   │   └── views/       # Home, Products
│   ├── Dockerfile
│   └── package.json
├── src/                 # Backend (Clean Architecture)
├── app/
├── graphql/
└── ...
```

## Project structure (backend, main parts)

```
src/Domain/Product/          # Entity, exceptions
src/Application/Product/     # DTOs, use cases, repository port, ListProductsQuery
src/Application/Shopify/     # Gateway port
src/Infrastructure/          # Repository, MockShopifyGateway, SyncSingleProductJob
app/GraphQL/Queries/         # ProductsResolver → ListProductsQuery
graphql/schema.graphql       # products query
routes/api.php               # POST /api/graphql
config/cors.php              # allowed origins for frontend (e.g. localhost:5173)
```

---

## More detail

- **Why Clean Architecture:** Domain is independent of Laravel/DB/HTTP; testable; clear dependency direction (inward).
- **Why per-item jobs (no batch):** One transaction per product; clear retries and observability; queue-friendly.
- **Idempotency:** `shopify_id` is the key; unique constraint; duplicate insert is handled (load + update).
- **Anti-Corruption Layer:** Gateway returns a simple array; use case maps to `ProductData`; no Shopify types in domain.
- **Evolution:** Real Shopify (implement gateway); webhook to receive sync from shopify instead pull-based; distributed locks if scaling out; events; observability; optional bulk/optimization. **Frontend:** replace 10s polling with push/stream (GraphQL subscriptions, SSE, or WebSockets) for real-time updates when data changes.

Tests: **Unit** (Product invariants, idempotency), **Feature** (repository, sync use case, orchestration, error continuation).
