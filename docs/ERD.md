# Entity Relationship Diagram (ERD) — Sistem Limbah Organik (Botol & Kaleng)

## 1. Diagram Relasi Entitas

```mermaid
erDiagram
    USERS ||--o{ WASTE_SUBMISSIONS : "submits (user_id)"
    USERS ||--o{ WASTE_SUBMISSIONS : "verifies (verified_by)"
    USERS ||--o{ POINT_REDEMPTIONS : "requests (user_id)"
    USERS ||--o{ POINT_REDEMPTIONS : "processes (processed_by)"

    USERS {
        bigint id PK
        string name
        string email UK
        enum role "admin | peserta"
        unsignedInteger points "default 0"
        timestamp email_verified_at "nullable"
        string password
        string remember_token "nullable"
        timestamps created_at_updated_at
    }

    WASTE_SUBMISSIONS {
        bigint id PK
        bigint user_id FK "cascade on delete"
        enum waste_type "botol | kaleng"
        unsignedInteger quantity "nullable (pcs untuk botol)"
        unsignedInteger weight_grams "nullable (gram untuk kaleng)"
        decimal weight_kg "nullable (8,2)"
        enum grade "A | B | C | D (nullable)"
        unsignedInteger points_earned "default 0"
        enum status "pending | approved | rejected"
        bigint verified_by FK "nullable, null on delete"
        timestamp verified_at "nullable"
        text notes "nullable"
        timestamps created_at_updated_at
    }

    POINT_REDEMPTIONS {
        bigint id PK
        bigint user_id FK "cascade on delete"
        string reward_name
        unsignedInteger points_spent
        unsignedInteger rupiah_amount "default 0"
        enum status "pending | completed | approved | rejected"
        bigint processed_by FK "nullable, null on delete"
        timestamp processed_at "nullable"
        text notes "nullable"
        timestamps created_at_updated_at
    }
```

## 2. Relasi Eloquent pada Model

### `App\Models\User`
- `wasteSubmissions(): HasMany` -> `WasteSubmission::class` (FK: `user_id`)
- `verifiedWasteSubmissions(): HasMany` -> `WasteSubmission::class` (FK: `verified_by`)
- `pointRedemptions(): HasMany` -> `PointRedemption::class` (FK: `user_id`)
- `processedPointRedemptions(): HasMany` -> `PointRedemption::class` (FK: `processed_by`)

### `App\Models\WasteSubmission`
- `user(): BelongsTo` -> `User::class` (FK: `user_id`)
- `verifier(): BelongsTo` -> `User::class` (FK: `verified_by`)

### `App\Models\PointRedemption`
- `user(): BelongsTo` -> `User::class` (FK: `user_id`)
- `processor(): BelongsTo` -> `User::class` (FK: `processed_by`)
