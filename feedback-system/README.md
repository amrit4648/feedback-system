# 📋 Anonymous Feedback System
**BCA Final Year Project**

---

## 🚀 Setup Instructions (XAMPP)

### Step 1 — Install XAMPP
Download from https://www.apachefriends.org and install.

### Step 2 — Copy Project Files
Copy the entire `feedback-system` folder to:
```
C:\xampp\htdocs\feedback-system\
```

### Step 3 — Start XAMPP
Open XAMPP Control Panel and start:
- ✅ Apache
- ✅ MySQL

### Step 4 — Import Database
1. Open your browser and go to: `http://localhost/phpmyadmin`
2. Click **"New"** → create database named `feedback_system`
3. Click **Import** → select `database.sql` from the project folder
4. Click **Go**

### Step 5 — Open the App
- **Feedback Form:** http://localhost/feedback-system/index.php
- **Admin Login:**  http://localhost/feedback-system/admin/login.php

---

## 🔑 Default Admin Credentials
| Field    | Value      |
|----------|------------|
| Username | admin      |
| Password | admin123   |

> ⚠️ **Important:** Change the admin password after first login via phpMyAdmin.

---

## 📁 Project Structure
```
feedback-system/
├── index.php              ← Main feedback submission page
├── database.sql           ← Database schema + sample data
├── css/
│   └── style.css          ← All styles
├── js/
│   └── main.js            ← Frontend validation & interactivity
├── includes/
│   └── config.php         ← Database connection
└── admin/
    ├── login.php          ← Admin login
    ├── dashboard.php      ← Admin dashboard (charts, table, export)
    └── logout.php         ← Session logout
```

---

## ✨ Features
- ✅ Anonymous feedback submission (no identity stored)
- ✅ Category selection: Faculty, Course, Infrastructure, Other
- ✅ 1–5 Star rating system
- ✅ Admin login with secure password hashing
- ✅ Dashboard with charts (doughnut + bar graph via Chart.js)
- ✅ Filter by category, rating, keyword search
- ✅ Export filtered data to CSV
- ✅ Delete individual feedback entries
- ✅ Responsive design (mobile-friendly)
- ✅ JavaScript form validation

---

## 🛠 Technology Stack
| Layer    | Technology          |
|----------|---------------------|
| Frontend | HTML5, CSS3, JS     |
| Charts   | Chart.js v4         |
| Backend  | PHP 8+              |
| Database | MySQL (via XAMPP)   |
| Server   | Apache (XAMPP)      |

---

## 🔒 Security Notes
- Admin passwords stored using `password_hash()` (bcrypt)
- All user inputs sanitized with `htmlspecialchars()`
- Prepared statements used throughout to prevent SQL injection
- No personal data collected from feedback submitters
