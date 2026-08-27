# Employee Leave Management System

A Laravel-based Employee Leave Management System for managing employees, leave types, leave requests, approvals, leave balances, and role-based access.

## Tech Stack

- PHP 8.2+
- Laravel 12
- SQLite / MySQL
- Blade
- Laravel Breeze Authentication
- Eloquent ORM
- Laravel Sanctum
- PHPUnit / Laravel Testing

## Features

### Authentication

- User registration and login
- Logout
- Password reset
- Password update
- Email verification
- Role-based access

### Admin

- Admin dashboard with leave statistics
- Employee CRUD
- Employee search and pagination
- Leave type management
- View all leave requests
- Create leave requests
- Approve or reject pending leave requests
- View leave statistics

### Employee

- Employee dashboard
- View own leave requests
- Apply for leave
- View leave request details
- Cancel pending leave requests
- View available leave balance

### Leave Management

- Calculate leave days automatically
- Validate date ranges
- Prevent overlapping pending/approved leave
- Check available leave balance
- Prevent requests for inactive leave types
- Prevent deleting employees with existing leave requests

### REST API

REST API endpoints are available for leave requests.

- List leave requests
- Create leave request
- View leave request
- Cancel pending leave request
- Role-based API authorization
- API Resources
- Form Request validation

## Roles

The application currently supports:

- `admin`
- `employee`

After login, users are redirected to their respective dashboard.

| Role     | Dashboard             |
| -------- | --------------------- |
| Admin    | `/dashboard`          |
| Employee | `/employee/dashboard` |

The `/` route redirects users to `/login`.

## Database Structure

The application includes the following main tables:

- `users`
- `departments`
- `employees`
- `leave_types`
- `leave_requests`

Additional Laravel tables are used for authentication, sessions/cache/queues, and API tokens.

## Installation

### 1. Clone the repository

```bash
git clone <repository-url>
cd employee-leave-management
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Create environment file

```bash
copy .env.example .env
```

For Linux/macOS:

```bash
cp .env.example .env
```

### 4. Generate application key

```bash
php artisan key:generate
```

### 5. Configure database

The default `.env.example` uses SQLite.

Create the SQLite database if required:

```bash
type nul > database/database.sqlite
```

For Linux/macOS:

```bash
touch database/database.sqlite
```

Update `.env` if you want to use MySQL instead.

### 6. Run migrations and seed data

```bash
php artisan migrate --seed
```

To completely reset and recreate the database:

```bash
php artisan migrate:fresh --seed
```

### 7. Start the application

```bash
php artisan serve
```

The application will be available at:

```text
http://127.0.0.1:8000
```

## Seeded Admin Account

The database seeder creates an admin account for local/demo use.

```text
Email: admin@example.com
Password: password
```

Do not use these credentials in a production environment.

## API

Base URL:

```text
/api
```

### Leave Requests

| Method | Endpoint                   | Description                    |
| ------ | -------------------------- | ------------------------------ |
| GET    | `/api/leave-requests`      | List leave requests            |
| POST   | `/api/leave-requests`      | Create a leave request         |
| GET    | `/api/leave-requests/{id}` | View a leave request           |
| DELETE | `/api/leave-requests/{id}` | Cancel a pending leave request |

The API requires authentication.

## Testing

Run the complete test suite:

```bash
php artisan test
```

The current test suite covers:

- Authentication
- Registration
- Password reset
- Password update
- Email verification
- Profile management
- Home page redirect
- Leave request creation
- Date validation
- Overlapping leave prevention
- Leave balance validation
- Leave approval
- Leave rejection
- Leave cancellation
- API authorization
- API leave request operations

Current test result:

```text
44 tests passed
118 assertions passed
```

## Important Business Rules

### Leave Dates

`from_date` cannot be after `to_date`.

### Overlapping Leave

An employee cannot create a leave request that overlaps an existing pending or approved leave request.

### Leave Balance

The requested leave duration cannot exceed the employee's available balance for the selected leave type.

### Leave Approval

Only authorized users can approve or reject pending leave requests.

### Leave Cancellation

Only pending leave requests can be cancelled.

### Employee Deletion

An employee with existing leave requests cannot be deleted.

### Employee API Access

Employees can only access their own leave requests through the API.

## Project Structure

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Api/
│   │   └── ...
│   ├── Requests/
│   ├── Resources/
│   └── Middleware/
├── Models/
└── Services/

database/
├── migrations/
└── seeders/

resources/
└── views/

routes/
├── web.php
└── api.php

tests/
├── Feature/
│   ├── Api/
│   ├── Auth/
│   └── ...
└── Unit/
```

## Security

- Authentication middleware is used for protected routes.
- Authorization is handled using roles and policies where appropriate.
- Form Requests are used for validation.
- API endpoints require authentication.
- No real credentials or secrets should be committed to Git.
- `.env` must not be committed to the repository.

## Assumptions

- Leave days are calculated as calendar days, inclusive of both `from_date` and `to_date`.
- Weekends and public holidays are not excluded from the leave calculation.
- Leave balance is based on the configured `days_allowed` for the selected leave type.
- Pending and approved leave requests consume/check the available balance according to the application's leave balance service.
- Employees are linked to user accounts for employee-level access.
- The seeded admin account is intended only for local/demo usage.

## Git

The project should be committed with meaningful commits describing the implemented features, for example:

```text
feat: add employee management
feat: add leave request workflow
feat: add leave balance validation
feat: add role based dashboards
feat: add leave request API
test: add leave management feature tests
test: add leave request API tests
docs: add project README
```

## License

This project is developed as part of a Laravel technical assessment.
