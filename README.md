# CargoTrace

CargoTrace is an enterprise-grade B2B logistics visibility and live shipment tracking web platform built with Laravel 12, MySQL, and modern frontend technologies. Designed following the operational standards of global logistics platforms such as Flexport and Maersk, CargoTrace provides end-to-end cargo transparency, route telemetry, status lifecycle enforcement, and exception resolution workflows.

---

## Executive Overview

CargoTrace bridges freight forwarders, logistics operators, and enterprise customers into a unified, transparent operational console:
- **For Customers:** Real-time visibility into assigned orders, interactive route maps, checkpoint timelines, estimated arrival times (ETA), and automated delay alerts.
- **For Logistics Operators:** Centralized order fulfillment, milestone state transitions, waypoint checkpoint logging, and exception management.
- **For Administrators:** Comprehensive user management with role-based access control (RBAC), carrier fleet management, geocoded facility database, and immutable audit logs.

---

## UI/UX Design System & Standards

CargoTrace features a custom B2B enterprise design system built on strict operational ergonomics:

- **Strict Light Mode:** Clean, high-contrast, distraction-free environment.
  - Page Background: Slate-50 (`#F8FAFC`) and Cool Gray (`#F1F5F9`).
  - Surfaces and Panels: Pure White (`#FFFFFF`) with subtle Slate-200 borders (`#E2E8F0`) and soft shadows.
  - Primary Accent: Corporate Blue (`#2563EB`) with soft blue active states (`#EFF6FF`).
- **Typography:**
  - Primary Interface Font: `Plus Jakarta Sans` for clean, contemporary UI reading.
  - Data Monospace Font: `JetBrains Mono` for Tracking IDs (`CT-202611-XXXX`), GPS coordinates, and event timestamps.
- **Iconography:** Monochrome vector icons powered by Lucide Icons via CDN (strict zero-emoji policy across all interfaces).
- **Soft Pastel Status Badges:**
  - `Delivered`: Soft Emerald (`#ECFDF5` / `#047857`)
  - `In Transit`: Soft Corporate Blue (`#EFF6FF` / `#1E40AF`)
  - `Created` / `Booked`: Soft Amber (`#FFFBEB` / `#B45309`)
  - `Delayed` / `Exception`: Soft Rose/Red (`#FEF2F2` / `#B91C1C`)

---

## Key Features & Capabilities

### 1. Interactive Live Map Tracking & Route Telemetry
- Dominant full-height map container powered by Leaflet.js and OpenStreetMap.
- Real-time polyline rendering connecting origin, intermediate checkpoint waypoints, and final destination.
- Floating route summary overlay panel with quick-action telemetry tools.
- Integrated weather telemetry at the latest recorded waypoint via Open-Meteo API.

### 2. Vertical Stepper Timeline
- Chronological, immutable checkpoint event timeline.
- Visual status indicators marking completed hubs, current transit nodes, and pending destinations.
- High-precision timestamp and coordinate logging per checkpoint.

### 3. Executive KPI Dashboard & Analytics
- Metric summary cards (Total Shipments, Active in Transit, Delayed Shipments, Open Exceptions) with vector icon accents.
- Responsive operational charts using Chart.js:
  - Doughnut chart: Distribution of shipments across lifecycle statuses.
  - Horizontal bar chart: Volume breakdown per contracted logistics carrier.

### 4. Advanced Shipment Management & Search
- Full-text search by shipment tracking number and reference code.
- Multi-parameter filtering: Status, carrier, origin facility, destination facility, departure date range, and schedule delay status.
- Itemized manifest recording support (SKU, description, quantity, weight, volume).

### 5. Automated Delay Assessment & Exceptions
- Configurable delay threshold calculation engine.
- Dynamic severity banding (Low, Medium, High) based on scheduled vs. estimated arrival times.
- Incident tracking for customs holds, weather disruptions, port congestion, and cargo damage.

