# CargoTrace REST API

Base URL: `http://127.0.0.1:8000/api`

All requests and responses use JSON. For protected endpoints, send `Authorization: Bearer <token>`. Validation errors return 422, missing/invalid authentication returns 401, insufficient role returns 403, and unavailable resources return 404.

## Authentication

| Method | Endpoint | Access | Purpose |
|---|---|---|---|
| POST | `/register` | Public | Register a customer |
| POST | `/login` | Public | Issue a Sanctum bearer token |
| POST | `/logout` | Authenticated | Revoke current token |
| GET | `/user` | Authenticated | Return the current user |

Example login request:

```json
{"email":"customer@example.com","password":"change-this-password"}
```

## Shipments

| Method | Endpoint | Access | Purpose |
|---|---|---|---|
| GET | `/shipments` | Authenticated | Search, filter, and paginate; customers see their own shipments |
| POST | `/shipments` | Admin/operator | Create shipment |
| GET | `/shipments/{id}` | Authenticated | Shipment details; customers must own it |
| PUT/PATCH | `/shipments/{id}` | Admin/operator | Update cargo and ETA data |
| DELETE | `/shipments/{id}` | Admin | Soft-delete shipment |
| GET | `/shipments/{id}/tracking` | Authenticated | Chronological tracking history |
| POST | `/shipments/{id}/tracking` | Admin/operator | Append a tracking event |
| GET | `/shipments/{id}/exceptions` | Authenticated | List exceptions |
| POST | `/shipments/{id}/exceptions` | Admin/operator | Open an exception |
| PATCH | `/exceptions/{id}` | Admin/operator | Update exception status |

List filters: `q`, `status`, `carrier_id`, `origin_location_id`, `destination_location_id`, `date_from`, `date_to`, `delayed`, `sort`, `direction`, and `per_page` (maximum 50). Shipment status must follow `CREATED → BOOKED → PICKED_UP → IN_TRANSIT → DELIVERED`; status updates are recorded in tracking history.

## Related resources and external integrations

| Method | Endpoint | Access | Purpose |
|---|---|---|---|
| GET/POST | `/carriers` | Authenticated / admin for POST | List or add carriers |
| GET/POST | `/locations` | Authenticated / admin for POST | List or add locations |
| GET | `/integrations/geocode?q=Singapore` | Admin/operator | Find coordinates using Open-Meteo Geocoding |
| GET | `/integrations/weather/{shipment}` | Authenticated | Current weather near latest known point or destination |

Weather is contextual information only. It is not used as evidence or prediction of a shipment delay. The web shipment page provides the same weather lookup and displays the provider attribution.
