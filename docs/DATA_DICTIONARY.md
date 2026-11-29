# CargoTrace data dictionary

| Table | Field | Type | Meaning / rule |
|---|---|---|---|
| users | id | bigint, PK | User identifier |
| users | name, email | string | Display name and unique login email |
| users | role | string | `admin`, `operator`, or `customer`; public registration always creates customers |
| carriers | code | string, unique | Stable carrier code |
| carriers | name | string | Carrier display name |
| carriers | is_active | boolean | Controls whether a carrier can be selected for a new shipment |
| locations | name | string | Port, city, depot, or other route point |
| locations | city, country | string | City and ISO 3166-1 alpha-2 country code |
| locations | latitude, longitude | decimal | WGS84 coordinate pair; both can be null when not geocoded |
| shipments | shipment_number | string, unique | Generated customer-facing reference |
| shipments | customer_id | FK users | Customer who owns the shipment |
| shipments | carrier_id | FK carriers | Carrier responsible for movement |
| shipments | origin_location_id, destination_location_id | FK locations | Route endpoints; they must differ |
| shipments | cargo_type | string | High-level cargo classification |
| shipments | weight_kg, volume_m3 | decimal | Optional total cargo dimensions |
| shipments | expected_departure_at, expected_arrival_at | datetime | Planned schedule; arrival must follow departure |
| shipments | estimated_arrival_at | nullable datetime | Latest ETA estimate used for delay comparison |
| shipments | status | string | Server-controlled lifecycle status |
| shipment_items | shipment_id | FK shipments | Parent shipment |
| shipment_items | sku, description | string | Optional item code and required item description when present |
| shipment_items | quantity, unit | integer/string | Item count and unit label |
| shipment_items | unit_weight_kg, volume_m3 | decimal | Optional item dimensions |
| tracking_events | shipment_id | FK shipments | Shipment whose history is extended |
| tracking_events | event_type, occurred_at | string/datetime | Event label and event time; events append to history |
| tracking_events | location_id, latitude, longitude | FK/decimal | Named place and/or point coordinate |
| tracking_events | created_by | nullable FK users | User who recorded the event |
| shipment_exceptions | shipment_id | FK shipments | Shipment requiring attention |
| shipment_exceptions | type | string | One of the supported exception categories |
| shipment_exceptions | severity, status | string | `LOW`/`MEDIUM`/`HIGH`; `OPEN`/`INVESTIGATING`/`RESOLVED` |
| shipment_exceptions | detected_at, resolved_at | datetime | Detection and optional resolution timestamps |
| audit_logs | user_id | nullable FK users | Actor; null means the account was later removed |
| audit_logs | action, entity_type, entity_id | string/bigint | Action and affected record |
| audit_logs | details | JSON | Before/after values or relevant context |
| notifications | notifiable_type, notifiable_id | polymorphic key | User receiving the notification |
| notifications | type, data, read_at | string/text/datetime | Notification content and optional read time |

All domain tables use timestamps. Shipments, carriers, and locations use soft deletes to preserve related history and prevent accidental hard deletion.
