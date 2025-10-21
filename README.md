# Task Manager

**Note:** This repository is a simple task management system created in order to fulfill certain technical test. Here's what you should do before running:
1. Install Laravel dependencies and frontend assets:
   ```bash
   composer install
   npm install
   npm run dev
   ```
2. Configure `.env` (DB connection, APP_KEY). Generate key:
   ```bash
   php artisan key:generate
   ```
3. Install Fortify (or Breeze) and configure authentication as desired:
   - Fortify: `composer require laravel/fortify`
   - Follow Fortify docs to publish and register providers.
4. Run migrations & seeders:
   ```bash
   php artisan migrate --seed
   ```
5. Install Yajra DataTables:
   ```bash
   composer require yajra/laravel-datatables-oracle
   php artisan vendor:publish --provider="Yajra\DataTables\DataTablesServiceProvider"
   ```

## What is included
- `database/migrations/` — users role + tasks table
- `database/factories/` — User & Task factories
- `database/seeders/DatabaseSeeder.php`
- `app/Models/Task.php` and `app/Models/User.php`
- `app/Http/Controllers/TaskController.php`
- `app/Http/Controllers/Admin/UserController.php`
- `app/Http/Controllers/ProfileController.php` (profile editing)
- `app/Policies/TaskPolicy.php`
- `app/Http/Middleware/EnsureAdmin.php`
- `app/Services/TaskService.php`
- `routes/web.php`
- Blade views: `resources/views/layouts/app.blade.php`, `resources/views/tasks/index.blade.php`,
  partials and profile view.

## Security & Notes
- Controller validation included.
- CSRF token meta tag is added to layout and AJAX setup.
- Policies & middleware gate access.
