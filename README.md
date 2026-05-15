# Franchise Monitor

Production-ready PHP/MySQL franchise monitoring web app.

## Setup (XAMPP)

1. Copy the entire `franchise-monitor` folder into `C:\xampp\htdocs\` (Windows) or `/Applications/XAMPP/htdocs/` (Mac).
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open phpMyAdmin: http://localhost/phpmyadmin
4. Create a database named **franchise_db** OR just import `schema.sql` (it includes the CREATE DATABASE statement).
   - Click **Import** → select `schema.sql` → **Go**.
5. Edit `config.php` if your MySQL user/password differ from the defaults (`root` / empty).
6. Open: **http://localhost/franchise-monitor/**

## Demo Logins

Password for ALL demo users: `password123`

| Role          | Email                     |
|---------------|---------------------------|
| Franchisor    | admin@franchise.com       |
| Outlet Owner  | ramesh@franchise.com      |
| Outlet Owner  | priya@franchise.com       |
| Outlet Owner  | karthik@franchise.com     |
| Outlet Owner  | lakshmi@franchise.com     |

## Cron Job (daily score + alerts)

Run once a day:

```
php C:\xampp\htdocs\franchise-monitor\cron\daily_tasks.php
```

Or set up Windows Task Scheduler / Linux crontab.

## Folder Structure

See the project source — every folder mentioned in the spec is included.

## Tech Stack

- PHP 8 (procedural, PDO + prepared statements)
- MySQL 8 (window functions used)
- Bootstrap 5.3, Bootstrap Icons (CDN)
- Chart.js 4 (CDN)
- Leaflet.js + Leaflet.heat (CDN)
- jsPDF (CDN)

## Notes

- `BASE_URL` in `config.php` is set to `/franchise-monitor`. Change it if you place the project at a different URL path.
- All monetary values are stored as `DECIMAL(10,2)` and displayed in INR with `formatINR()`.
- All passwords use `password_hash()` + `password_verify()` (bcrypt).
