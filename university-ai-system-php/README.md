# AI Powered University Course Management System

This project is a complete web-based university management platform with AI-assisted study support features, built strictly following the requirements.

## Tech Stack
- **Frontend**: HTML5, CSS3 (Vanilla), JavaScript
- **Backend**: PHP 8+
- **Database**: MySQL

## Directory Structure
- `frontend/`: Contains all UI views (PHP files rendering HTML) and static assets (CSS/JS).
- `backend/`: Contains business logic (`controllers`), database interactions (`models`), and connection strings (`config`).
- `database/`: Contains `schema.sql` with fully normalized table structures.
- `ai/`: Contains AI mock scripts (`planner.php`).

## Setup Instructions

1. **Database Setup**
   - Open phpMyAdmin or your MySQL client.
   - Run the script located in `database/schema.sql`. It will create the database `university_ai_system` and all required tables.

2. **Backend Configuration**
   - Verify `backend/config/database.php` matches your local MySQL credentials (username: root, password: "").

3. **Running the Application**
   - Start a local PHP server pointing to the project root directory:
     ```bash
     php -S localhost:8000
     ```
   - Open your browser and navigate to `http://localhost:8000/`. You will be automatically redirected to `frontend/index.php`.

## Features Included
- Secure login and registration with Role-Based Access Control (Student, Faculty, Admin).
- Password hashing using bcrypt (`password_hash`).
- Modern, clean, and responsive UI built without heavy CSS frameworks, relying on Flexbox/Grid and custom CSS variables.
- PDO prepared statements to protect against SQL injection.
