# CargoTrace Entity Relationship Diagram

This ERD reflects the current Laravel migrations. It focuses on CargoTrace business data; Laravel infrastructure tables such as sessions, cache, jobs, password reset tokens, and Sanctum tokens are omitted.

```mermaid
erDiagram
    USERS ||--o{ SHIPMENTS : "customer owns"
    CARRIERS ||--o{ SHIPMENTS : "handles"
    LOCATIONS ||--o{ SHIPMENTS : "origin"
    LOCATIONS ||--o{ SHIPMENTS : "destination"
    SHIPMENTS ||--o{ SHIPMENT_ITEMS : "contains"
    SHIPMENTS ||--o{ TRACKING_EVENTS : "has history"
    SHIPMENTS ||--o{ SHIPMENT_EXCEPTIONS : "has issues"
    LOCATIONS o|--o{ TRACKING_EVENTS : "event location"
    USERS o|--o{ TRACKING_EVENTS : "recorded by"
    USERS o|--o{ SHIPMENT_EXCEPTIONS : "reported by"
    USERS o|--o{ AUDIT_LOGS : "performed by"
    USERS ||--o{ NOTIFICATIONS : "receives logically"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role
        datetime email_verified_at
    }
    CARRIERS {
        bigint id PK
        string name
        string code UK
        string contact_email
        string phone
        boolean is_active
        datetime deleted_at
    }
    LOCATIONS {
        bigint id PK
        string name
        string city
        string country
        decimal latitude
        decimal longitude
        datetime deleted_at
    }
    SHIPMENTS {
        bigint id PK
        string shipment_number UK
        bigint customer_id FK
        bigint carrier_id FK
        bigint origin_location_id FK
        bigint destination_location_id FK
        string cargo_type
        decimal weight_kg
        decimal volume_m3
        datetime expected_departure_at
        datetime expected_arrival_at
        datetime estimated_arrival_at
        string status
        datetime deleted_at
    }
    SHIPMENT_ITEMS {
        bigint id PK
        bigint shipment_id FK
        string sku
        string description
        int quantity
        string unit
        decimal unit_weight_kg
        decimal volume_m3
    }
    TRACKING_EVENTS {
        bigint id PK
        bigint shipment_id FK
        string event_type
        datetime occurred_at
        bigint location_id FK
        decimal latitude
        decimal longitude
        text description
        bigint created_by FK
    }
    SHIPMENT_EXCEPTIONS {
        bigint id PK
        bigint shipment_id FK
        string type
        string severity
        string status
        text description
        datetime detected_at
        datetime resolved_at
        bigint created_by FK
    }
    NOTIFICATIONS {
        uuid id PK
        string notifiable_type
        bigint notifiable_id
        string type
        text data
        datetime read_at
    }
    AUDIT_LOGS {
        bigint id PK
        bigint user_id FK
        string action
        string entity_type
        bigint entity_id
        json details
        string ip_address
    }
```

## Relationship guide

| Relationship | Cardinality | Implementation |
| --- | --- | --- |
| Customer → shipments | One to many | `shipments.customer_id` references `users.id`. Only users with the `customer` role can be selected as shipment owners. |
| Carrier → shipments | One to many | `shipments.carrier_id` references `carriers.id`. |
| Origin / destination → shipments | One to many each | `origin_location_id` and `destination_location_id` both reference `locations.id`. |
| Shipment → items | One to many | `shipment_items.shipment_id` references `shipments.id`. |
| Shipment → tracking events | One to many | `tracking_events.shipment_id` references `shipments.id`; new events preserve the timeline. |
| Shipment → exceptions | One to many | `shipment_exceptions.shipment_id` references `shipments.id`. |
| Location / actor → tracking event | Optional one to many | `location_id` and `created_by` are nullable foreign keys. Coordinates may also be stored directly on the event. |
| Actor → exception / audit log | Optional one to many | `created_by` / `user_id` are nullable foreign keys. |
| User → notifications | Logical one to many | Laravel's polymorphic `notifiable_type` + `notifiable_id` pair; this is **not** a database foreign key. |

`PK` = primary key, `FK` = foreign key, `UK` = unique key. Timestamps (`created_at`, `updated_at`) are omitted from the diagram to keep it readable. `audit_logs.entity_type` + `entity_id` record the affected entity but are not a foreign key. Admins and operators create shipments for customers; customers can only read shipments assigned to their account.
