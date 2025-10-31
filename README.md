# Lab Automation System

A modern Laravel-based application designed to streamline product testing and record management in laboratories.

---

## Overview
Lab Automation helps manage **products**, **testing records**, and **reports** in a structured way.  
Each testing record automatically generates a **unique 12-digit Testing ID**, enabling precise tracking and data consistency.

---

## Core Features
- Modular design for product and testing management  
- Auto-generated Product & Testing IDs  
- Advanced search by Product ID or Testing ID  
- Testing status tracking (Pass / Fail)  
- Detailed remarks and tester info  
- Admin-controlled access (no public registration)

---

## Installation Guide

1. **Extract Project Files**  
   Unzip the folder `lab_automation.zip` into your local server directory (e.g., `htdocs`).

2. **Database Setup**  
   - Open **phpMyAdmin**  
   - Create a new database: `lab_automation`  
   - Import file from:  
     ```
     lab_automation/database/lab_automation.sql
     ```

3. **Environment Settings**  
   Rename `.env.example` → `.env`  
   Update database details:
   DB_DATABASE=lab_automation
   DB_USERNAME=root
   DB_PASSWORD=

 4. **Run Project**

 Then visit: **http://localhost:8000**

---

## Login Credentials

| Role | Email | Password |
|------|--------|-----------|
| Admin | admin@gmail.com | admin@123 |
| Manager | manager@gmail.com | Manager@123 |
| Tester 1 | tester_maira@gmail.com | tester_maira@123 |
| Tester 2 | tester_ali@gmail.com | tester_ali@123 |
| Tester 3 | tester_sara@gmail.com | tester_sara@123 |

---

## Tech Stack
- **Laravel:** 12  
- **PHP:**  8.2.12 
- **MySQL**  
- **Bootstrap 5**  
- **Blade Templates**

---

## Notes
- Make sure to start MySQL before running `php artisan serve`  
- Admin adds all users manually — public registration is disabled  
- Database file: `/database/lab_automation.sql`  

---

