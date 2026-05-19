<p align="center">
  <img src="assets/icon-192.png" width="96" alt="PRT System Icon">
</p>

<h1 align="center">Personal Running Tracker (PRT) System</h1>

<p align="center">
  A web-based running and event management system developed as a Final Year Project prototype.
</p>

<p align="center">
  <a href="https://koo.codex-biz.com/prt_system/login.php">
    <img src="https://img.shields.io/badge/Live_Demo-Visit_System-blue?style=for-the-badge" alt="Live Demo">
  </a>
</p>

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

Click any screenshot to view it in full size.

### Authentication

<table>
  <tr>
    <td align="center"><strong>Login</strong></td>
    <td align="center"><strong>Register</strong></td>
    <td align="center"><strong>Forgot Password</strong></td>
  </tr>
  <tr>
    <td><a href="docs/screenshots/login.png"><img src="docs/screenshots/login.png" width="240" alt="Login page"></a></td>
    <td><a href="docs/screenshots/register.png"><img src="docs/screenshots/register.png" width="240" alt="Register page"></a></td>
    <td><a href="docs/screenshots/forgot-password.png"><img src="docs/screenshots/forgot-password.png" width="240" alt="Forgot password page"></a></td>
  </tr>
</table>

### Runner Module

<table>
  <tr>
    <td align="center"><strong>Home Dashboard</strong></td>
    <td align="center"><strong>Events</strong></td>
    <td align="center"><strong>Event Details</strong></td>
  </tr>
  <tr>
    <td><a href="docs/screenshots/runner-home.png"><img src="docs/screenshots/runner-home.png" width="240" alt="Runner home dashboard"></a></td>
    <td><a href="docs/screenshots/runner-events.png"><img src="docs/screenshots/runner-events.png" width="240" alt="Runner event listing"></a></td>
    <td><a href="docs/screenshots/runner-event-detail.png"><img src="docs/screenshots/runner-event-detail.png" width="240" alt="Runner event details"></a></td>
  </tr>
  <tr>
    <td align="center"><strong>My Events</strong></td>
    <td align="center"><strong>Run History</strong></td>
    <td align="center"><strong>Run Details</strong></td>
  </tr>
  <tr>
    <td><a href="docs/screenshots/runner-my-events.png"><img src="docs/screenshots/runner-my-events.png" width="240" alt="Runner joined events"></a></td>
    <td><a href="docs/screenshots/runner-history.png"><img src="docs/screenshots/runner-history.png" width="240" alt="Runner history page"></a></td>
    <td><a href="docs/screenshots/runner-run-details.png"><img src="docs/screenshots/runner-run-details.png" width="240" alt="Runner run details"></a></td>
  </tr>
  <tr>
    <td align="center"><strong>Profile</strong></td>
    <td align="center"><strong>Edit Profile</strong></td>
    <td align="center"><strong>Progress Views</strong></td>
  </tr>
  <tr>
    <td><a href="docs/screenshots/runner-profile.png"><img src="docs/screenshots/runner-profile.png" width="240" alt="Runner profile"></a></td>
    <td><a href="docs/screenshots/runner-edit-profile.png"><img src="docs/screenshots/runner-edit-profile.png" width="240" alt="Runner edit profile"></a></td>
    <td><a href="docs/screenshots/runner-my-events.png"><img src="docs/screenshots/runner-my-events.png" width="240" alt="Runner progress view"></a></td>
  </tr>
</table>

### Event Manager Module

<table>
  <tr>
    <td align="center"><strong>Manager Analytics Dashboard</strong></td>
    <td align="center"><strong>Create Event</strong></td>
  </tr>
  <tr>
    <td><a href="docs/screenshots/manager-dashboard.png"><img src="docs/screenshots/manager-dashboard.png" width="380" alt="Manager analytics dashboard"></a></td>
    <td><a href="docs/screenshots/manager-create-event.png"><img src="docs/screenshots/manager-create-event.png" width="380" alt="Manager create event page"></a></td>
  </tr>
</table>

### Admin Module

<table>
  <tr>
    <td align="center"><strong>Admin Dashboard</strong></td>
    <td align="center"><strong>Event Review</strong></td>
  </tr>
  <tr>
    <td><a href="docs/screenshots/admin-dashboard.png"><img src="docs/screenshots/admin-dashboard.png" width="380" alt="Admin dashboard"></a></td>
    <td><a href="docs/screenshots/admin-event-details.png"><img src="docs/screenshots/admin-event-details.png" width="380" alt="Admin event review page"></a></td>
  </tr>
</table>

### Payment Flow

<table>
  <tr>
    <td align="center"><strong>Stripe Sandbox Payment</strong></td>
    <td align="center"><strong>Payment Success</strong></td>
  </tr>
  <tr>
    <td><a href="docs/screenshots/payment-gateway-sandbox.png"><img src="docs/screenshots/payment-gateway-sandbox.png" width="320" alt="Stripe sandbox payment gateway"></a></td>
    <td><a href="docs/screenshots/payment-success.png"><img src="docs/screenshots/payment-success.png" width="320" alt="Payment success page"></a></td>
  </tr>
</table>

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
