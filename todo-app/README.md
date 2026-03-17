# To-Do List Application

A full-featured To-Do List web application built with Laravel, PHP, and MySQL. This application allows users to manage their daily tasks efficiently with an intuitive and responsive interface.

## Features

### User Authentication
- User registration with name, email, and password
- Secure login/logout functionality
- Password hashing for security
- Session-based authentication

### Task Management (CRUD Operations)
- **Create**: Add new tasks with title, description, and due date
- **Read**: View all tasks with filtering options (All, Pending, Completed)
- **Update**: Edit task details including title, description, and due date
- **Delete**: Remove tasks with confirmation
- **Toggle Status**: Mark tasks as completed or pending with one click

### Dashboard Features
- Statistics cards showing Total, Pending, and Completed tasks
- Visual status indicators with color coding
- Due date tracking with overdue and today alerts
- Responsive card-based task layout
- Filter buttons for quick task filtering

### User Interface
- Modern, clean design with Bootstrap 5
- Responsive layout for mobile, tablet, and desktop
- Font Awesome icons for visual enhancement
- Smooth animations and hover effects
- Flash messages for user feedback

## Technology Stack

| Component | Technology |
|-----------|------------|
| Backend | PHP 8.1+ |
| Framework | Laravel 11 |
| Database | MySQL |
| Frontend | HTML5, CSS3, Bootstrap 5 |
| Icons | Font Awesome 6 |
| Authentication | Laravel Session Auth |

## Project Structure

```
todo-app/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   ├── LoginController.php
│   │   │   │   ├── RegisterController.php
│   │   │   │   └── LogoutController.php
│   │   │   └── TaskController.php
│   │   └── Middleware/
│   ├── Models/
│   │   ├── User.php
│   │   └── Task.php
│   └── Providers/
├── bootstrap/
├── config/
├── database/
│   └── migrations/
│       ├── 0001_01_01_000000_create_users_table.php
│       ├── 0001_01_01_000001_create_cache_table.php
│       ├── 0001_01_01_000002_create_jobs_table.php
│       └── 2024_01_01_000001_create_tasks_table.php
├── public/
│   └── index.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── register.blade.php
│       └── tasks/
│           ├── index.blade.php
│           ├── create.blade.php
│           └── edit.blade.php
├── routes/
│   └── web.php
├── composer.json
└── README.md
```

## Database Schema

### Users Table
| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| name | string | User's full name |
| email | string | Unique email address |
| password | string | Hashed password |
| remember_token | string | For "remember me" feature |
| timestamps | datetime | created_at, updated_at |

### Tasks Table
| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| user_id | foreign key | References users.id |
| title | string | Task title |
| description | text | Task details (optional) |
| due_date | date | Deadline (optional) |
| status | enum | pending/completed |
| timestamps | datetime | created_at, updated_at |

## Installation

### Prerequisites
- PHP 8.1 or higher
- Composer
- MySQL 5.7+ or MariaDB 10.3+
- Apache/Nginx web server (or use Laravel's built-in server)

### Step 1: Clone or Download the Project
```bash
cd "C:\Users\ankit\Desktop\TO-DO List"
```

### Step 2: Install Dependencies
```bash
cd todo-app
composer install
```

### Step 3: Environment Configuration
1. Copy the environment file:
```bash
cp .env.example .env
```

2. Generate application key:
```bash
php artisan key:generate
```

3. Update `.env` file with your database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=todo_app
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Step 4: Create Database
Create a MySQL database named `todo_app` (or your preferred name matching the .env configuration).

### Step 5: Run Migrations
```bash
php artisan migrate
```

This will create the necessary tables:
- users
- tasks
- sessions
- cache
- jobs

### Step 6: Start the Development Server
```bash
php artisan serve
```

### Step 7: Access the Application
Open your browser and navigate to:
```
http://127.0.0.1:8000
```

## Usage Guide

### First Time Setup
1. Click "Register" to create a new account
2. Fill in your name, email, and password
3. You'll be automatically logged in and redirected to the dashboard

### Creating a Task
1. Click the "New Task" button on the dashboard
2. Enter a title (required)
3. Add a description (optional)
4. Set a due date (optional)
5. Click "Create Task"

### Managing Tasks
- **Mark Complete**: Click the green checkmark button
- **Mark Pending**: Click the yellow undo button (for completed tasks)
- **Edit**: Click the blue edit button to modify task details
- **Delete**: Click the red trash button to remove a task

### Filtering Tasks
Use the filter buttons to view:
- All tasks
- Pending tasks only
- Completed tasks only

### Logout
Click the "Logout" link in the navigation bar to sign out.

## Application Workflow

```
User Registration/Login
        |
        v
   Dashboard (Task List)
        |
    +---+---+
    |       |
    v       v
Create   Manage Tasks
Task     (Edit/Delete/Toggle)
```

## Security Features

- Password hashing using Bcrypt
- CSRF protection on all forms
- Session-based authentication
- Authorization checks (users can only manage their own tasks)
- SQL injection protection through Eloquent ORM
- XSS protection through Blade's auto-escaping

## Browser Compatibility

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

## Future Enhancements

Possible features that can be added:
- Task categories/tags
- Task priority levels
- Task search functionality
- Email notifications for due dates
- Task sharing between users
- API for mobile app integration
- Export tasks to CSV/PDF
- Dark mode theme

## Troubleshooting

### Common Issues

**1. "No such file or directory" error when running migrations**
- Ensure MySQL is running
- Check database credentials in `.env` file
- Verify the database exists

**2. "Key too long" error**
- This is a known issue with older MySQL versions
- Update MySQL to 5.7.7+ or MariaDB 10.2.2+

**3. Permission denied errors**
- Ensure the `storage` and `bootstrap/cache` directories are writable:
```bash
chmod -R 775 storage bootstrap/cache
```

**4. CSS/JS not loading**
- Clear the view cache:
```bash
php artisan view:clear
php artisan cache:clear
```

## License

This project is open-source and available under the MIT License.

## Support

For issues or questions, please check the Laravel documentation at [https://laravel.com/docs](https://laravel.com/docs).

---

**Built with Laravel** - The PHP Framework for Web Artisans
