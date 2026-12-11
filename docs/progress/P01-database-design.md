# Progress Report P01: Database Design and Table Relationships

| | |
|---|---|
| **Mahasiswa** | Maulida Hasanah |
| **NPM** | 2410010242 |
| **Kelas** | TI 5D REG BJB |
| **Branch** | `feature/p01-database-design` |
| **Tanggal** | 2026-12-11 |

## Pekerjaan

| Job | Deskripsi | Status |
|---|---|---|
| J1 | README proyek dengan diagram ERD | ✅ Done |
| J2 | Dokumentasi ERD (13 tabel) dan sinkronisasi README | ✅ Done |
| J3 | Progress report | ✅ Done |

## Relasi yang dicakup
- One-to-One: `users` → `profiles`
- One-to-Many: `competitions` → `challenges`, `challenges` → `hints`, `categories` → `challenges`
- Many-to-Many: `users` ↔ `teams` (pivot `team_user`)
- Many-to-Many dengan data pivot: `registered_at` (competition_team), `is_correct` dan `submitted_at` (submissions), `unlocked_at` (hint_team)
- Has-Many-Through: `competitions` → `challenges` → `submissions`

## File yang ditambahkan
- `README.md`
- `docs/database/erd.md`
- `docs/progress/P01-database-design.md`

## Belum dikerjakan
- Migration, model Eloquent, factory, dan seeder
- Automated test
- Autentikasi, halaman CRUD, dan scoreboard (fase berikutnya)
