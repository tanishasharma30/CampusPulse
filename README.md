# CampusPulse – Placement Analytics Dashboard

A PHP + MySQL web application for exploring campus placement performance.

## Features
- Dashboard KPIs: registered students, placed students, placement rate, companies
- Interactive charts using Chart.js
- Company-wise hiring and department-wise placement analysis
- Searchable placement records
- Add, edit and delete placement records
- Filter records by academic year and department
- Responsive purple-and-white interface

## Requirements
- PHP 8+
- MySQL 5.7+ / MariaDB
- Apache (XAMPP is easiest)
- Internet connection for the Chart.js CDN

## Setup with XAMPP
1. Copy the `CampusPulse` folder into `C:\xampp\htdocs\` (Windows) or the XAMPP `htdocs` directory on your system.
2. Start **Apache** and **MySQL** from XAMPP.
3. Open `http://localhost/phpmyadmin`.
4. Import `database/campuspulse.sql`.
5. Check `config/db.php`. The default XAMPP settings are:
   - host: `localhost`
   - database: `campuspulse`
   - username: `root`
   - password: empty
6. Open `http://localhost/CampusPulse/`.

## Demo access
This starter project opens directly to the dashboard. It is a local portfolio/demo application, not a production college placement system. Before deploying publicly, add authentication, role-based access, CSRF protection, validation policies and secure hosting configuration.

## Project structure
```text
CampusPulse/
├── index.php
├── records.php
├── save_record.php
├── delete_record.php
├── config/
│   └── db.php
├── includes/
│   ├── header.php
│   └── footer.php
├── assets/
│   ├── css/style.css
│   └── js/dashboard.js
└── database/
    └── campuspulse.sql
```

## Resume description (use only after running and testing it)
**CampusPulse – Placement Analytics Dashboard** | PHP, MySQL, JavaScript, Chart.js
- Developed a placement analytics dashboard to track student placement rates, department-wise outcomes and company-wise recruitment trends.
- Integrated interactive Chart.js visualizations and MySQL-backed placement records to support searchable reporting and data-driven insights.

## Screenshots

### Placement Overview
![CampusPulse Dashboard](screenshots/dashboard.png)

### Placement Records
![Placement Records](screenshots/placement-records.png)