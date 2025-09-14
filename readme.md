# PHP Feedback Submission System with Admin Approval

##  Task ID: PHP_FEEDBACK  
A simple PHP application to collect feedback from users and allow an admin to approve or reject the feedback via an admin panel.

---

##  Features

### User:
- Submit feedback (no login required).
- Frontend form with JavaScript validation.
- View all approved feedbacks on a feedback  page.

### Admin:
- Login functionality (username/password).
- View all feedbacks in a searchable, sortable table (DataTables).
- Approve or reject feedbacks.
- View feedback status (Pending / Approved / Rejected).

---

##  Tech Stack

- **Frontend:** HTML, CSS, Bootstrap 5, JavaScript, Font Awesome, DataTables
- **Backend:** PHP (Core PHP using MVC pattern)
- **Database:** MySQL

---

##  Admin Credentials

- **Username:** `admin`  
- **Password:** `welcome`

---

## tables 

## feedback table
CREATE TABLE IF NOT EXISTS feedbacks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  rating INT(2) NOT NULL,
  message TEXT NOT NULL,
  status INT(1) DEFAULT 0, -- 0: Pending, 1: Approved, 2: Rejected
  created_at DATETIME DEFAULT NULL,
  approved_status_date DATETIME DEFAULT NULL
);

## admin table
CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);




