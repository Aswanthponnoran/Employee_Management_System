# Employee Management System (Laravel)

A small admin panel for managing employees and departments. Built with Laravel 11/12 (MVC), Eloquent relationships, Form Request validation and Bootstrap 5.

## Features

- Admin login and logout. Every route except `/login` sits behind the `auth` middleware, and login attempts are rate-limited to 5 per minute.
- Employee CRUD: name, email, phone, date of birth, gender, address, profile photo and department.
- Department CRUD in its own `departments` table. A department that still has employees can't be deleted.
- The department dropdown on the employee form is loaded from the database.
- The employee list shows name, phone, age (worked out from date of birth), date of birth and department name.
- Search by name, email, phone or department name, with a separate department filter. Lists are paginated 10 per page and keep the search terms when you change pages.
- Validation: unique email, phone format, employee must be 18 or older, gender must be one of the allowed values, department must exist, photo must be an image (jpg/png/webp) of 2 MB or less.

## Setup

These files go on top of a fresh Laravel project.

```bash
# 1. Create a fresh Laravel app (PHP 8.2+)
composer create-project laravel/laravel ems
cd ems

# 2. Copy this package's app/, database/, resources/, routes/ folders into the project,
#    overwriting files when asked (User.php, AppServiceProvider.php, web.php, DatabaseSeeder.php).

# 3. Configure the database in .env (SQLite is the default; for MySQL set DB_CONNECTION=mysql etc.)

# 4. Migrate, seed, link storage, run
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

Open http://127.0.0.1:8000 and log in with:

| Email | Password |
|---|---|
| admin@example.com | password |

The seeder also creates 6 departments and 35 sample employees so you can try search and pagination straight away. Change the admin password before deploying.

> Profile photos are saved on the `public` disk (`storage/app/public/employees`). You need `php artisan storage:link` for them to show up.

## Structure

```
app/
  Http/Controllers/
    Auth/LoginController.php     login form, login, logout
    DashboardController.php      summary counts
    EmployeeController.php       resource CRUD + search/pagination + photo upload
    DepartmentController.php     resource CRUD (no show)
  Http/Requests/
    EmployeeRequest.php          validation for create and update
    DepartmentRequest.php
  Models/
    Employee.php                 belongsTo Department; age + photo_url accessors; search scope
    Department.php               hasMany Employee
    User.php                     admin accounts
  Providers/AppServiceProvider.php   Bootstrap 5 pagination
database/
  migrations/                    departments, employees (FK department_id, restrict on delete)
  factories/                     Employee, Department
  seeders/DatabaseSeeder.php     admin + departments + sample employees
resources/views/
  layouts/app.blade.php          Bootstrap layout, navbar, flash messages
  auth/login.blade.php
  dashboard.blade.php
  employees/  index, create, edit, show, _form
  departments/ index, create, edit, _form
routes/web.php
```

## Routes

| Method | URI | Name |
|---|---|---|
| GET/POST | /login | login / login.store |
| POST | /logout | logout |
| GET | / | dashboard |
| resource | /employees | employees.* |
| resource (no show) | /departments | departments.* |

## Adding another admin

```bash
php artisan tinker
>>> App\Models\User::create(['name' => 'Jane', 'email' => 'jane@example.com', 'password' => 'secret123']);
```
