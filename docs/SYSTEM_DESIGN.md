# System Design — Shopify Product Sync

This document describes the system design using **Clean Architecture**, the main flows (sync and read), and how components interact.

---

## 1. High-level architecture (Clean Architecture)

Dependencies point **inward**: Domain has no dependencies; Application depends only on Domain; Infrastructure and delivery (CLI, GraphQL) depend on Application.

```mermaid
flowchart TB
    subgraph Delivery["Delivery / Framework"]
        CLI["CLI\nSyncProductsCommand"]
        GraphQL["GraphQL\nProductsResolver\nLighthouse"]
    end

    subgraph Application["Application (Use Cases)"]
        SyncProducts["SyncProductsUseCase"]
        SyncSingle["SyncSingleProductUseCase"]
        ListProducts["ListProductsQuery"]
        Ports["Ports\nProductRepositoryInterface\nShopifyGatewayInterface\nTransactionManagerInterface"]
    end

    subgraph Domain["Domain"]
        Product["Product entity"]
        Exceptions["Exceptions"]
    end

    subgraph Infrastructure["Infrastructure"]
        EloquentRepo["EloquentProductRepository"]
        MockShopify["MockShopifyGateway"]
        SyncJob["SyncSingleProductJob"]
    end

    CLI --> SyncProducts
    GraphQL --> ListProducts
    SyncProducts --> Ports
    SyncSingle --> Ports
    ListProducts --> Ports
    Ports --> Domain
    EloquentRepo --> Application
    MockShopify --> Application
    SyncJob --> SyncSingle
```

---

## 2. Sync flow (products:sync → queue → DB)

Trigger: `php artisan products:sync` (or `make sync`). One job per product is dispatched; each job runs in its own transaction.

```mermaid
sequenceDiagram
    participant User
    participant CLI as SyncProductsCommand
    participant SyncUC as SyncProductsUseCase
    participant Gateway as ShopifyGatewayInterface
    participant Queue as Laravel Queue
    participant Job as SyncSingleProductJob
    participant SingleUC as SyncSingleProductUseCase
    participant Repo as ProductRepositoryInterface
    participant DB as Database

    User->>CLI: artisan products:sync
    CLI->>SyncUC: execute()
    SyncUC->>Gateway: fetchProducts()
    Gateway-->>SyncUC: raw product list
    loop For each product
        SyncUC->>SyncUC: mapToProductData(raw)
        SyncUC->>Queue: dispatch(SyncSingleProductJob)
    end
    SyncUC-->>CLI: done
    CLI-->>User: "Sync jobs dispatched"

    Note over Queue: Worker processes job (make queue / queue:work)
    Queue->>Job: handle()
    Job->>SingleUC: execute(ProductData)
    SingleUC->>Repo: findByShopifyId(shopifyId)
    Repo->>DB: query
    DB-->>Repo: row or null
    Repo-->>SingleUC: Product or null
    alt New product
        SingleUC->>SingleUC: Product::create(...)
    else Existing product
        SingleUC->>SingleUC: rename / changePrice / setActiveState
    end
    SingleUC->>Repo: save(product)
    Repo->>DB: insert/update
    DB-->>Repo: ok
    Repo-->>SingleUC: done
    SingleUC-->>Job: done
```

---

## 3. Read flow (GraphQL → products)

Trigger: `POST /api/graphql` with query `{ products { id shopifyId title price active } }`.

```mermaid
sequenceDiagram
    participant Client
    participant Lighthouse
    participant Resolver as ProductsResolver
    participant Query as ListProductsQuery
    participant Repo as ProductRepositoryInterface
    participant DB as Database

    Client->>Lighthouse: POST /api/graphql
    Lighthouse->>Resolver: __invoke()
    Resolver->>Query: execute()
    Query->>Repo: listAll()
    Repo->>DB: select products
    DB-->>Repo: rows
    Repo-->>Query: ProductReadDto[]
    Query-->>Resolver: DTOs
    Resolver->>Resolver: map to GraphQL shape
    Resolver-->>Lighthouse: array
    Lighthouse-->>Client: { "data": { "products": [...] } }
```

---

## 4. Component overview

| Layer | Component | Role |
|-------|-----------|------|
| **Delivery** | `SyncProductsCommand` | Entry point for sync; calls `SyncProductsUseCase`. |
| **Delivery** | `ProductsResolver` | GraphQL resolver; calls `ListProductsQuery`, maps to API shape. |
| **Application** | `SyncProductsUseCase` | Fetches from gateway, maps to DTOs, dispatches one job per product. |
| **Application** | `SyncSingleProductUseCase` | One product: load by `shopify_id` or create, then save (in transaction). |
| **Application** | `ListProductsQuery` | Returns all products as `ProductReadDto[]` via repository. |
| **Application** | `ProductRepositoryInterface` | Port: findByShopifyId, save, listAll. |
| **Application** | `ShopifyGatewayInterface` | Port: fetchProducts (raw array). |
| **Application** | `TransactionManagerInterface` | Port: transaction(callback) — abstracts DB transaction logic. |
| **Domain** | `Product` | Entity with invariants; create, rename, changePrice, setActiveState. |
| **Infrastructure** | `EloquentProductRepository` | Implements repository with Eloquent/DB. |
| **Infrastructure** | `LaravelTransactionManager` | Implements transaction manager with Laravel's DB facade. |
| **Infrastructure** | `MockShopifyGateway` | Implements gateway (Faker); can be swapped for real Shopify API. |
| **Infrastructure** | `SyncSingleProductJob` | Queued job; builds `ProductData`, calls `SyncSingleProductUseCase`. |

---

## 5. Data flow (simplified)

```mermaid
flowchart LR
    subgraph Inputs
        Artisan["artisan products:sync"]
        GraphQLReq["POST /api/graphql"]
    end

    subgraph SyncPath["Sync path"]
        A[SyncProductsUseCase]
        B[ShopifyGateway]
        C[Queue]
        D[SyncSingleProductJob]
        E[SyncSingleProductUseCase]
        F[Repository]
    end

    subgraph ReadPath["Read path"]
        G[ProductsResolver]
        H[ListProductsQuery]
        I[Repository]
    end

    subgraph Storage
        DB[(MySQL)]
    end

    Artisan --> A
    A --> B
    A --> C
    C --> D
    D --> E
    E --> F
    F --> DB

    GraphQLReq --> G
    G --> H
    H --> I
    I --> DB
```

---

## 6. Idempotency and concurrency

- **Key:** `shopify_id` (unique constraint in DB).
- **Sync:** Each job runs in a **transaction**. If product exists → load, mutate, save; else create and save. Re-running the same job is idempotent.
- **Retries:** `SyncSingleProductJob` has `tries = 3`; on failure it logs and rethrows so the queue can retry. Other jobs are unaffected.

---

## 7. Dependency injection (bindings)

Configured in `AppServiceProvider`:

- `ProductRepositoryInterface` → `EloquentProductRepository`
- `TransactionManagerInterface` → `LaravelTransactionManager`
- `ShopifyGatewayInterface` → `MockShopifyGateway`

Use cases and resolvers depend on interfaces; the container injects the concrete implementations.

---

*Generated from the project structure and README. For run instructions and troubleshooting, see the main [README](../README.md).*
