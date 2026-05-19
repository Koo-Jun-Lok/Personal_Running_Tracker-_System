# Personal Running Tracker (PRT) System

![PRT System Icon](assets/icon-192.png)

PRT System is a web-based running and event management prototype developed for a Final Year Project. The system supports runners, event managers, and administrators through GPS run tracking, event registration, event approval, NFC-assisted physical event verification, Google Fit synchronization, Stripe payment, and dashboard analytics.

## Overview

PRT System is designed to support running activities and event participation in one platform. Runners can track their running progress, join physical or virtual events, and view activity history. Event managers can create and monitor events, while administrators can approve event submissions and verify completed runs.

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

### Authentication

| Login | Register | Forgot Password |
| --- | --- | --- |
| ![Login page](docs/screenshots/login.png) | ![Register page](docs/screenshots/register.png) | ![Forgot password page](docs/screenshots/forgot-password.png) |

### Runner Module

| Home Dashboard | Events | Event Details |
| --- | --- | --- |
| ![Runner home dashboard](docs/screenshots/runner-home.png) | ![Runner event listing](docs/screenshots/runner-events.png) | ![Runner event details](docs/screenshots/runner-event-detail.png) |

| My Events | Run History | Run Details |
| --- | --- | --- |
| ![Runner joined events](docs/screenshots/runner-my-events.png) | ![Runner history page](docs/screenshots/runner-history.png) | ![Runner run details](docs/screenshots/runner-run-details.png) |

| Profile | Edit Profile |
| --- | --- |
| ![Runner profile](docs/screenshots/runner-profile.png) | ![Runner edit profile](docs/screenshots/runner-edit-profile.png) |

### Event Manager Module

| Manager Analytics Dashboard | Create Event |
| --- | --- |
| ![Manager analytics dashboard](docs/screenshots/manager-dashboard.png) | ![Manager create event page](docs/screenshots/manager-create-event.png) |

### Admin Module

| Admin Dashboard | Event Review |
| --- | --- |
| ![Admin dashboard](docs/screenshots/admin-dashboard.png) | ![Admin event review page](docs/screenshots/admin-event-details.png) |

### Payment Flow

| Stripe Sandbox Payment | Payment Success |
| --- | --- |
| ![Stripe sandbox payment gateway](docs/screenshots/payment-gateway-sandbox.png) | ![Payment success page](docs/screenshots/payment-success.png) |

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
