# CHMSU SIPMS — Laravel Backend

This folder contains the complete Laravel 11/12 backend for the **School Information & Publication Management System (SIPMS)**.

## What's Included

- **Migrations (`database/migrations/`)**:
  - `users` extensions (`user_code`, `role`, `department`, `student_or_employee_id`, `avatar_url`, `status`, `last_active_at`)
  - `publications`, `approval_logs`, `resources`, `feedback`, `engagement_logs`, `system_settings`, `notifications`
- **Eloquent Models (`app/Models/`)**: `User`, `Publication`, `ApprovalLog`, `Resource`, `Feedback`, `EngagementLog`, `SystemSetting`
- **Seeder (`database/seeders/SipmsSeeder.php`)**: Seeds all 4 demo accounts (`admin`, `personnel`, `contributor`, `student`), sample publications, digital resources, feedback, engagement logs, settings, and notifications.
- **Auth & RBAC**: `AuthController`, `EnsureUserHasRole` middleware (registered as `'role'` in `bootstrap/app.php`), and `SystemAlertNotification`.
- **Controllers (`app/Http/Controllers/`)**: Full CRUD, approval workflow, file upload/download, live analytics aggregation, executive report dossier, CSV streaming exports, user governance, notifications, and settings.
- **Routes (`routes/web.php`)**: Role-protected web + JSON endpoints matching all frontend modules.
- **Frontend Bridge**: `public/assets/js/api-client.js` (CSRF-aware `fetch()` client replacing `localStorage`) and starter Blade templates (`resources/views/layouts/app.blade.php`, `resources/views/auth/login.blade.php`).

## Installation Steps (Into Your Existing Laravel Project)

1. **Copy Backend Files** from `laravel-backend/` into the root of your Laravel project:
   - `app/` -> `<your-laravel-app>/app/`
   - `bootstrap/app.php` -> `<your-laravel-app>/bootstrap/app.php` (or merge the `'role'` middleware alias into your existing `bootstrap/app.php`)
   - `database/migrations/` -> `<your-laravel-app>/database/migrations/`
   - `database/seeders/SipmsSeeder.php` -> `<your-laravel-app>/database/seeders/`
   - `routes/web.php` -> `<your-laravel-app>/routes/web.php`
   - `resources/views/` -> `<your-laravel-app>/resources/views/`
   - `public/assets/js/api-client.js` -> `<your-laravel-app>/public/assets/js/`

2. **Copy Your Prototype Assets** into Laravel's `public/` directory:
   - Copy `assets/` (`css/`, `js/`, `images/`) from this folder into `<your-laravel-app>/public/assets/`.

3. **Configure `.env`** for your database (MySQL / XAMPP / Laragon or SQLite):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=chmsu_sipms
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Run Migrations, Seeder & Storage Symlink**:
   ```bash
   php artisan migrate
   php artisan db:seed --class=SipmsSeeder
   php artisan storage:link
   php artisan serve
   ```

## Default Seeded Accounts (`SipmsSeeder`)

All seeded accounts use password: `password123`

| Role | Email | Access Scope |
|---|---|---|
| **Administrator** (`admin`) | `a.sterling@university.edu` | Full access (Users, Settings, Approvals, Analytics, Reports, Publications, Resources) |
| **Publication Personnel** (`personnel`) | `m.drake@university.edu` | Editorial Desk, Approval Queue, Publications, Resources, Feedback, Analytics, Reports |
| **Faculty Contributor** (`contributor`) | `e.rostova@university.edu` | Own Manuscripts (Draft/Pending), Resources, Feedback, Notifications |
| **Student User** (`student`) | `a.miravalles@student.university.edu` | Student Dashboard, Handbooks/Resources, Submit Feedback, Notifications |
