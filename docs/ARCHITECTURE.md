# CargoTrace architecture

```mermaid
flowchart LR
    Browser[Browser: Blade, JavaScript, Leaflet, Chart.js]
    Web[Laravel web routes]
    API[Laravel REST API]
    Middleware[Authentication, role and ownership checks]
    Controllers[Controllers and request validation]
    Services[Shipment, tracking, ETA, exception and integration services]
    DB[(MySQL via Eloquent)]
    External[Open-Meteo geocoding and weather]
    Tiles[OpenStreetMap tiles]

    Browser --> Web
    Browser --> API
    Web --> Middleware
    API --> Middleware
    Middleware --> Controllers
    Controllers --> Services
    Controllers --> DB
    Services --> DB
    Services --> External
    Browser --> Tiles
```

HTTP controllers validate input and enforce access. Services apply shipment transitions, tracking chronology, delay assessment, exception lifecycle, and external HTTP calls. Eloquent persists domain records and audit history. External service failures return a user-facing message without blocking the core shipment workflow.
