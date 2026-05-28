# Cokaliong Online Booking System
## Surigao–Cebu Route Database Management System

### Student: NASATAYA, JOHN MAY G.
### Course/Section: BSICT 2B2
### Instructor: Ritchie Reyna
### Date: 2026-05-28

---

## Overview
A full CRUD PHP web application for managing the Cokaliong Online Booking System for the Surigao–Cebu ferry route. Built with **basic PHP (no frameworks)**, MySQL, Bootstrap 5, DataTables, Select2, and SweetAlert2.

---

## Database Tables (Entities)
1. **Passengers** – personal info of travelers
2. **Vessels** – M/V Filipinas fleet info
3. **Accommodations** – room types and pricing
4. **Schedules** – trip schedules and routes
5. **Bookings** – reservation records with payment & QR
6. **TicketDetails** – line items per booking

Each table is pre-populated with **12 sample records**.

---

## Installation
1. Copy the `cokaliong_booking` folder to your web server (e.g., `htdocs` for XAMPP).
2. Import `sql/database.sql` into MySQL (creates `cokaliong_booking` database).
3. Update `includes/db.php` with your database credentials if needed.
4. Access `http://localhost/cokaliong_booking/` in your browser.

---

## CRUD Modules
| Module | Files |
|--------|-------|
| Passengers | `passengers/index.php, create.php, read.php, update.php, delete.php` |
| Vessels | `vessels/index.php, create.php, read.php, update.php, delete.php` |
| Accommodations | `accommodations/index.php, create.php, read.php, update.php, delete.php` |
| Schedules | `schedules/index.php, create.php, read.php, update.php, delete.php` |
| Bookings | `bookings/index.php, create.php, read.php, update.php, delete.php` |
| Ticket Details | `ticket_details/index.php, create.php, read.php, update.php, delete.php` |

---

## Sample Queries (Reports Page)
- **Query 4:** Vessels with capacity > 500
- **Query 5:** Count total passengers
- **Query 6:** Passengers from Surigao
- **Query 7:** Accommodations under ₱1,000
- **Query 8:** Bookings on a specific date (with date filter)
- **Query 9:** Vessels listed alphabetically
- **Query 10:** Distinct cities (no duplicates)

All queries are displayed on `reports.php` with live data.

---

## Technologies Used
- PHP 7.4+ (PDO)
- MySQL / MariaDB
- Bootstrap 5.3
- DataTables 1.13
- Select2 4.1
- SweetAlert2 11
- Font Awesome 6
