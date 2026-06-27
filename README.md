# Universal Alumni Management ERP

A comprehensive Alumni Management System built with PHP, MySQL, and Bootstrap. This system bridges the gap between the university, its alumni, and current students by providing a unified platform for networking, mentorship, career opportunities, and more.

## 🚀 Features

### 1. Multi-Role Dashboards
The system supports three primary user roles, each with a tailored dashboard:
- **Super Admin / Admin**: Full control over the platform. Can manage users (approve/reject/deactivate), oversee all events, moderate job postings, and monitor system activities.
- **Alumni**: Can post job opportunities, create and manage events (reunions, webinars), offer mentorship, and connect with other members.
- **Student**: Can view and apply for jobs, find mentors, attend events, and connect with alumni for career guidance.

### 2. Core Modules
- **Job Portal**: A dedicated space where Alumni can post jobs and Students can directly apply.
- **Event Management**: Organize and track physical events, reunions, and webinars.
- **Alumni Directory**: A searchable database of all registered system members. Filter by batch, department, or company.
- **Mentorship Program**: Connect students with experienced alumni for guidance.
- **Messaging System**: Built-in direct messaging (DMs) for private communication between users.
- **Donations System**: Facilitates financial contributions from alumni back to the institution.
- **Success Stories & Gallery**: Share achievements and event photos.
- **Resources**: Centralized sharing of helpful links, documents, and guides.

## 🛠️ Technology Stack
- **Frontend**: HTML5, CSS3, Bootstrap 5, standard JavaScript.
- **Backend**: Core PHP (Procedural/PDO for database interactions).
- **Database**: MySQL.

## ⚙️ Setup Instructions

### Prerequisites
- XAMPP / WAMP / MAMP or any standard Apache + MySQL environment.
- PHP 7.4 or higher.

### Installation Steps
1. **Clone or Extract** the project into your web server's root directory (e.g., `C:\xampp\htdocs\universal`).
2. **Start Apache and MySQL** from your XAMPP control panel.
3. **Database Setup**:
   - Open `http://localhost/phpmyadmin` in your web browser.
   - Create a new database named **`universal_db`** *(Note: Corrected from `alumni_erp_db`)*.
   - Import the database structure setup (if a `database.sql` or similar file is provided, import it here; otherwise, use the initial configuration script/setup).
4. **Configuration Check**:
   - Verify the database connection settings in `/includes/db.php`. Ensure `$dbname = 'universal_db'`, `$username = 'root'`, and `$password = ''` match your local environment setup.
5. **Access the Application**:
   - Navigate to `http://localhost/universal` in your web browser.
   - Alternatively, start the built-in PHP server inside the project folder: run `php -S localhost:8000` in the terminal and visit `http://localhost:8000/`.

### Default Admin Credentials
- **Email**: `admin@alumni.com` or `admin@sys.com` (try the latter if the first fails as it includes a super_admin fallback mechanism).
- **Password**: `admin123`

## 👨‍💻 Developer Guidelines

If you're planning to extend or modify the project in the future, please follow these guidelines:

### Project Structure
- `/includes/`: Contains reusable generic code and layout partials like `header.php`, `footer.php`, `db.php` (database connection via PDO), and `auth.php` (session validation).
- `/dashboard/`: The core application's features are located here. Root PHP files (e.g., `jobs.php`, `events.php`) generally handle shared feature logic or UI that multiple roles can see.
- `/dashboard/admin/`, `/dashboard/alumni/`, `/dashboard/student/`: Dedicated logic, forms, and landing pages for specific roles based on the user's primary access level.
- `/assets/`: Used to store external CSS, JS tools, and application file uploads.

### Security Best Practices
- **Session Authentication**: All secured pages must begin with `session_start();` and verify the user ID/role (typically by including `/includes/auth.php`).
- **Prevent SQL Injection**: Always use **PDO Prepared Statements** for ANY dynamically generated SQL query. 
  - *Good*: `$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?"); $stmt->execute([$email]);`
  - *Bad*: `$pdo->query("SELECT * FROM users WHERE email = '$email'");`
- **Password Management**: Use `password_hash($password, PASSWORD_DEFAULT)` for user registration and `password_verify($password, $hashed_password)` upon login. Never store or verify plain-text passwords.
- **Authorization Enforcement**: Before granting access to sensitive actions (like deleting records), explicitly check `$user['role']` against allowed levels.

### Adding New Modules or Features
1. Update your schema and add any necessary tables or columns first using a tool like phpMyAdmin or equivalent.
2. If the feature touches multiple roles, create the view in the root `/dashboard/` parent folder. If it is only accessible for Admin/Alumni/Students, put the file in their respective subfolder constraint.
3. Update navigation menus (`/includes/header.php` or any sidebar references) logically guarded by session variables to prevent unauthorized UI exposure: `if ($_SESSION['role'] === 'admin') { ... }`.

---
*Created and maintained for Universal Alumni Management ERP.*
