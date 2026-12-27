# Database Setup Guide

Follow these steps to set up the DaryeelCare database.

## Requirements

- XAMPP
- Apache
- MySQL
- phpMyAdmin

## Installation Steps

1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin at `http://localhost/phpmyadmin`.
3. Create a database named `daryeelcare_db`.
4. Select the database.
5. Import the SQL file from the `database` folder.
6. Wait until the import is completed successfully.
7. Configure the database connection in `includes/config.php`.

## Verification

Check that the database contains these tables:

- users
- patients
- departments
- doctors
- doctor_schedules
- appointments
- lab_results
- visits

## Important

Use the correct database credentials for your hosting environment.

**Project:** DaryeelCare
