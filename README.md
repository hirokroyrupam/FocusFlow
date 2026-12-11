# FocusFlow: Personal Study & Academic Planner

## Live demo

**Live application:** https://focusflow.great-site.net  
**Source code:** https://github.com/hirokroyrupam/FocusFlow

FocusFlow is a private study-planning web app for university students. It keeps courses, assignments, exams, study sessions, notes, study goals, and progress information in one workspace.

Built for the Web App Final Project using **PHP (OOP, MVC-style)**, **MySQL**, **Bootstrap 5**, **HTML/CSS**, and **JavaScript Fetch (AJAX)**.

## Features

| Area | What it does |
|---|---|
| Accounts | Signup, login, logout, profile editing, and password change. Passwords use `password_hash()` / `password_verify()`. Google sign-in/sign-up is available when a Google OAuth client ID is configured. |
| Dashboard | Task counts, overdue and due-soon reminders, upcoming sessions, study hours, goal progress, and Chart.js charts. |
| Courses | Create, view, update, delete, and search courses. Deleting a course also deletes its related tasks, sessions, and notes through cascading relationships. |
| Tasks | Assignments, exams, and other deadlines with priority. Search by title; filter by course, status, priority, type, and due date; 10 records per page. |
| Study planner | Schedule sessions, prevent time conflicts, and record the minutes actually studied. |
| Notes | Course-based notes and resource links, with search and optional local file attachments. |
| Goals | Set a target such as "10 hours this week". Progress is calculated from completed study sessions and achievement status is refreshed automatically. |
| Export | Download task and study-session information as CSV files. |
| Appearance | Light and dark themes. The theme preference is saved in the current browser's local storage. |

## Server-side rules

1. **No overlapping study sessions:** the application checks for an overlapping time range for the same user inside a database transaction.
2. **Goal progress:** completed study-session minutes are compared with each goal's target and date range.
3. **Valid task deadlines:** new or changed deadlines cannot be set in the past; unfinished past-deadline tasks are shown as overdue.
4. **Ownership:** database operations are scoped to the signed-in user's `user_id`.

## Advanced features

- Chart.js charts for recent study hours and task status.
- CSV export for tasks and study sessions.
- Dashboard reminders for overdue tasks and tasks due within 48 hours.
- A JSON endpoint used by Fetch for task completion toggles and dashboard statistics.
- CSRF protection for POST requests and login-attempt throttling (5 failed attempts trigger a 10-minute lock).
- Local note attachments up to 10 MB, with extension and MIME-type checks and authenticated downloads.
- Optional Google sign-in/sign-up using Google Identity Services.
- Browser-local dark-mode preference.

## Requirements

- PHP 8.1 or newer.
- MySQL 8.0+ or a compatible MySQL/MariaDB server.
- PHP extensions: PDO MySQL, `mbstring`, and `fileinfo`; `cURL` is required for Google sign-in.
- Apache with `mod_rewrite` and `.htaccess` support (for the supplied XAMPP setup).
- A modern browser. Chart.js and some visual assets are loaded from external CDNs, so an internet connection is useful.

No Composer or Node.js build step is required for the supplied project.

## Local setup

See **[SETUP.md](SETUP.md)** for the complete XAMPP setup, optional demo data, Google sign-in configuration, and note-attachment requirements.

Quick version:

1. Put the project folder in `C:\xampp\htdocs\FocusFlow`.
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Import `sql/schema.sql` using phpMyAdmin.
4. Copy `.env.example` to `.env` and set the database credentials.
5. Open `http://localhost/FocusFlow/`.

Optional: import `sql/seed.sql` once to create demo data. The demo login is `demo@example.com` / `Demo@1234`. Do not leave this public demo account enabled with its default password on a live deployment.

## Project structure

```text
FocusFlow/
├── index.php            Front controller and route table
├── router.php           Router script for PHP's built-in server
├── .htaccess            Apache rewrite and private-folder rules
├── .env.example         Settings template (copy to .env)
├── app/
│   ├── Core/            Router, Controller, View, Database, Auth, CSRF, etc.
│   ├── Controllers/     Request handling and application logic
│   ├── Models/          Database operations using prepared statements
│   ├── Views/           HTML/PHP templates
│   ├── helpers.php      Escaping, URL, date, and form helpers
│   └── bootstrap.php    Autoloading, configuration, sessions, and error handling
├── assets/              CSS and JavaScript
├── config/app.php       App settings such as page size and limits
├── sql/                 Database schema, seed data, and migration
├── docs/schema.dbml     ER diagram source for dbdiagram.io
└── storage/              Private logs and uploaded note attachments
```

## Request flow

`index.php` loads the app bootstrap and route table. The router selects a controller action. The controller checks authentication and CSRF where required, validates input, and calls a model. The model performs prepared database queries. A view is rendered inside the shared application layout.

## Security summary

- Password hashing and verification with PHP's password API.
- PDO prepared statements; user input is passed as parameters.
- Output escaping with `htmlspecialchars()` through the `e()` helper.
- CSRF tokens for POST forms and Fetch requests.
- Session ID regeneration after login.
- Login attempt throttling and friendly error pages.
- Per-user ownership checks for personal records and attachments.
- Uploaded files use randomized server-side names and are served through an authenticated download route.

## Database diagram

The DBML source is **[docs/schema.dbml](docs/schema.dbml)**. Paste it into [dbdiagram.io](https://dbdiagram.io/) to view or export the ER diagram. Keep it aligned with `sql/schema.sql` when the database changes.

## AI use

AI assistance was used during development. The prompt summaries, generated assistance, decisions, and known bug fixes are recorded in [AI_LOG.md](AI_LOG.md). One independently implemented feature must be completed and documented there before final submission.
