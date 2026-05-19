# PRT System

PRT System is a web-based running and event management prototype developed for a Final Year Project. The system supports runners, event managers, and administrators through GPS run tracking, event registration, event approval, NFC-assisted physical event verification, Google Fit synchronization, Stripe payment, and dashboard analytics.

## Key Features

- Runner account registration, login, profile management, and password reset with OTP.
- GPS-based run tracking with distance, duration, calories, pace, and route history.
- Google Fit integration for wearable step, distance, and calorie synchronization.
- Event discovery and registration for physical and virtual running events.
- Stripe Checkout integration for paid event registration.
- Physical event workflow with NFC check-in and finish verification.
- Proof upload for start, checkpoint, and finish evidence.
- Event manager dashboard with participation, completion, verification, and progress analytics.
- Admin dashboard for user/event overview, event approval, and run verification.
- PWA support through manifest and service worker files.

## System Screenshots

> Screenshots should be placed in `docs/screenshots/`.

| Login | Runner Home |
| --- | --- |
| ![Login page](docs/screenshots/login.png) | ![Runner home dashboard](docs/screenshots/runner-home.png) |

| Run Tracking | Runner History |
| --- | --- |
| ![GPS run tracking page](docs/screenshots/run-tracking.png) | ![Runner history page](docs/screenshots/runner-history.png) |

| Manager Dashboard | Admin Dashboard |
| --- | --- |
| ![Manager analytics dashboard](docs/screenshots/manager-dashboard.png) | ![Admin dashboard](docs/screenshots/admin-dashboard.png) |

## User Roles

| Role | Main Functions |
| --- | --- |
| Runner | Track runs, join events, view progress, submit proof, view history |
| Event Manager | Create events, manage participants, use NFC verification, monitor analytics |
| Admin | Approve events, review completed runs, view system-level analytics |

## Technology Stack

- PHP
- MySQL
- HTML, CSS, JavaScript
- Bootstrap / Font Awesome
- Leaflet.js for maps
- Google Fit REST API
- Stripe Checkout
- ImgBB image upload API
- PWA manifest and service worker

## Project Structure

```text
prt_system/
  admin/              Admin dashboard and review pages
  manager/            Event manager dashboard and event tools
  runner/             Runner pages, tracking, history, and event views
  assets/             Icons and default images
  uploads/            Runtime uploads such as routes and user files
  app_config.php      Local private configuration file, not committed
  app_config.example.php
  db_connect.php      Database connection using app_config.php constants
  login.php
  register.php
  manifest.json
  service-worker.js
```

## Setup

1. Clone or download this project into your PHP web server directory.
2. Copy `app_config.example.php` to `app_config.php`.
3. Fill in your database, Google, Stripe, and ImgBB credentials in `app_config.php`.
4. Import or create the required MySQL database tables.
5. Ensure the PHP server has access to the required upload directories.
6. Install or upload the required third-party libraries if they are not included in your deployment:
   - Stripe PHP library in `stripe-php/`
   - Composer dependencies in `vendor/`, if used by your deployment
7. Open `login.php` in the browser and login using a registered account.

## Configuration

Sensitive credentials are intentionally excluded from GitHub. Use this workflow:

```text
app_config.example.php  -> committed example file
app_config.php          -> private local/server file, ignored by Git
```

Do not commit real database passwords, Stripe keys, Google API secrets, or ImgBB keys.

## Field Testing Focus

The prototype can be evaluated through:

- Usability testing with runner participants.
- Three repeated running sessions to compare distance, duration, pace, and calories.
- Screenshot or video evidence of login, run tracking, saved history, event registration, and manager analytics.
- Questionnaire-based usability scoring using a 5-point Likert scale.

## Notes

This project is a Final Year Project prototype. Further improvements may include stronger GPS anti-cheat validation, webhook-based payment confirmation, database migration scripts, automated tests, and improved offline support.
