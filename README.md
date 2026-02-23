this file is created with ai for time saving 😅

# Task Management System

A web-based Task Management System built with Laravel, featuring role-based access control for Admins, Managers, and Employees.

## 📋 Features

### User Authentication
- User registration and login using Laravel Sanctum
- Secure logout functionality
- Password hashing for security

### Role-Based Access Control (Using Spatie Permission)
- **Admin**: Full system control - can manage all tasks and users
- **Manager**: Can create, edit, delete tasks and assign them to employees
- **Employee**: Can only view and update status of assigned tasks

### Task Management (CRUD)
- Create, read, update, and delete tasks
- Task fields:
  - Title
  - Description
  - Status (Pending, In Progress, Completed)
  - Priority (Low, Medium, High)
  - Due Date
  - Assigned To
  - Created By
- Filter tasks by status and priority
- Pagination for task lists

### UI Features
- Responsive design with Tailwind CSS
- Beautiful components using Daisy UI
- Role-based interface (different buttons for different roles)

## 🚀 Technologies Used

- **Laravel 12** - PHP Framework
- **PHP 8.2+** - Programming Language
- **MySQL** - Database
- **Laravel Sanctum** - Authentication
- **Spatie Laravel Permission** - Role & Permission Management
- **Tailwind CSS** - Styling
- **Daisy UI** - UI Components
- **Vite** - Asset Bundling

## 📦 Installation Instructions

### Prerequisites
- PHP >= 8.2
- Composer
- MySQL
- Node.js & NPM
- Git

### Step-by-Step Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/task-management.git
   cd task-management
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install JavaScript dependencies**
   ```bash
   npm install
   ```

4. **Environment Setup**
   ```bash
   cp .env.example .env
   ```
   Then update the `.env` file with your database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=task_management
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

5. **Generate application key**
   ```bash
   php artisan key:generate
   ```

6. **Run database migrations and seeders**
   ```bash
   php artisan migrate --seed
   ```
   This will create:
   - All database tables
   - Three roles (admin, manager, employee)
   - Three test users (see credentials below)

7. **Build frontend assets**
   ```bash
   npm run build
   ```

8. **Start the development server**
   ```bash
   composer run dev
   ```
   Or separately:
   ```bash
   php artisan serve
   npm run dev
   ```

9. **Access the application**
   Open your browser and navigate to: `http://127.0.0.1:8000`

## 🧪 Test User Credentials

After seeding, you can log in with these accounts:

| Role | Email | Password |
|------|-------|----------|
| **Admin** | `admin@example.com` | `password` |
| **Manager** | `manager@example.com` | `password` |
| **Employee** | `employee@example.com` | `password` |

## 📁 Project Structure

```
task-management/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/           # Authentication controllers
│   │   │   └── TaskController.php
│   │   └── Middleware/
│   ├── Models/
│   │   ├── User.php
│   │   └── Task.php
│   └── Policies/
│       └── TaskPolicy.php       # Authorization rules
├── database/
│   ├── migrations/              # Database migrations
│   └── seeders/
│       └── UserSeeder.php       # Test users
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php    # Main layout
│       ├── auth/                 # Auth views
│       └── tasks/                # Task CRUD views
└── routes/
    └── web.php                   # Application routes
```

## 🔐 Role Permissions

| Action | Admin | Manager | Employee |
|--------|-------|---------|----------|
| View all tasks | ✅ | ✅ | ❌ (only assigned) |
| View assigned tasks | ✅ | ✅ | ✅ |
| Create task | ✅ | ✅ | ❌ |
| Edit task | ✅ | ✅ | ❌ |
| Delete task | ✅ | ❌ | ❌ |
| Change task status | ✅ | ✅ | ✅ (assigned only) |
| Assign tasks to users | ✅ | ✅ | ❌ |
| Manage users | ✅ | ❌ | ❌ |

## 🎯 Usage Guide

### For Admins
- Full access to all features
- Can delete any task
- Can manage all users (future enhancement)

### For Managers
- Create new tasks and assign them to employees
- Edit any existing task
- View all tasks in the system
- Cannot delete tasks

### For Employees
- View only tasks assigned to them
- Mark assigned tasks as complete
- Cannot create, edit, or delete tasks

## 🛠️ Development Commands

| Command | Description |
|---------|-------------|
| `composer run dev` | Start both Laravel and Vite servers |
| `php artisan serve` | Start only Laravel server |
| `npm run dev` | Start only Vite for development |
| `npm run build` | Build assets for production |
| `php artisan migrate` | Run database migrations |
| `php artisan migrate:fresh --seed` | Reset database and seed |
| `php artisan db:seed` | Run seeders |
| `php artisan make:seeder SeederName` | Create a new seeder |

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 👨‍💻 Author

Your Name
- GitHub: [@yourusername](https://github.com/yourusername)
- Email: your.email@example.com

## 🙏 Acknowledgments

- [Laravel](https://laravel.com)
- [Spatie Laravel Permission](https://spatie.be/docs/laravel-permission)
- [Laravel Sanctum](https://laravel.com/docs/sanctum)
- [Tailwind CSS](https://tailwindcss.com)
- [Daisy UI](https://daisyui.com)

## 📊 Project Status

✅ Complete - Ready for production use