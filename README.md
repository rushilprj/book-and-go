# Book&Go — Tours & Travels Management System

A full-stack **Tours & Travels Management System** developed in **May 2025** as a team academic/web project using **PHP**, **MySQL**, **HTML5**, **CSS3**, **JavaScript**, and **Bootstrap**.

## Team Members (2025)
- **Rushil Prajapati**
- **Dev Patel**
- **Sunny Patel**

## Key Features
- **Landing & Destination Explorer (`index.php`, `locations.php`)**: Full-bleed video hero banner, core travel services (`Flight`, `Food`, `Travel`, `Hotel`), curated destination showcases (Kashmir, Istanbul, Paris, Bali, Dubai, Geneva, Port Blair, Rome), and tiered tour packages (`Bronze`, `Silver`, `Gold`, `Platinum`).
- **Dynamic Package Catalog (`packages.php`)**: Database-driven grid populated from MySQL (`tbltourpackages`) with images, features, descriptions, and pricing.
- **Trip Booking, Lookup & Invoice Generation (`book.php`, `book_form.php`, `viewbooking.php`, `payment.php`)**: Form-validated booking submission saved to `tblbooking`, ID + phone booking lookup via prepared MySQLi statements, and printable booking invoice generation (`payment.php`).
- **Contact & Support Workflow (`contact.php`, `contact_form.php`, `about.php`)**: Customer inquiry intake persisted to `tblcontacts`.
- **Role-Protected Admin Console (`/admin/`)**: Session-authenticated management portal (`admin/index.php`, `dashboard.php`) supporting Tour Package creation/editing (`create-package.php`, `manage-packages.php`, `update-package.php`), Booking confirm/cancel actions (`manage-book.php`), User directory (`manage-users.php`), Issues (`manageissues.php`), Inquiries (`manage-contects.php`), and CMS pages (`manage-pages.php`).

## Database Schema (`sql file/tms.sql`)
Core tables included in the MySQL dump (`tms`):
- `admin`
- `tbltourpackages`
- `tblbooking`
- `tblusers`
- `tblcontacts`
- `tblenquiry`
- `tblissues`
- `tblpages`

## Local Setup (XAMPP / WAMP / LAMP)
1. Clone this repository into your PHP server document root (`htdocs/book-and-go` or `www/book-and-go`).
2. Start **Apache** and **MySQL** via XAMPP / WAMP / Laragon.
3. Open `phpMyAdmin`, create a database named `tms`, and import [`sql file/tms.sql`](sql%20file/tms.sql).
4. Verify credentials in [`admin/includes/config.php`](admin/includes/config.php) and [`admin/includes/connection.php`](admin/includes/connection.php) (default local setup: host `localhost`, user `root`, blank password, database `tms`).
5. Visit `http://localhost/book-and-go/index.php` (user portal) or `http://localhost/book-and-go/admin/` (admin console).
