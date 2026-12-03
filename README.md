# CHMSU — School Information & Publication Management System (SIPMS)

Enhanced Web-Based School Information and Publication Management System with Engagement Analytics and Decision Support for Carlos Hilado Memorial State University (CHMSU).

## Features
- **Public Institutional Portal (`index.php`)**: Live published research & gazette catalog, category/keyword search, live view tracking, and reader feedback submission.
- **Authentication & Role-Based Access Control (`login.php`, `includes/auth.php`)**: Password-hashed login (`password_verify`), CSRF protection, and 4 institutional roles (`Administrator`, `Publication Personnel`, `Faculty Contributor`, `Student User`).
- **Role-Based Dashboards (`dashboard.php`)**: Live database KPIs, Chart.js analytics, and quick editorial actions tailored to each role.
- **Publication Management (`publications.php`, `api/publications.php`)**: Full CRUD, search/filter/sort/pagination, manuscript file upload & tracked download, archive toggle, and CSV export.
- **Editorial Approval & Decision Support Desk (`approval-queue.php`, `api/approvals.php`)**: Approve, request revisions, or reject manuscripts with audit logs (`approval_logs`) and automated notifications.
- **Digital Resource Repository (`resources.php`, `api/resources.php`)**: Real file uploads, tracked downloads, archival, and CSV index export.
- **Reader Feedback & Sentiment Desk (`feedback.php`, `api/feedback.php`)**: Submit inquiries/feedback, filter by status/category, post editorial responses, and export logs.
- **Engagement Analytics & Executive Reports (`analytics.php`, `reports.php`)**: Live `7d`/`30d`/`90d` engagement metrics, turnaround velocity calculation, printable executive dossier, and CSV export.
- **User Governance, Notifications & System Settings (`users.php`, `notifications.php`, `settings.php`)**: Admin user CRUD, read/unread system alerts, and persistent institutional settings.
- **Laravel Backend Package (`laravel-backend/`)**: Complete Laravel 11/12 migrations, Eloquent models, seeders, middleware, controllers, and routes ready for Laravel deployment.

## Tech Stack
- **Frontend**: HTML5, CSS3 (Responsive Green & Gold Institutional Theme), Vanilla JavaScript, Chart.js 4, FontAwesome 6
- **Backend**: PHP 8.2+, PDO (SQLite auto-initialized by default; MySQL supported via `config/database.php`)
- **Optional Framework Port**: Laravel 11/12 backend included in `laravel-backend/`

## How to Run Locally
1. Ensure **PHP 8.1+** is installed (e.g., XAMPP / Laragon / standalone PHP with `pdo_sqlite` enabled).
2. Open a terminal inside the project folder and run:
   ```bash
   php -S 127.0.0.1:8000
   ```
3. Open **http://127.0.0.1:8000/index.php** (Public Portal) or **http://127.0.0.1:8000/login.php** (Portal Sign In).
   - The database (`database/sipms.sqlite`) is automatically created and seeded on first run.

## Default Seeded Accounts (Password: `password123`)
| Role | Email |
|---|---|
| Administrator | `a.sterling@university.edu` |
| Publication Personnel | `m.drake@university.edu` |
| Faculty Contributor | `e.rostova@university.edu` |
| Student User | `a.miravalles@student.university.edu` |