### 6. Security, RBAC & Audit Trails
- Granular three-tier access control (Administrator, Logistics Operator, Customer).
- Strict ownership verification: Customer accounts can only view shipments assigned to them.
- Immutable audit log capturing actor, action, entity, timestamp, and metadata payload.
- REST API secured with Laravel Sanctum bearer token authentication.

---

## Technical Stack

| Layer | Technology |
|---|---|
| Backend Framework | Laravel 12 (PHP 8.2+) |
| Database | MySQL 8.0+ |
| Authentication | Laravel Session Auth (Web) + Laravel Sanctum (REST API) |
| Frontend Engine | Laravel Blade Templates + Tailwind CSS v4 |
| UI Icons | Lucide Icons (Vector CDN) |
| Typography | Google Fonts (Plus Jakarta Sans & JetBrains Mono) |
| Mapping Engine | Leaflet.js + OpenStreetMap Tiles |
| Data Visualization | Chart.js 4.x |
| External APIs | Open-Meteo Geocoding API & Weather Forecast API |

---

## Prerequisites

Ensure your environment meets the following requirements:
- PHP 8.2 or newer with extensions: `pdo_mysql`, `mbstring`, `openssl`, `bcmath`, `curl`, `json`, `xml`.
- Composer 2.x
- MySQL 8.0 or newer
- Node.js 18+ and npm (optional for frontend bundling)

---

## Installation & Setup

### 1. Clone & Install Dependencies

```bash
git clone https://github.com/your-org/cargotrace.git
cd cargotrace
composer install
```

### 2. Environment Configuration

Copy the example environment file and generate the application encryption key:

```bash
cp .env.example .env
php artisan key:generate
```

### 3. Database Setup

Configure your database credentials in the `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cargotrace
DB_USERNAME=root
DB_PASSWORD=your_password
```

Run database migrations and populate seed data (including demo carriers, facilities, and initial users):

```bash
php artisan migrate --seed
```

### 4. Delay Engine Configuration (Optional)

Adjust the operational delay threshold in `.env`:

```env
CARGOTRACE_DELAY_THRESHOLD_HOURS=12
```

- Delay up to 6 hours: `LOW` severity
- Delay between 6 and 24 hours: `MEDIUM` severity
- Delay over 24 hours: `HIGH` severity

### 5. Run the Local Development Server

```bash
php artisan serve
```

Access the application in your browser at `http://127.0.0.1:8000`.

---

## Role Assignment & Account Setup

By default, self-registration via the `/register` page creates a **Customer** account.

To promote any registered account to an **Administrator**, run the Artisan role management command from your terminal:

```bash
php artisan cargotrace:assign-role your-email@example.com admin
```

To assign an account as an **Operator** (logistics staff):

```bash
php artisan cargotrace:assign-role your-email@example.com operator
```

> Note: In local development mode (`APP_ENV=local`), a one-click **Customer Demo Login** button is available on the login page for instant testing without manual credentials.

---

## Operational Workflow

```
[Customer Account Created]
         │
         ▼
[Admin / Operator creates Shipment] ─── Status: CREATED
         │
         ▼
[Carrier booking confirmed] ─────────── Status: BOOKED
         │
         ▼
[Freight picked up at origin] ───────── Status: PICKED_UP
         │
         ▼
[In Transit & Waypoints logged] ─────── Status: IN_TRANSIT (GPS Waypoints & Weather)
         │
         ▼
[Delivered to destination hub] ──────── Status: DELIVERED
```

1. **Shipment Creation:** An Operator or Admin navigates to **Shipments > Buat shipment**, selects the target Customer, carrier, origin, destination, and cargo specs. Initial status: `CREATED`.
2. **Booking & Dispatch:** The operator validates carrier booking, advancing status to `BOOKED`, then `PICKED_UP`.
3. **Transit & Checkpoints:** While in transit, operators record waypoint checkpoints with timestamps and locations. Each entry automatically updates the interactive polyline on the Leaflet map and reflects in the customer's vertical timeline.
4. **Exception Handling:** If customs holds, weather delays, or cargo issues arise, operators open an Exception ticket with severity levels, which alerts the customer and surfaces in audit reports.

