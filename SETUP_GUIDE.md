## 🔥 EMERGENCY HOTLINE SYSTEM - SETUP GUIDE

### ✅ What's Included:
- **index.html** - Frontend with login/signup and emergency dashboard
- **index.php** - Backend PHP code handling all database operations
- **emergency_database.sql** - MySQL database with admin & emergency tables

---

## 🔧 SETUP INSTRUCTIONS FOR XAMPP:

### Step 1: Copy Files to XAMPP
1. Open XAMPP and ensure it's installed (usually at `C:\xampp`)
2. Copy these files to: `C:\xampp\htdocs\emergency\`
   - `index.html`
   - `index.php`
   - `emergency_database.sql`

### Step 2: Start XAMPP Services
1. Open **XAMPP Control Panel**
2. Click **Start** for:
   - Apache
   - MySQL

### Step 3: Create & Import Database
1. Open your browser and go to: `http://localhost/phpmyadmin`
2. Click on **SQL** tab at the top
3. Copy and paste the contents of `emergency_database.sql`
4. Click **Go** to execute

### Step 4: Access the System
Open browser and go to: `http://localhost/emergency/`

---

## 👤 Default Admin Account (Created in Database):
- **Username:** admin
- **Password:** admin123

---

## 🎯 How to Use:

### 👤 Customer Portal:
1. Click "CUSTOMER (send emergency)"
2. Enter name, location, and emergency description
3. Click "SEND EMERGENCY"
4. Emergency is saved to database

### 🔐 Admin Portal:
1. Click "ADMIN login / signup"
2. **Login:** Use `admin` / `admin123`
3. **Signup:** Create a new admin account
4. View all emergencies in the dashboard
5. Mark emergencies as "Resolved" or clear all

---

## 📋 Database Tables:

### `admins`
- `id` - Admin ID
- `username` - Login username
- `password` - Hashed password (bcrypt)
- `created_at` - Account creation time

### `emergencies`
- `id` - Emergency ID
- `name` - Reporter name
- `location` - Emergency location
- `message` - Emergency description
- `reported_at` - Report timestamp
- `resolved` - Status (0 = active, 1 = resolved)
- `resolved_at` - Resolution time

---

## 🔒 Security Features:
✓ Password hashing with bcrypt
✓ SQL injection prevention (prepared statements)
✓ Session-based authentication
✓ HTML escaping to prevent XSS

---

## ⚙️ Requirements:
- PHP 7.0 or higher
- MySQL 5.5 or higher
- XAMPP (or any local server with PHP + MySQL)

All set! Your emergency hotline system is ready to use. 🚨
