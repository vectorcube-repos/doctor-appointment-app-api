# Doctor Appointment API

Backend API and admin tooling for a **doctor appointment mobile app**. Patients authenticate with **phone + password**, browse doctors and specialities, fetch available booking slots by date, and manage their appointments. Content for the home screen (banner, featured doctors, specialities) is exposed over JSON and maintained through a Filament admin panel.

---

## What this project does

- **Patient-facing REST API** under `/api` for registration, login, profile, discovering doctors, slot availability, and booking appointments.
- **Laravel Sanctum** token auth: send `Authorization: Bearer {token}` on protected routes.
- **Filament 4 admin** at `/admin` for doctors, schedules, appointments, reviews, banners, specialities, and dashboards.
- **Spatie Laravel Media Library** for doctor profile photos (`photo` collection; banner uses its own banner model/table).

Typical mobile flow:

1. `GET /api/home` — banner, doctors, specialities (no auth).
2. `POST /api/register` or `POST /api/login` — receive Sanctum token.
3. `GET /api/doctors` — list active doctors with speciality, photo, experience, reviews summary.
4. `GET /api/doctors/{id}/slots?date=YYYY-MM-DD` — doctor detail + discrete slots with `available` flags.
5. `POST /api/appointments` — book a slot aligned with that doctor’s schedule and slot duration; appointments start as `pending`.
6. `GET /api/appointments` — list or filter current user’s appointments (`status`, `from_date`, `to_date` query params supported).

Appointment booking validates schedule bounds, slot length, boundary alignment with `slot_duration`, and overlap with existing non-cancelled appointments.

---

## Tech stack

| Layer     | Choice                                                 |
| --------- | ------------------------------------------------------ |
| Framework | Laravel 12                                             |
| API auth  | Laravel Sanctum                                        |
| Admin     | Filament 4 (+ Spatie Media Library plugin for uploads) |
| PHP       | ^8.2                                                   |

---

## Requirements

- PHP 8.2+
- Composer
- SQLite, MySQL, or another Laravel-supported database
- Node.js / npm if you compile frontend assets (Vite)

---

## Local setup

```bash
cp .env.example .env
php artisan key:generate
composer install

# SQLite (example): touch database/database.sqlite then set DB_DATABASE in .env
php artisan migrate

# Optional: demo users, doctors, schedules, appointments, reviews
php artisan db:seed
```
