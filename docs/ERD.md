# Entity Relationship Diagram (ERD)

> **Status:** Kerangka Fase Scaffold (Hanya tabel sistem dasar Laravel)

## 1. Diagram Saat Ini
Belum ada entitas bisnis yang dibuat pada fase scaffold. Tabel dasar bawaan Laravel untuk pengguna dan sesi adalah sebagai berikut:

```mermaid
erDiagram
    users {
        bigint id PK
        string name
        string email UK
        timestamp email_verified_at
        string password
        string remember_token
        timestamp created_at
        timestamp updated_at
    }

    sessions {
        string id PK
        bigint user_id FK
        string ip_address
        text user_agent
        longtext payload
        int last_activity
    }

    users ||--o{ sessions : "memiliki"
```

## 2. Panduan Fase Berikutnya
Sebelum menambahkan model atau migration bisnis baru, perbarui diagram `erDiagram` di atas sesuai kebutuhan `docs/PRD.md` dan `docs/DRD.md` lalu minta persetujuan pengguna.
