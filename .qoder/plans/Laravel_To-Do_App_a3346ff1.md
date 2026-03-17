# Laravel To-Do List Application Plan

## Overview
A full-featured To-Do List application with user authentication, task management (CRUD), and responsive Bootstrap UI.

## Technology Stack
- **Backend**: PHP 8.1+, Laravel 11
- **Frontend**: HTML, CSS, Bootstrap 5
- **Database**: MySQL
- **Authentication**: Laravel Breeze (or built-in auth)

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
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   └── 2024_01_01_000001_create_tasks_table.php
│   └── seeders/
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── register.blade.php
│       ├── tasks/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   └── edit.blade.php
│       └── dashboard.blade.php
├── routes/
│   └── web.php
└── README.md
```

## Implementation Steps

### Phase 1: Project Setup
1. Create Laravel project using Composer
2. Configure environment (.env) with database credentials
3. Run initial migrations

### Phase 2: Database Design
1. Create Task migration with fields:
   - id (primary key)
   - user_id (foreign key)
   - title (string)
   - description (text, nullable)
   - due_date (date, nullable)
   - status (enum: pending, completed)
   - timestamps

2. Create Task model with User relationship

### Phase 3: Authentication
1. Create LoginController with login/logout methods
2. Create RegisterController with registration
3. Create auth views (login, register forms)
4. Add auth middleware to protected routes

### Phase 4: Task Management (CRUD)
1. **TaskController** with methods:
   - `index()` - List all tasks for authenticated user
   - `create()` - Show create form
   - `store()` - Save new task
   - `edit()` - Show edit form
   - `update()` - Update task
   - `destroy()` - Delete task
   - `toggleStatus()` - Mark complete/pending

2. **Views**:
   - Task list with filter (all/pending/completed)
   - Create task form
   - Edit task form
   - Delete confirmation

### Phase 5: UI/UX
1. Create master layout (app.blade.php) with Bootstrap 5
2. Design responsive navigation bar
3. Style task cards with status indicators
4. Add Font Awesome icons for actions

### Phase 6: Routes
```php
// Auth routes
Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [TaskController::class, 'index'])->name('dashboard');
    Route::resource('tasks', TaskController::class);
    Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggleStatus'])->name('tasks.toggle');
});
```

### Phase 7: README.md
Create comprehensive README with:
- Project description
- Features list
- Installation instructions
- Configuration steps
- Usage guide
- Screenshots description

## File-by-File Implementation

### 1. Database Migration (create_tasks_table.php)
```php
Schema::create('tasks', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->string('title');
    $table->text('description')->nullable();
    $table->date('due_date')->nullable();
    $table->enum('status', ['pending', 'completed'])->default('pending');
    $table->timestamps();
});
```

### 2. Task Model (Task.php)
```php
class Task extends Model
{
    protected $fillable = ['user_id', 'title', 'description', 'due_date', 'status'];
    
    public function user() {
        return $this->belongsTo(User::class);
    }
}
```

### 3. User Model Relationship (User.php)
```php
public function tasks() {
    return $this->hasMany(Task::class);
}
```

### 4. TaskController Key Methods
- Index: `Task::where('user_id', auth()->id())->get()`
- Store: Validate and create task with `user_id`
- Update: Validate and update owned tasks only
- Toggle: Switch status between pending/completed

### 5. Blade Views Structure
- Layout with Bootstrap 5 CDN
- Navigation with auth links
- Task cards showing title, description, due date, status
- Action buttons (edit, delete, complete)
- Forms with CSRF protection

## Testing Checklist
- [ ] User registration works
- [ ] User login/logout works
- [ ] Create task with validation
- [ ] View task list (only own tasks)
- [ ] Edit task updates correctly
- [ ] Delete task removes from database
- [ ] Toggle status changes pending/completed
- [ ] Unauthorized access blocked
- [ ] Responsive design on mobile

## Deployment Steps
1. Install dependencies: `composer install`
2. Copy .env.example to .env
3. Generate app key: `php artisan key:generate`
4. Configure database in .env
5. Run migrations: `php artisan migrate`
6. Start server: `php artisan serve`
