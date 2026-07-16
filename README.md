# EMS Pro - Employee Management System

A modern Laravel-based Employee Management System with Role-Based Access Control (RBAC).

## Features

- **Three Roles:** Admin, HR, Employee
- **Employee Management:** Full CRUD with department assignment
- **Department Management:** Organize teams and departments
- **Leave Management:** Employees request leave, HR/Admin approve/reject
- **Attendance Tracking:** Check-in/out for employees, manual records for HR
- **Modern UI:** Professional dashboard with Bootstrap 5 and custom styling
- **No API:** Traditional web application using Blade templates

## Role Permissions

| Feature | Admin | HR | Employee |
|---------|-------|-----|----------|
| Dashboard | Yes | Yes | Yes |
| Manage Employees | Yes | Yes | No |
| Manage Departments | Yes | Yes | No |
| Manage HR Users | Yes | No | No |
| Approve/Reject Leaves | Yes | Yes | No |
| Request Leave | No | No | Yes |
| View Attendance | Yes | Yes | Yes (own) |
| Record Attendance | Yes | Yes | No |
| Check In/Out | No | No | Yes |
| Profile Management | Yes | Yes | Yes |

## Requirements

- PHP 8.3+
- Composer
- SQLite (default) or MySQL

## Installation

1. Extract the zip file
2. Open terminal in the project folder
3. Run:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

4. Open http://localhost:8000 in your browser

## Demo Login Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@ems.com | password |
| HR | hr@ems.com | password |
| Employee | john@ems.com | password |

Other employee accounts: emily@ems.com, michael@ems.com, lisa@ems.com, david@ems.com, anna@ems.com (all use `password`)

## Tech Stack

- Laravel 13
- PHP 8.3+
- Bootstrap 5.3
- Bootstrap Icons
- SQLite Database
- Blade Templates

## Project Structure

```
app/
├── Http/
│   ├── Controllers/     # All web controllers
│   └── Middleware/      # RoleMiddleware for RBAC
├── Models/              # User, Employee, Department, LeaveRequest, Attendance
database/
├── migrations/          # Database schema
└── seeders/             # Demo data
resources/views/         # Blade templates with modern UI
routes/web.php           # Web routes (no API)
```

## License

MIT License
