# System Design

UR-Plastic is an academic B2B e-commerce prototype for cosmetic and medical packaging. The following public diagrams summarize the use cases and activity/class diagrams documented in the E-Business final report. They are explanatory reconstructions, not the original diagram files or database migrations.

## Actors and functional scope

| Actor | Main interactions |
| --- | --- |
| Customer | Register/sign in, browse and search products, review details, manage cart, submit regular or bulk orders, view order history, notifications and reviews. |
| Administrator | Manage products and categories, review orders and transactions, update order status, and manage promotions and notifications. |

```mermaid
flowchart LR
    Customer([Customer]) --> Account[Account and profile]
    Customer --> Catalog[Browse catalog]
    Customer --> Cart[Cart and checkout]
    Customer --> Bulk[Bulk quantity request]
    Customer --> History[Order history and notifications]
    Customer --> Review[Product reviews]
    Admin([Administrator]) --> Products[Product management]
    Admin --> Orders[Order management]
    Admin --> Transactions[Transaction monitoring]
    Admin --> Promotions[Promotion management]
```

## Order journey

```mermaid
flowchart TD
    A[Browse catalog] --> B[Select item and quantity]
    B --> C{Bulk order criteria met?}
    C -- Yes --> D[Bulk order request form]
    C -- No --> E[Cart or regular checkout]
    D --> F{Valid input?}
    E --> F
    F -- No --> G[Correct order information]
    G --> F
    F -- Yes --> H[Order created]
    H --> I[Simulated payment]
    I --> J{Payment validation}
    J -- Invalid --> K[Order remains pending]
    J -- Valid --> L[Admin processes order]
    L --> M[Pack and select shipping service]
    M --> N[Record shipment and update status]
```

The bulk-order branch represents the planned interaction described in the report. No exact minimum quantity or production payment gateway is asserted here.

## Conceptual object relationships

The coursework's class-diagram explanation identifies users, a login function, shopping carts, products, orders and payments. This diagram summarizes those relationships conceptually; it does not claim to reproduce the physical SQL schema or exact database cardinalities beyond the documented design.

```mermaid
erDiagram
    USER ||--|| SHOPPING_CART : has
    USER ||--o{ ORDER : places
    SHOPPING_CART }o--o{ PRODUCT : contains
    ORDER ||--o| PAYMENT : associated_with
```

## Development approach

```mermaid
flowchart LR
    Plan[Planning] --> Design[Wireframe and UML]
    Design --> Build[Web code and database]
    Build --> Test[Functional testing]
    Test --> Maintain[Maintenance planning]
```

Planning identified user needs and core features. Design used Figma and UML diagrams. Implementation combined the interface, application logic and database. Functional testing covered login, product search, cart, checkout, payment and order management. Maintenance was considered as a future operational activity.
