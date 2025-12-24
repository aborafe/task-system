# 🚀 Advanced Task Management System

A robust, hierarchical task management dashboard built with native PHP and modern frontend technologies. Designed to streamline workflow between Administrators, Team Leaders, and Users with real-time interactivity.

## 🌟 Key Features

### 🔐 Role-Based Access Control (RBAC)
- **Hierarchy Enforced**: 
  - `Admin` manages Leaders.
  - `Leader` manages Users.
  - `User` executes tasks.
- **Secure Authentication**: Session-based login with hashed passwords.

### 📋 Task Management
- **Smart Assignment**: Assign tasks only to your direct subordinates.
- **Deadline Locking**: Tasks become read-only automatically after the due date passes.
- **Status Tracking**: Toggle between `PENDING` and `COMPLETED` instantly via AJAX.
- **Visibility Control**: Set tasks as `Public` or `Private`.

### ⚡ Real-Time Interactions (AJAX)
- **Instant Updates**: Mark tasks as complete without reloading the page.
- **Live Feedback**: Immediate error alerts (e.g., trying to edit a locked task).
- **Dynamic UI**: Smooth transitions and responsive design.

### 👁️ Read Receipts & Notifications
- **Seen Status**:
  - **Grey Check**: Task delivered.
  - **Cyan Check**: Task seen by the assignee (with timestamp).
- **Unread Indicators**: Blue dots highlight new tasks for recipients.
- **Notification Center**: Header bell icon with a real-time unread badge counter.

## 🛠️ Technology Stack

- **Backend**: PHP 8.x (Native, OOP principles)
- **Database**: MySQL 8.0 (PDO, Triggers for logic enforcement)
- **Frontend**: 
  - HTML5 & CSS3 (Custom responsive design)
  - JavaScript (Vanilla ES6+ with Fetch API)
  - FontAwesome (Icons)
- **Architecture**: MVC-inspired structure with separated Backend logic.

## 🚀 Setup & Installation

1. **Clone the Repository**
   ```bash
   git clone https://github.com/yourusername/task-management-system.git
   ```

2. **Database Configuration**
   - Create a MySQL database (e.g., `task_system`).
   - Import the `backend/schema.sql` file to create tables and triggers.
   - Update `backend/db.php`:
     ```php
     $host = 'localhost';
     $db   = 'task_system';
     $user = 'root';
     $pass = ''; // Your password
     ```

3. **Seed Admin User**
   - Run the seeder script to create the first admin account:
     ```bash
     php backend/seed_admin.php
     ```
   - **Default Credentials**:
     - Email: `admin@gmail.com`
     - Password: `123`

4. **Run the Application**
   - Server via Apache/Nginx or PHP built-in server:
     ```bash
     php -S localhost:8000
     ```

## 📸 Screenshots

*(Add your screenshots here)*

---
Developed with ❤️ by [Your Name]