---

## REST API Specification

CargoTrace provides a RESTful API authenticated via Laravel Sanctum bearer tokens.

### Authentication Endpoint
- `POST /api/login` - Authenticate credentials and receive a Bearer API token.

### Protected Endpoints (`Authorization: Bearer <token>`)
- `GET /api/shipments` - List accessible shipments with pagination and query filters.
- `GET /api/shipments/{id}` - Retrieve detailed shipment payload including routes, items, events, and exceptions.
- `POST /api/shipments` - Create a new shipment (Operator / Admin only).
- `PATCH /api/shipments/{id}/status` - Advance lifecycle status transition (Operator / Admin only).
- `POST /api/shipments/{id}/tracking` - Record waypoint checkpoint event (Operator / Admin only).
- `POST /api/shipments/{id}/exceptions` - File a shipment exception incident.

Detailed API documentation and an importable Postman collection can be found in:
- [`docs/API.md`](docs/API.md)
- [`docs/postman/CargoTrace.postman_collection.json`](docs/postman/CargoTrace.postman_collection.json)

---

## Testing & Quality Assurance

CargoTrace includes an automated test suite covering unit calculations, role authorization policies, data boundary isolation, chronological event integrity, and API contracts.

Run the test suite using PHPUnit / Artisan:

```bash
php artisan test
```

### Coverage Highlights:
- **Unit Tests:** ETA delay severity grading, scheduled vs. estimated threshold comparisons.
- **Workflow & Access Control:** Strict tenant boundary checks (customers cannot access unassigned shipments or admin controls).
- **Milestone Validation:** Strict state transition validation rules and chronological tracking verification.
- **Sanctum API Security:** Token issuance and resource authorization enforcement.

---

## Project Structure

```
cargotrace/
├── app/
│   ├── Http/Controllers/     # Web & API controllers
│   ├── Models/               # Eloquent models (Shipment, TrackingEvent, etc.)
│   ├── Notifications/        # In-app notifications
│   └── Services/             # Domain logic (EtaService, ShipmentService, ExceptionService)
├── config/                   # Application & Cargotrace settings
├── database/
│   ├── migrations/           # Database schema migrations
│   └── seeders/              # Synthetic seeders for demonstration
├── docs/                     # Architecture, ERD, and API references
├── resources/
│   ├── css/                  # Custom CSS stylesheets
│   └── views/                # Blade views with Strict Light Mode
│       ├── admin/            # Administrative management console
│       ├── auth/             # Login & Registration views
│       ├── exceptions/       # Incident & exception monitoring
│       ├── layouts/          # Base app shell and enterprise sidebar
│       ├── notifications/    # Operational notification center
│       ├── shipments/        # Shipment creation, index, and live map view
│       └── tracking/         # Waypoint audit event stream
├── routes/
│   ├── api.php               # Sanctum-authenticated API routes
│   └── web.php               # Role-protected web application routes
└── tests/                    # Feature and Unit automated test suites
```

---

## Architecture & Supplementary Documentation

For in-depth architectural diagrams and database design, refer to the project documentation:
- **Entity Relationship Diagram (ERD):** [`docs/ERD.md`](docs/ERD.md)
- **Data Dictionary:** [`docs/DATA_DICTIONARY.md`](docs/DATA_DICTIONARY.md)
- **System Architecture:** [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md)
- **Third-Party Attributions:** [`docs/ATTRIBUTIONS.md`](docs/ATTRIBUTIONS.md)

---

## Attributions & Disclaimer

- Map rendering and interactive tiles are powered by [Leaflet.js](https://leafletjs.com/) and [OpenStreetMap](https://www.openstreetmap.org/) contributors.
- Geocoding and weather contextual data are provided via the [Open-Meteo API](https://open-meteo.com/). Weather information serves as operational context and is not automated proof of contractual liability.
- Demonstration carrier records and facility coordinates are synthetic and intended for simulation and portfolio demonstration purposes.
