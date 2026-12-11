# ERD Flagboard CTF

Dokumentasi rancangan database Flagboard (P01: Database Design and Table Relationships).

## Daftar Tabel (13 tabel)

| No | Tabel | Keterangan |
|---|---|---|
| 1 | `users` | Akun pengguna (admin dan peserta) |
| 2 | `profiles` | Data profil tambahan setiap user |
| 3 | `teams` | Tim peserta kompetisi |
| 4 | `team_user` | Pivot anggota tim (user ↔ team) |
| 5 | `competitions` | Event kompetisi CTF |
| 6 | `competition_team` | Pivot pendaftaran tim ke kompetisi |
| 7 | `categories` | Kategori soal (Web, Crypto, Forensic, dll.) |
| 8 | `challenges` | Soal CTF beserta flag dan poin |
| 9 | `challenge_files` | Lampiran file untuk soal |
| 10 | `hints` | Petunjuk soal (bisa berbayar poin) |
| 11 | `hint_team` | Pivot hint yang sudah dibuka tim |
| 12 | `submissions` | Pivot jawaban flag tim untuk soal |
| 13 | `announcements` | Pengumuman di dalam kompetisi |

## Entity Relationship Diagram

```mermaid
erDiagram
    USERS ||--|| PROFILES : "has one"
    USERS }o--o{ TEAMS : "member of (team_user)"
    TEAMS }o--o{ COMPETITIONS : "registers (competition_team)"
    COMPETITIONS ||--o{ CHALLENGES : "has many"
    COMPETITIONS ||--o{ ANNOUNCEMENTS : "has many"
    CATEGORIES ||--o{ CHALLENGES : "has many"
    CHALLENGES ||--o{ CHALLENGE_FILES : "has many"
    CHALLENGES ||--o{ HINTS : "has many"
    TEAMS }o--o{ CHALLENGES : "submits (submissions)"
    TEAMS }o--o{ HINTS : "unlocks (hint_team)"

    USERS {
        bigint id PK
        string name
        string email
        string password
        enum role "admin, participant"
        timestamps created_at
    }
    PROFILES {
        bigint id PK
        bigint user_id FK
        string institution
        string avatar
        text bio
    }
    TEAMS {
        bigint id PK
        string name
        string invite_code
        bigint captain_id FK
    }
    TEAM_USER {
        bigint team_id FK
        bigint user_id FK
        timestamp joined_at
    }
    COMPETITIONS {
        bigint id PK
        string title
        text description
        datetime start_at
        datetime end_at
        enum status "draft, running, finished"
    }
    COMPETITION_TEAM {
        bigint competition_id FK
        bigint team_id FK
        timestamp registered_at
    }
    CATEGORIES {
        bigint id PK
        string name
    }
    CHALLENGES {
        bigint id PK
        bigint competition_id FK
        bigint category_id FK
        string title
        text description
        string flag_hash
        int points
    }
    CHALLENGE_FILES {
        bigint id PK
        bigint challenge_id FK
        string file_path
    }
    HINTS {
        bigint id PK
        bigint challenge_id FK
        text content
        int cost
    }
    HINT_TEAM {
        bigint hint_id FK
        bigint team_id FK
        timestamp unlocked_at
    }
    SUBMISSIONS {
        bigint id PK
        bigint team_id FK
        bigint challenge_id FK
        bigint user_id FK
        string submitted_flag
        boolean is_correct
        timestamp submitted_at
    }
    ANNOUNCEMENTS {
        bigint id PK
        bigint competition_id FK
        string title
        text body
    }
```

## Jenis Relasi

| Jenis relasi | Contoh di Flagboard | Eloquent |
|---|---|---|
| One-to-One | `users` → `profiles` | `hasOne` / `belongsTo` |
| One-to-Many | `competitions` → `challenges`, `challenges` → `hints` | `hasMany` / `belongsTo` |
| Many-to-Many | `users` ↔ `teams` lewat `team_user` | `belongsToMany` |
| Many-to-Many + data pivot | `teams` ↔ `competitions` (`registered_at`), `teams` ↔ `challenges` (`is_correct`, `submitted_at`), `teams` ↔ `hints` (`unlocked_at`) | `belongsToMany()->withPivot()` |
| Has-Many-Through | `competitions` → `challenges` → `submissions` | `hasManyThrough` |

## Detail Relasi per Tabel

| Tabel | Relasi | Ke tabel | Foreign key / pivot |
|---|---|---|---|
| `users` | hasOne | `profiles` | `profiles.user_id` |
| `users` | belongsToMany | `teams` | pivot `team_user` (`joined_at`) |
| `users` | hasMany | `submissions` | `submissions.user_id` |
| `teams` | belongsTo | `users` (kapten) | `teams.captain_id` |
| `teams` | belongsToMany | `competitions` | pivot `competition_team` (`registered_at`) |
| `teams` | belongsToMany | `challenges` | pivot `submissions` (`is_correct`, `submitted_at`) |
| `teams` | belongsToMany | `hints` | pivot `hint_team` (`unlocked_at`) |
| `competitions` | hasMany | `challenges`, `announcements` | `competition_id` |
| `competitions` | hasManyThrough | `submissions` | lewat `challenges` |
| `categories` | hasMany | `challenges` | `challenges.category_id` |
| `challenges` | hasMany | `challenge_files`, `hints`, `submissions` | `challenge_id` |
