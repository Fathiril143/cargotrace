# ERD CargoTrace

Diagram ini mengikuti migration Laravel saat ini. Tabel bawaan Laravel seperti `sessions`, `cache`, `jobs`, `password_reset_tokens`, dan `personal_access_tokens` tidak ditampilkan karena bukan data utama pengiriman.

```mermaid
erDiagram
    USERS ||--o{ SHIPMENTS : "pelanggan"
    CARRIERS ||--o{ SHIPMENTS : "mengangkut"
    LOCATIONS ||--o{ SHIPMENTS : "asal"
    LOCATIONS ||--o{ SHIPMENTS : "tujuan"
    SHIPMENTS ||--o{ SHIPMENT_ITEMS : "berisi"
    SHIPMENTS ||--o{ TRACKING_EVENTS : "memiliki riwayat"
    SHIPMENTS ||--o{ SHIPMENT_EXCEPTIONS : "memiliki kendala"
    LOCATIONS o|--o{ TRACKING_EVENTS : "lokasi kejadian"
    USERS o|--o{ TRACKING_EVENTS : "dicatat oleh"
    USERS o|--o{ SHIPMENT_EXCEPTIONS : "dilaporkan oleh"
    USERS o|--o{ AUDIT_LOGS : "melakukan aksi"
    USERS ||--o{ NOTIFICATIONS : "menerima secara logis"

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
        string invoice_number UK
        bigint customer_id FK
        bigint carrier_id FK
        bigint origin_location_id FK
        bigint destination_location_id FK
        string sender_name
        string sender_phone
        text sender_address
        string recipient_name
        string recipient_phone
        text recipient_address
        string cargo_type
        string service_type
        decimal weight_kg
        decimal volume_m3
        string dimensions_cm
        decimal base_rate
        decimal insurance_fee
        decimal tax_amount
        decimal total_amount
        string payment_method
        string payment_status
        datetime paid_at
        string public_token UK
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

## Panduan hubungan

| Hubungan | Kardinalitas | Implementasi |
| --- | --- | --- |
| Pelanggan → pengiriman | Satu ke banyak | `shipments.customer_id` mengacu ke `users.id`. |
| Carrier → pengiriman | Satu ke banyak | `shipments.carrier_id` mengacu ke `carriers.id`. |
| Lokasi asal / tujuan → pengiriman | Satu ke banyak | Kedua kolom lokasi pada `shipments` mengacu ke `locations.id`. |
| Pengiriman → barang | Satu ke banyak | `shipment_items.shipment_id` mengacu ke `shipments.id`. |
| Pengiriman → riwayat pelacakan | Satu ke banyak | `tracking_events.shipment_id` mengacu ke `shipments.id`. |
| Pengiriman → kendala | Satu ke banyak | `shipment_exceptions.shipment_id` mengacu ke `shipments.id`. |
| Lokasi / pengguna → peristiwa pelacakan | Opsional, satu ke banyak | `location_id` dan `created_by` boleh kosong; koordinat juga bisa tersimpan langsung pada peristiwa. |
| Pengguna → kendala / log audit | Opsional, satu ke banyak | `created_by` dan `user_id` boleh kosong. |
| Pengguna → notifikasi | Logis, satu ke banyak | Pasangan `notifiable_type` dan `notifiable_id` bersifat polimorfik; tidak ada foreign key database. |

`PK` = kunci utama, `FK` = kunci relasi, `UK` = nilai unik. Kolom `created_at` dan `updated_at` disembunyikan agar diagram mudah dibaca. Nomor struk, nominal biaya, status pembayaran, dan token tautan publik tersimpan langsung di `shipments`; aplikasi ini tidak memiliki tabel `invoices` atau `payments` tersendiri. `audit_logs.entity_type` + `entity_id` mencatat data yang diubah tetapi bukan foreign key. Admin dan operator membuat pengiriman untuk pelanggan; pelanggan hanya dapat melihat pengiriman miliknya.
